@props(['location', 'temp', 'high', 'low', 'icon', 'description'])

<div>
    <div class="flex justify-between items-center">
        <flux:text>{{ $location }}</flux:text>
        <x-kiosk.weather-icon :code="$icon" class="size-7" />
        <span class="sr-only">{{ $description }}</span>
    </div>
    <div class="flex justify-between">
        <flux:heading size="xl">{{ $temp }}°</flux:heading>
        <div>
            <flux:text variant="strong"><flux:icon.arrow-up class="inline" variant="micro"/> {{ $high }}°</flux:text>
            <flux:text variant="subtle"><flux:icon.arrow-down class="inline" variant="micro"/> {{ $low }}°</flux:text>
        </div>
    </div>
</div>
