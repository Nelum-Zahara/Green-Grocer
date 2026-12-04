@props([
    'name' => 'password',
    'id' => null,
    'placeholder' => '••••••••',
    'required' => true,
    'dark' => false,
    'autocomplete' => null,
])

@php
    $inputId = $id ?? $name;
    $inputClasses = $dark
        ? 'w-full bg-stone-950 border border-stone-700 rounded-xl pl-4 pr-11 py-2.5 text-sm text-white placeholder-stone-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500'
        : 'w-full bg-stone-50 border border-stone-200 rounded-xl pl-4 pr-11 py-2.5 text-sm text-stone-900 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600';
    $buttonClasses = $dark
        ? 'absolute inset-y-0 right-0 flex items-center px-3.5 text-stone-400 hover:text-emerald-400 focus:outline-none transition'
        : 'absolute inset-y-0 right-0 flex items-center px-3.5 text-stone-400 hover:text-emerald-700 focus:outline-none transition';
@endphp

<div class="relative" data-password-wrapper>
    <input
        id="{{ $inputId }}"
        type="password"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        data-password-input
        {{ $attributes->merge(['class' => $inputClasses]) }}
    >
    <button
        type="button"
        data-password-toggle
        aria-label="Show password"
        aria-pressed="false"
        title="Show / Hide password"
        class="{{ $buttonClasses }}"
    >
        <!-- Eye Open (Password Hidden -> Click to Show) -->
        <svg data-eye-open class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        <!-- Eye Closed (Password Visible -> Click to Hide) -->
        <svg data-eye-closed class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
        </svg>
    </button>
</div>
