<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="robots" content="noindex" />
        <title>{{ __('This page moved') }}</title>
        <link rel="canonical" href="{{ url($target) }}" />
        <script>
            (() => {
                const anchors = @js((object) $anchors);
                const hash = decodeURIComponent(location.hash.slice(1));
                location.replace(@js($target) + (hash ? '#' + (anchors[hash] ?? hash) : ''));
            })();
        </script>
        <meta http-equiv="refresh" content="0;url={{ $target }}" />
    </head>
    <body>
        <p>{{ __('This page moved to') }} <a href="{{ $target }}">{{ $target }}</a>.</p>
    </body>
</html>
