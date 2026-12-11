<x-layouts::error
    :code="$exception->getStatusCode()"
    house="500"
    :title="__('Something went wrong on our end')"
    :message="__('A little hiccup behind the scenes stopped this page from loading. Your family\'s calendar, lists and recipes are safe, so give it another try in a moment.')"
    :help="__('If it keeps happening, tell us what you were doing and we\'ll help sort it out.')"
    retry
/>
