@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('favicons/web-app-manifest-192x192.png') }}" class="logo" width="32" height="32" alt="">
<span class="wordmark">{!! $slot !!}</span>
</a>
</td>
</tr>
