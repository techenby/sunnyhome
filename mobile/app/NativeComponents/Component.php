<?php

namespace App\NativeComponents;

use App\Http\Integrations\Sunny\SunnyStore;
use Native\Mobile\Edge\NativeComponent;
use ZXN\NativeWatch\Mobile\Concerns\ReportsNativeUiErrors;

abstract class Component extends NativeComponent
{
    use ReportsNativeUiErrors;

    protected function openEmailVerification(): void
    {
        app(SunnyStore::class)->requireEmailVerification();
        $this->replace('/verify-email');
    }
}
