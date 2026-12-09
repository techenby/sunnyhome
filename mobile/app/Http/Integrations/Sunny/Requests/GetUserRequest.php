<?php

namespace App\Http\Integrations\Sunny\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetUserRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private readonly bool $checkNewsletter = false) {}

    public function resolveEndpoint(): string
    {
        return '/user';
    }

    /**
     * @return array{check_newsletter?: int}
     */
    protected function defaultQuery(): array
    {
        return $this->checkNewsletter ? ['check_newsletter' => 1] : [];
    }
}
