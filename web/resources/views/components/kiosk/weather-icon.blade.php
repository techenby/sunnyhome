@props(['code'])

@php
$icon = match (substr((string) $code, 0, 2)) {
    '01' => str_ends_with($code, 'n') ? 'weather-moon' : 'weather-sun',
    '02' => str_ends_with($code, 'n') ? 'cloud-moon' : 'cloud-sun',
    '03' => 'weather-cloud',
    '04' => 'cloudy',
    '09' => 'cloud-drizzle',
    '10' => str_ends_with($code, 'n') ? 'cloud-moon-rain' : 'cloud-sun-rain',
    '11' => 'cloud-lightning',
    '13' => 'cloud-snow',
    '50' => 'cloud-fog',
    default => null,
};
@endphp

@if ($icon)
    <flux:icon :name="$icon" {{ $attributes }} />
@endif
