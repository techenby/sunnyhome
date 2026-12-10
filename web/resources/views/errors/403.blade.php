<x-layouts::error
    code="403"
    :title="__('This door is locked')"
    :message="__('You don\'t have access to this page. It may belong to another family, or need permission someone in your family hasn\'t given you.')"
    :help="__('If you think you should be able to see it, tell us where the link came from and we\'ll take a look.')"
/>
