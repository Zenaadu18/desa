@props([
    'name',
    'label',
    'required' => false,
    'accept' => '.jpg,.jpeg,.png,.pdf',
])

@php
    $id = 'file_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name);
@endphp

<div>
    <label for="{{ $id }}" class="civic-label">
        {{ $label }} @if($required)<span class="text-rose-600">*</span>@endif
    </label>
    <input id="{{ $id }}" type="file" name="{{ $name }}" accept="{{ $accept }}" {{ $required ? 'required' : '' }}
        class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 p-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-civic-navy file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-700 transition-colors">
</div>

