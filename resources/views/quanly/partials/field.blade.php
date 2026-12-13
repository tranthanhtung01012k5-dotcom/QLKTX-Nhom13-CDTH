<label class="form-field">
    {{ $label }}
    <input
        type="{{ $type ?? 'text' }}"
        name="{{ $name }}"
        value="{{ old($name, data_get($item ?? null, $name)) }}"
        @if (($type ?? '') === 'password') autocomplete="new-password" @endif
    >
    @error($name)
        <span class="form-error">{{ $message }}</span>
    @enderror
</label>
