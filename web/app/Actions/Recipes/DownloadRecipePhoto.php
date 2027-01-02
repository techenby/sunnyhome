<?php

declare(strict_types=1);

namespace App\Actions\Recipes;

use App\Actions\Photos\CreateThumbnail;
use App\Support\DownloadedFile;
use App\Support\PublicHttp;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;

/**
 * Downloads the photo named by a recipe's structured data `image` value, so it can be saved like an uploaded photo.
 */
class DownloadRecipePhoto
{
    /** @var array<string, string> */
    public const array TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    public const int MAX_ATTEMPTS = 3;

    public const int MAX_DIMENSION = 10_000;

    /**
     * Download the first photo that works, or null when none does.
     */
    public function handle(mixed $image, ?string $pageUrl = null): ?UploadedFile
    {
        foreach ($this->urls($image, $pageUrl) as $url) {
            $photo = $this->download($url);

            if ($photo instanceof UploadedFile) {
                return $photo;
            }
        }

        return null;
    }

    /**
     * Read the photo addresses from an `image` value: a URL, an ImageObject with a `url` or `contentUrl`, or a list of either.
     *
     * @return list<string>
     */
    public function urls(mixed $image, ?string $pageUrl = null): array
    {
        return array_values(collect($this->candidates($image))
            ->map(fn (string $url): ?string => $this->absolute(trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')), $pageUrl))
            ->filter()
            ->unique()
            ->take(self::MAX_ATTEMPTS)
            ->all());
    }

    /** @return list<string> */
    private function candidates(mixed $image, int $depth = 0): array
    {
        if (is_string($image)) {
            return [$image];
        }

        if (! is_array($image) || $depth > 2) {
            return [];
        }

        if (! array_is_list($image)) {
            return $this->candidates($image['url'] ?? $image['contentUrl'] ?? null, $depth + 1);
        }

        return array_merge(...array_map(fn (mixed $item): array => $this->candidates($item, $depth + 1), $image));
    }

    private function absolute(string $url, ?string $pageUrl): ?string
    {
        if ($url === '' || mb_strlen($url) > 2048) {
            return null;
        }

        try {
            $uri = $pageUrl === null ? new Uri($url) : UriResolver::resolve(new Uri($pageUrl), new Uri($url));
        } catch (Throwable) {
            return null;
        }

        return in_array($uri->getScheme(), ['http', 'https'], true) && $uri->getHost() !== '' ? (string) $uri : null;
    }

    private function download(string $url): ?UploadedFile
    {
        try {
            $response = resolve(PublicHttp::class)->get($url, [
                'User-Agent' => 'Mozilla/5.0 (compatible; RecipeImporter/1.0)',
                'Accept' => implode(', ', array_keys(self::TYPES)),
            ]);
        } catch (Throwable) {
            return null;
        }

        $declaredType = Str::of((string) $response->header('Content-Type'))->before(';')->trim()->lower()->value();

        if (! $response->successful() || ! array_key_exists($declaredType, self::TYPES)) {
            return null;
        }

        $contents = $response->body();
        $size = @getimagesizefromstring($contents);

        if (
            $size === false
            || ! array_key_exists($size['mime'], self::TYPES)
            || $size[0] > self::MAX_DIMENSION
            || $size[1] > self::MAX_DIMENSION
            || strlen($contents) > CreateThumbnail::MAX_KILOBYTES * 1024
        ) {
            return null;
        }

        return DownloadedFile::fromContents($contents, $this->filename($url, $size['mime']), $size['mime']);
    }

    private function filename(string $url, string $mimeType): string
    {
        $name = Str::slug(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME));

        return Str::limit($name === '' ? 'photo' : $name, 100, '') . '.' . self::TYPES[$mimeType];
    }
}
