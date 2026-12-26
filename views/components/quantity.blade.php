@props(['label' => 'Quantity', 'max' => 99, 'value' => 1])
<label>
    {{ $label }}
    <input type="number" min="1" max="{{ $max }}" step="1" required
        value="{{ $value }}" {{ $attributes->except(['type', 'min', 'step']) }}>
</label>
