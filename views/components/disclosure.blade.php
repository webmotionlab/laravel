@props(['label'])
<details {{ $attributes }}>
    <summary>{{ $label }}</summary>
    {{ $slot }}
</details>
