@props(['location', 'temp', 'high', 'low', 'icon', 'description'])

<div>
    <div class="flex justify-between items-center">
        <flux:text>{{ $location }}</flux:text>
        <img src="{{ route('kiosk.weather-icon', $icon) }}" alt="{{ $description }}" class="size-8 -mr-1.5 shrink-0 overflow-hidden" />
    </div>
    <div class="flex justify-between">
        <flux:heading size="xl">{{ $temp }}°</flux:heading>
        <div>
            <flux:text variant="strong"><flux:icon.arrow-up class="inline" variant="micro"/> {{ $high }}°</flux:text>
            <flux:text variant="subtle"><flux:icon.arrow-down class="inline" variant="micro"/> {{ $low }}°</flux:text>
        </div>
    </div>
</div>
