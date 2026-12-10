@props(['title' => null, 'description' => null, 'sendsUnknownPathsToApp' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['title' => $title, 'description' => $description, 'sendsUnknownPathsToApp' => $sendsUnknownPathsToApp])
    </head>
    <body class="flex min-h-dvh flex-col bg-white antialiased dark:bg-zinc-800">
        @include('partials.public-header')

        <div class="mx-auto w-full max-w-4xl flex-1 px-6 py-10">
            {{ $slot }}
        </div>

        @include('partials.footer')

        <x-screensize />

        @livewireScripts
        @fluxScripts
    </body>
</html>
