<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SavingsGoalController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $status = $request->query('status', 'all');
        if (! in_array($status, ['all', 'active', 'completed', 'cancelled'], true)) {
            $status = 'all';
        }

        $allGoals = $user->savingsGoals()
            ->withBalance()
            ->latest()
            ->get();

        $goals = $status === 'all'
            ? $allGoals
            : $allGoals->where('status', $status)->values();

        $totalTarget = (float) $allGoals->sum('target_amount');
        $totalBalance = (float) $allGoals->sum(fn (SavingsGoal $goal) => $goal->balance);
        $activeCount = $allGoals->where('status', SavingsGoal::STATUS_ACTIVE)->count();
        $completedCount = $allGoals->where('status', SavingsGoal::STATUS_COMPLETED)->count();
        $cancelledCount = $allGoals->where('status', SavingsGoal::STATUS_CANCELLED)->count();

        return view('savings-goals.index', compact(
            'goals',
            'status',
            'totalTarget',
            'totalBalance',
            'activeCount',
            'completedCount',
            'cancelledCount',
        ));
    }

    public function create(): View
    {
        return view('savings-goals.create', [
            'icons' => SavingsGoal::ICONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $this->validateGoal($request);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('target-images', 'public');
        }

        $goal = $user->savingsGoals()->create([
            ...$validated,
            'image_path' => $imagePath,
            'start_date' => $validated['start_date'] ?? today()->toDateString(),
            'icon' => $validated['icon'] ?? 'target',
            'priority' => $validated['priority'] ?? SavingsGoal::PRIORITY_MEDIUM,
            'status' => SavingsGoal::STATUS_ACTIVE,
        ]);

        return redirect()
            ->route('savings-goals.show', $goal)
            ->with('success', 'Target tabungan berhasil dibuat. Mulai catat setoran pertama Anda.');
    }

    public function show(SavingsGoal $savingsGoal): View
    {
        $savingsGoal->loadSum([
            'transactions as total_deposits' => fn ($query) => $query->where('type', 'deposit'),
        ], 'amount');

        $savingsGoal->loadSum([
            'transactions as total_withdrawals' => fn ($query) => $query->where('type', 'withdrawal'),
        ], 'amount');

        $transactions = $savingsGoal->transactions()
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('savings-goals.show', [
            'goal' => $savingsGoal,
            'transactions' => $transactions,
            'averageDeposit' => $savingsGoal->average_deposit,
            'depositCount' => $savingsGoal->deposit_count,
            'withdrawalCount' => $savingsGoal->withdrawal_count,
            'estimatedDate' => $savingsGoal->estimated_completion_date,
            'estimatedDays' => $savingsGoal->estimated_days_remaining,
        ]);
    }

    public function edit(SavingsGoal $savingsGoal): View
    {
        return view('savings-goals.edit', [
            'goal' => $savingsGoal,
            'icons' => SavingsGoal::ICONS,
        ]);
    }

    public function update(Request $request, SavingsGoal $savingsGoal): RedirectResponse
    {
        $validated = $this->validateGoal($request, $savingsGoal);

        $oldImage = $savingsGoal->image_path;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('target-images', 'public');
        }

        $removeImage = $request->boolean('remove_image') && $newImage === null;

        $savingsGoal->update([
            ...$validated,
            'image_path' => $newImage ?? ($removeImage ? null : $oldImage),
        ]);

        if (($newImage !== null || $removeImage) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        $savingsGoal->syncStatus();

        return redirect()
            ->route('savings-goals.show', $savingsGoal)
            ->with('success', 'Target tabungan berhasil diperbarui.');
    }

    public function cancel(SavingsGoal $savingsGoal): RedirectResponse
    {
        if ($savingsGoal->status === SavingsGoal::STATUS_CANCELLED) {
            return redirect()
                ->route('savings-goals.show', $savingsGoal)
                ->with('error', 'Target ini sudah dibatalkan sebelumnya.');
        }

        $savingsGoal->forceFill([
            'status' => SavingsGoal::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ])->save();

        return redirect()
            ->route('savings-goals.show', $savingsGoal)
            ->with('success', 'Target berhasil dibatalkan. Riwayat transaksi tetap tersimpan.');
    }

    public function reactivate(SavingsGoal $savingsGoal): RedirectResponse
    {
        if ($savingsGoal->status !== SavingsGoal::STATUS_CANCELLED) {
            return redirect()
                ->route('savings-goals.show', $savingsGoal)
                ->with('error', 'Target ini tidak dalam status dibatalkan.');
        }

        $savingsGoal->forceFill([
            'status' => SavingsGoal::STATUS_ACTIVE,
            'cancelled_at' => null,
        ])->save();

        $savingsGoal->syncStatus();

        return redirect()
            ->route('savings-goals.show', $savingsGoal)
            ->with('success', 'Target berhasil diaktifkan kembali.');
    }

    public function destroy(SavingsGoal $savingsGoal): RedirectResponse
    {
        if ($savingsGoal->transactions()->exists()) {
            return redirect()
                ->route('savings-goals.show', $savingsGoal)
                ->with('error', 'Target tidak dapat dihapus karena masih memiliki riwayat transaksi. Riwayat keuangan perlu dijaga agar tetap utuh.');
        }

        if ($savingsGoal->image_path) {
            Storage::disk('public')->delete($savingsGoal->image_path);
        }

        $savingsGoal->delete();

        return redirect()
            ->route('savings-goals.index')
            ->with('success', 'Target tabungan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGoal(Request $request, ?SavingsGoal $goal = null): array
    {
        $targetDateRules = ['nullable', 'date'];

        if ($request->filled('start_date')) {
            $targetDateRules[] = 'after_or_equal:start_date';
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'target_amount' => ['required', 'numeric', 'min:1', 'max:9999999999999.99'],
            'start_date' => ['nullable', 'date'],
            'target_date' => $targetDateRules,
            'priority' => ['nullable', Rule::in([
                SavingsGoal::PRIORITY_LOW,
                SavingsGoal::PRIORITY_MEDIUM,
                SavingsGoal::PRIORITY_HIGH,
            ])],
            'icon' => ['nullable', Rule::in(array_keys(SavingsGoal::ICONS))],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'target_amount.min' => 'Nominal target harus lebih besar dari nol.',
            'target_date.after_or_equal' => 'Tanggal target tidak boleh lebih awal dari tanggal mulai.',
            'image.image' => 'Berkas foto target harus berupa gambar.',
            'image.mimes' => 'Foto target harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto target maksimal 2 MB.',
        ], [
            'name' => 'nama target',
            'description' => 'deskripsi target',
            'target_amount' => 'nominal target',
            'start_date' => 'tanggal mulai',
            'target_date' => 'tanggal target',
            'priority' => 'prioritas',
            'icon' => 'ikon target',
            'image' => 'foto target',
        ]);

        // The file and checkbox never belong in the mass-assigned payload.
        unset($validated['image'], $validated['remove_image']);

        if ($goal === null && empty($validated['start_date'])) {
            $validated['start_date'] = today()->toDateString();
        }

        return $validated;
    }
}
