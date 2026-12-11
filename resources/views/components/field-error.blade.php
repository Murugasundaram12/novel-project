@props([
    'field',
    'bag' => 'default',
])

@php
    $errorBag = $errors->getBag($bag);
    $messages = $errorBag->get($field);
    $safeId = 'nv-err-' . preg_replace('/[^a-zA-Z0-9_-]+/', '-', (string) $field);
@endphp

@if (!empty($messages))
    <div id="{{ $safeId }}" class="nv-field-error" data-server-error="1" data-error-for="{{ $field }}" role="alert">
        <svg class="nv-field-error-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
        </svg>
        <span>{{ $messages[0] }}</span>
    </div>
@endif
