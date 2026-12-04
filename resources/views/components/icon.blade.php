@props(['name', 'class' => 'h-5 w-5'])

<svg
    {{ $attributes->merge([
        'class' => $class,
        'xmlns' => 'http://www.w3.org/2000/svg',
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '1.8',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden' => 'true',
    ]) }}
>
    @switch($name)
        @case('dashboard')
            <rect width="7" height="9" x="3" y="3" rx="1.5" />
            <rect width="7" height="5" x="14" y="3" rx="1.5" />
            <rect width="7" height="9" x="14" y="12" rx="1.5" />
            <rect width="7" height="5" x="3" y="16" rx="1.5" />
            @break

        @case('wallet')
            <path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0 0 4h14a2 2 0 0 1 2 2v2h-3a2 2 0 0 0 0 4h3a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2" />
            <path d="M3 5v12a2 2 0 0 0 2 2h14" />
            <path d="M16 13h.01" />
            @break

        @case('transactions')
            <path d="M8 3 4 7l4 4" />
            <path d="M4 7h16" />
            <path d="m16 21 4-4-4-4" />
            <path d="M20 17H4" />
            @break

        @case('report')
            <path d="M3 3v18h18" />
            <path d="M18 17V9" />
            <path d="M13 17V5" />
            <path d="M8 17v-3" />
            @break

        @case('user')
            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
            @break

        @case('logout')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <polyline points="16 17 21 12 16 7" />
            <line x1="21" x2="9" y1="12" y2="12" />
            @break

        @case('menu')
            <line x1="4" x2="20" y1="6" y2="6" />
            <line x1="4" x2="20" y1="12" y2="12" />
            <line x1="4" x2="20" y1="18" y2="18" />
            @break

        @case('close')
            <path d="M18 6 6 18" />
            <path d="m6 6 12 12" />
            @break

        @case('plus')
            <path d="M5 12h14" />
            <path d="M12 5v14" />
            @break

        @case('deposit')
            <path d="M17 7 7 17" />
            <path d="M17 17H7V7" />
            @break

        @case('withdraw')
            <path d="M7 17 17 7" />
            <path d="M7 7h10v10" />
            @break

        @case('calendar')
            <rect width="18" height="18" x="3" y="4" rx="2" />
            <path d="M16 2v4" />
            <path d="M8 2v4" />
            <path d="M3 10h18" />
            @break

        @case('search')
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
            @break

        @case('filter')
            <path d="M22 3H2l8 9.46V19l4 2v-8.54Z" />
            @break

        @case('edit')
            <path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
            <path d="m15 5 4 4" />
            @break

        @case('trash')
            <path d="M3 6h18" />
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            <line x1="10" x2="10" y1="11" y2="17" />
            <line x1="14" x2="14" y1="11" y2="17" />
            @break

        @case('eye')
            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
            <circle cx="12" cy="12" r="3" />
            @break

        @case('eye-off')
            <path d="M17.94 17.94 21 21" />
            <path d="M10.12 10.12a3 3 0 1 0 4.24 4.24" />
            <path d="M6.61 6.61 2 2" />
            <path d="M22 12s-3-7-10-7-10 7-10 7 3 7 10 7 10-7 10-7Z" />
            <circle cx="12" cy="12" r="3" />
            @break

        @case('target')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="12" cy="12" r="1" />
            @break

        @case('trending-up')
            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
            <polyline points="16 7 22 7 22 13" />
            @break

        @case('banknote')
            <rect width="20" height="12" x="2" y="6" rx="2" />
            <circle cx="12" cy="12" r="2" />
            <path d="M6 12h.01M18 12h.01" />
            @break

        @case('check')
            <path d="M20 6 9 17l-5-5" />
            @break

        @case('check-circle')
            <path d="M21.8 10A10 10 0 1 1 17 3.34" />
            <path d="m9 11 3 3L22 4" />
            @break

        @case('alert-circle')
            <circle cx="12" cy="12" r="10" />
            <line x1="12" x2="12" y1="8" y2="12" />
            <line x1="12" x2="12.01" y1="16" y2="16" />
            @break

        @case('info')
            <circle cx="12" cy="12" r="10" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <polyline points="12 7 12 12 15.5 14" />
            @break

        @case('chevron-right')
            <path d="m9 18 6-6-6-6" />
            @break

        @case('chevron-left')
            <path d="m15 18-6-6 6-6" />
            @break

        @case('arrow-left')
            <path d="m12 19-7-7 7-7" />
            <path d="M19 12H5" />
            @break

        @case('arrow-right')
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
            @break

        @case('shield')
            <path d="M20 13c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V6l8-3 8 3Z" />
            <path d="m9 12 2 2 4-4" />
            @break

        @case('lock')
            <rect width="18" height="11" x="3" y="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            @break

        @case('mail')
            <rect width="20" height="16" x="2" y="4" rx="2" />
            <path d="m22 7-9.1 5.4a2 2 0 0 1-2 0L2 7" />
            @break

        @case('pie')
            <path d="M21.21 15.89A10 10 0 1 1 8 2.83" />
            <path d="M22 12A10 10 0 0 0 12 2v10z" />
            @break

        @case('sparkles')
            <path d="m12 3-1.9 5.1L5 10l5.1 1.9L12 17l1.9-5.1L19 10l-5.1-1.9Z" />
            <path d="M5 3v4M3 5h4M19 17v4M17 19h4" />
            @break

        @case('laptop')
            <rect width="18" height="12" x="3" y="4" rx="2" />
            <path d="M2 20h20" />
            <path d="M7 20v-4h10v4" />
            @break

        @case('phone')
            <rect width="12" height="20" x="6" y="2" rx="2" />
            <path d="M11 18h2" />
            @break

        @case('education')
            <path d="M22 10 12 5 2 10l10 5 10-5Z" />
            <path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" />
            <path d="M22 10v6" />
            @break

        @case('home')
            <path d="m3 10 9-7 9 7" />
            <path d="M5 9v11h14V9" />
            <path d="M9 20v-6h6v6" />
            @break

        @case('car')
            <path d="M5 17h14" />
            <path d="m5 17-1-5 2-5h12l2 5-1 5" />
            <path d="M7 17v2M17 17v2" />
            <circle cx="7.5" cy="14" r=".5" fill="currentColor" />
            <circle cx="16.5" cy="14" r=".5" fill="currentColor" />
            @break

        @case('plane')
            <path d="M17.8 19.2 16 11l3.5-3.5a2.1 2.1 0 0 0-3-3L13 8 4.8 6.2a1 1 0 0 0-.9 1.6l5.2 3.5-2 2H4l-1 2 4 1 1 4 2-1v-3.1l2-2 3.5 5.2a1 1 0 0 0 1.6-.9Z" />
            @break

        @case('emergency')
            <path d="M12 3 3 8v5c0 5 3.8 7.6 9 9 5.2-1.4 9-4 9-9V8Z" />
            <path d="M12 8v6M9 11h6" />
            @break

        @case('gift')
            <rect width="18" height="14" x="3" y="8" rx="2" />
            <path d="M12 8v14M3 12h18" />
            <path d="M7.5 8a2.5 2.5 0 1 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 1 1 0 5" />
            @break

        @case('camera')
            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
            <circle cx="12" cy="13" r="3" />
            @break

        @case('bike')
            <circle cx="5.5" cy="17.5" r="3.5" />
            <circle cx="18.5" cy="17.5" r="3.5" />
            <path d="M15 6a1 1 0 1 1 0-2h2l2 4-4 6H8l-2-4h4l3 4" />
            <path d="M6 14 9 8l3 6" />
            @break

        @case('heart')
            <path d="M19 14c1.5-1.5 3-3.4 3-5.5A5.5 5.5 0 0 0 12 5a5.5 5.5 0 0 0-10 3.5C2 12 6 15 12 21c2.1-2.1 4.2-3.9 5.8-5.4" />
            @break

        @case('minus')
            <path d="M5 12h14" />
            @break

        @case('bell')
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10.3 21a2 2 0 0 0 3.4 0" />
            @break

        @case('settings')
            <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1 1.55V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.11-1.55 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.55-1H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.64 8.9a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.7 1.7 0 0 0 1.87.34H9a1.7 1.7 0 0 0 1-1.55V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1 1.55 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.7 1.7 0 0 0-.34 1.87V9a1.7 1.7 0 0 0 1.55 1H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.55 1Z" />
            @break

        @case('panel-left')
            <rect width="18" height="18" x="3" y="3" rx="2" />
            <path d="M9 3v18" />
            @break

        @case('download')
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="7 10 12 15 17 10" />
            <line x1="12" x2="12" y1="15" y2="3" />
            @break

        @case('printer')
            <polyline points="6 9 6 2 18 2 18 9" />
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
            <rect width="12" height="8" x="6" y="14" rx="1" />
            @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
