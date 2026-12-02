@props(['action', 'name' => 'item', 'label' => 'Hapus'])

<button
    type="button"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400']) }}
    @click="$dispatch('confirm-delete', { action: @js($action), name: @js($name) })"
    title="Hapus {{ $name }}"
    aria-label="Hapus {{ $name }}"
>
    <x-icon name="trash" class="h-4 w-4" />
    <span>{{ $label }}</span>
</button>
