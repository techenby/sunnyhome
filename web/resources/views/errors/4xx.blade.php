<x-layouts::error
    :code="$exception->getStatusCode()"
    house="404"
    :title="__('We couldn\'t open that page')"
    :message="__('Something about the request didn\'t look right, so we couldn\'t open this page.')"
    :help="__('If you think something should be here, tell us where the link came from and we\'ll help track it down.')"
/>
