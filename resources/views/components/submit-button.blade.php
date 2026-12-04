@props(['label' => 'Simpan', 'loading' => 'Memproses...', 'icon' => 'check', 'class' => 'btn btn-primary'])

<button
    type="submit"
    {{ $attributes->merge(['class' => $class]) }}
    x-bind:disabled="typeof submitting !== 'undefined' && submitting"
>
    <svg x-show="typeof submitting !== 'undefined' && submitting" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V1.5A10.5 10.5 0 0 0 1.5 12H4Z"></path>
    </svg>
    <span x-show="!(typeof submitting !== 'undefined' && submitting)" x-cloak>
        <x-icon :name="$icon" class="h-4 w-4" />
    </span>
    <span x-text="(typeof submitting !== 'undefined' && submitting) ? @js($loading) : @js($label)">{{ $label }}</span>
</button>
