<?php

namespace App\Http\Integrations\Sunny\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class PreviewRecipeImportRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $teamSlug,
        private readonly string $url,
        private readonly ?string $pageData = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/teams/'.rawurlencode($this->teamSlug).'/recipes/import/preview';
    }

    /**
     * The page's recipe structured data rides along when the phone has it, so the server can
     * read sites that refuse its own request.
     *
     * @return array{url: string, page_data?: string}
     */
    protected function defaultBody(): array
    {
        return $this->pageData === null
            ? ['url' => $this->url]
            : ['url' => $this->url, 'page_data' => $this->pageData];
    }
}
