<x-layouts::error
    code="429"
    :title="__('Let\'s take a breather')"
    :message="__('That was a lot of requests in a short time, so we\'ve paused things for a moment. Wait a minute, then try again.')"
    retry
/>
