<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laporan FINORA · {{ $periodLabel }}</title>
        <style>
            :root {
                color-scheme: light;
                --navy: #0b1729;
                --teal: #0d9488;
                --slate: #475569;
                --muted: #94a3b8;
                --line: #e2e8f0;
                --soft: #f8fafc;
            }

            * { box-sizing: border-box; }

            body {
                margin: 0;
                padding: 32px 24px;
                background: #f1f5f9;
                color: var(--navy);
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                font-size: 12px;
                line-height: 1.55;
            }

            .sheet {
                max-width: 980px;
                margin: 0 auto;
                padding: 36px;
                background: #fff;
                border: 1px solid var(--line);
                border-radius: 18px;
                box-shadow: 0 20px 60px rgb(15 23 42 / 0.08);
            }

            .top {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 24px;
                padding-bottom: 22px;
                border-bottom: 2px solid var(--navy);
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .mark {
                display: grid;
                place-items: center;
                width: 46px;
                height: 46px;
                border-radius: 14px;
                background: linear-gradient(135deg, #2dd4bf, #2dd4bf);
                color: #fff;
                font-size: 20px;
                font-weight: 800;
            }

            .brand-name {
                margin: 0;
                font-size: 20px;
                letter-spacing: 0.22em;
            }

            .brand-sub {
                margin: 2px 0 0;
                color: var(--muted);
                font-size: 9px;
                font-weight: 700;
                letter-spacing: 0.24em;
                text-transform: uppercase;
            }

            .meta {
                text-align: right;
            }

            .meta h1 {
                margin: 0;
                font-size: 18px;
            }

            .meta p {
                margin: 4px 0 0;
                color: var(--slate);
                font-size: 11px;
            }

            .summary {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 10px;
                margin: 22px 0;
            }

            .metric {
                padding: 13px 14px;
                border: 1px solid var(--line);
                border-radius: 12px;
                background: var(--soft);
            }

            .metric span {
                display: block;
                color: var(--muted);
                font-size: 9px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }

            .metric strong {
                display: block;
                margin-top: 5px;
                font-size: 14px;
            }

            .positive { color: #059669; }
            .negative { color: #d97706; }

            h2 {
                margin: 24px 0 10px;
                font-size: 13px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th {
                padding: 9px 8px;
                border-bottom: 1px solid var(--line);
                background: var(--soft);
                color: var(--slate);
                font-size: 9px;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-align: left;
                text-transform: uppercase;
            }

            td {
                padding: 9px 8px;
                border-bottom: 1px solid #eef2f7;
                vertical-align: top;
            }

            td.num,
            th.num {
                text-align: right;
                white-space: nowrap;
            }

            .type {
                display: inline-block;
                padding: 2px 7px;
                border-radius: 999px;
                font-size: 9px;
                font-weight: 700;
            }

            .type-deposit { background: #ecfdf5; color: #047857; }
            .type-withdrawal { background: #fffbeb; color: #b45309; }

            .empty {
                padding: 26px;
                border: 1px dashed var(--line);
                border-radius: 12px;
                color: var(--muted);
                text-align: center;
            }

            .footer {
                display: flex;
                justify-content: space-between;
                gap: 16px;
                margin-top: 28px;
                padding-top: 12px;
                border-top: 1px solid var(--line);
                color: var(--muted);
                font-size: 9px;
            }

            .print-actions {
                max-width: 980px;
                margin: 0 auto 14px;
                display: flex;
                justify-content: flex-end;
                gap: 8px;
            }

            .print-actions button,
            .print-actions a {
                padding: 9px 14px;
                border: 1px solid var(--line);
                border-radius: 10px;
                background: #fff;
                color: var(--navy);
                font: inherit;
                font-size: 11px;
                font-weight: 700;
                text-decoration: none;
                cursor: pointer;
            }

            .print-actions button {
                border-color: var(--teal);
                background: var(--teal);
                color: #fff;
            }

            @media (max-width: 720px) {
                body { padding: 14px; }
                .sheet { padding: 22px 16px; }
                .top { flex-direction: column; }
                .meta { text-align: left; }
                .summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                .table-wrap { overflow-x: auto; }
                table { min-width: 640px; }
            }

            @media print {
                @page { size: A4; margin: 12mm; }
                body { padding: 0; background: #fff; font-size: 10px; }
                .sheet { max-width: none; padding: 0; border: 0; border-radius: 0; box-shadow: none; }
                .print-actions { display: none; }
                thead { display: table-header-group; }
                tr { break-inside: avoid; }
            }
        </style>
    </head>
    <body>
        <div class="print-actions">
            <a href="{{ route('reports.index', request()->query()) }}">Kembali</a>
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>

        <main class="sheet">
            <header class="top">
                <div class="brand">
                    <div class="mark">F</div>
                    <div>
                        <p class="brand-name">FINORA</p>
                        <p class="brand-sub">Personal Savings</p>
                    </div>
                </div>

                <div class="meta">
                    <h1>Laporan Keuangan</h1>
                    <p>Periode: {{ $periodLabel }}</p>
                    <p>Dicetak: {{ now()->locale('id')->translatedFormat('d F Y, H:i') }}</p>
                    <p>Akun: {{ auth()->user()->name }} · {{ auth()->user()->email }}</p>
                </div>
            </header>

            <section class="summary" aria-label="Ringkasan laporan">
                <div class="metric">
                    <span>Total setoran</span>
                    <strong class="positive">{{ \App\Support\Currency::format($totalDeposits) }}</strong>
                </div>
                <div class="metric">
                    <span>Total penarikan</span>
                    <strong class="negative">{{ \App\Support\Currency::format($totalWithdrawals) }}</strong>
                </div>
                <div class="metric">
                    <span>Arus bersih periode</span>
                    <strong class="{{ $netPeriod >= 0 ? 'positive' : 'negative' }}">{{ \App\Support\Currency::format($netPeriod) }}</strong>
                </div>
                <div class="metric">
                    <span>Saldo keseluruhan</span>
                    <strong>{{ \App\Support\Currency::format($overallBalance) }}</strong>
                </div>
            </section>

            <h2>Rincian Transaksi</h2>

            @if ($periodTransactionsFull->isEmpty())
                <p class="empty">Tidak ada transaksi pada periode ini.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Target tabungan</th>
                                <th>Jenis</th>
                                <th>Kategori / alasan</th>
                                <th>Keterangan</th>
                                <th>Metode</th>
                                <th class="num">Nominal</th>
                                <th class="num">Saldo setelah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($periodTransactionsFull as $transaction)
                                <tr>
                                    <td>
                                        {{ $transaction->transaction_date->locale('id')->translatedFormat('d M Y') }}
                                        <br>
                                        <span style="color: var(--muted); font-size: 9px;">{{ $transaction->transaction_time ? substr((string) $transaction->transaction_time, 0, 5) : '' }}</span>
                                    </td>
                                    <td>{{ $transaction->savingsGoal?->name ?? '-' }}</td>
                                    <td>
                                        <span class="type {{ $transaction->type === 'deposit' ? 'type-deposit' : 'type-withdrawal' }}">
                                            {{ $transaction->type_label }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $transaction->category_label }}
                                        @if ($transaction->reason)
                                            <br><span style="color: var(--muted); font-size: 9px;">{{ $transaction->reason }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($transaction->description)
                                            {{ $transaction->description }}
                                        @else
                                            <span style="color: var(--muted); font-size: 9px;">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->method_label ?? '-' }}</td>
                                    <td class="num">{{ \App\Support\Currency::format($transaction->amount) }}</td>
                                    <td class="num">{{ \App\Support\Currency::format($transaction->balance_after) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <h2>Ringkasan Bulanan</h2>

            @if (collect($monthly)->isEmpty())
                <p class="empty">Belum ada data bulanan.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th class="num">Setoran</th>
                                <th class="num">Penarikan</th>
                                <th class="num">Arus bersih</th>
                                <th class="num">Saldo akhir bulan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthly as $month)
                                <tr>
                                    <td>{{ $month['full_label'] }}</td>
                                    <td class="num positive">{{ \App\Support\Currency::format($month['deposit']) }}</td>
                                    <td class="num negative">{{ \App\Support\Currency::format($month['withdrawal']) }}</td>
                                    <td class="num">{{ \App\Support\Currency::format($month['net']) }}</td>
                                    <td class="num">{{ \App\Support\Currency::format($month['balance']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <footer class="footer">
                <span>FINORA · Your Savings, Your Future</span>
                <span>Laporan dibuat otomatis dari data transaksi akun Anda.</span>
            </footer>
        </main>
    </body>
</html>
