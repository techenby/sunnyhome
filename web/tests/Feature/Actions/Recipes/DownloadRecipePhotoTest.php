<?php

use App\Actions\Recipes\DownloadRecipePhoto;
use App\Support\PublicHttp;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

function fakePng(): string
{
    $image = imagecreatetruecolor(40, 30);

    ob_start();
    imagepng($image);

    return (string) ob_get_clean();
}

test('it reads every shape of the image value', function (mixed $image, array $urls) {
    expect((new DownloadRecipePhoto)->urls($image, 'https://example.com/recipes/cake'))->toBe($urls);
})->with([
    'a url' => ['https://cdn.example.com/cake.jpg', ['https://cdn.example.com/cake.jpg']],
    'a list of urls' => [['https://cdn.example.com/cake-16x9.jpg', 'https://cdn.example.com/cake-1x1.jpg'], ['https://cdn.example.com/cake-16x9.jpg', 'https://cdn.example.com/cake-1x1.jpg']],
    'an image object' => [['@type' => 'ImageObject', 'url' => 'https://cdn.example.com/cake.jpg', 'width' => 1200], ['https://cdn.example.com/cake.jpg']],
    'an image object with only a content url' => [['@type' => 'ImageObject', 'contentUrl' => 'https://cdn.example.com/cake.jpg'], ['https://cdn.example.com/cake.jpg']],
    'a list of image objects' => [[['@type' => 'ImageObject', 'url' => 'https://cdn.example.com/a.jpg'], ['@type' => 'ImageObject', 'url' => 'https://cdn.example.com/b.jpg']], ['https://cdn.example.com/a.jpg', 'https://cdn.example.com/b.jpg']],
    'a relative url' => ['/images/cake.jpg', ['https://example.com/images/cake.jpg']],
    'a url with escaped characters' => ['https://cdn.example.com/cake.jpg?w=800&amp;h=600', ['https://cdn.example.com/cake.jpg?w=800&h=600']],
    'repeats and blanks' => [['https://cdn.example.com/cake.jpg', '', 'https://cdn.example.com/cake.jpg'], ['https://cdn.example.com/cake.jpg']],
    'more than it will try' => [['https://cdn.example.com/1.jpg', 'https://cdn.example.com/2.jpg', 'https://cdn.example.com/3.jpg', 'https://cdn.example.com/4.jpg'], ['https://cdn.example.com/1.jpg', 'https://cdn.example.com/2.jpg', 'https://cdn.example.com/3.jpg']],
    'another scheme' => [['data:image/png;base64,AAAA', 'ftp://example.com/cake.jpg', 'javascript:alert(1)'], []],
    'an object without a url' => [['@id' => 'https://example.com/#primaryimage'], []],
    'nothing' => [null, []],
]);

test('it downloads the photo as an upload', function () {
    Http::preventStrayRequests();
    Http::fake(['cdn.example.com/photos/Chocolate_Cake.jpg' => fakePhotoResponse()]);

    $photo = (new DownloadRecipePhoto)->handle('https://cdn.example.com/photos/Chocolate_Cake.jpg');

    expect($photo)->toBeInstanceOf(UploadedFile::class)
        ->getClientOriginalName()->toBe('chocolate-cake.jpg')
        ->getMimeType()->toBe('image/jpeg')
        ->extension()->toBe('jpg')
        ->and(array_slice(getimagesize($photo->getRealPath()), 0, 2))->toBe([40, 30]);

    $path = $photo->getRealPath();
    unset($photo);

    expect(file_exists($path))->toBeFalse();
});

test('it tries the next photo when one fails', function () {
    Http::preventStrayRequests();
    Http::fake([
        'cdn.example.com/missing.jpg' => Http::response('', 404),
        'cdn.example.com/cake.jpg' => fakePhotoResponse(),
    ]);

    $photo = (new DownloadRecipePhoto)->handle(['https://cdn.example.com/missing.jpg', 'https://cdn.example.com/cake.jpg']);

    expect($photo)->getClientOriginalName()->toBe('cake.jpg');
});

test('it refuses what is not a photo it accepts', function (Closure $response) {
    Http::preventStrayRequests();
    Http::fake(['cdn.example.com/*' => $response()]);

    expect((new DownloadRecipePhoto)->handle('https://cdn.example.com/cake.jpg'))->toBeNull();
})->with([
    'a page' => fn () => fn () => Http::response('<html></html>', 200, ['Content-Type' => 'text/html']),
    'an svg' => fn () => fn () => Http::response('<svg xmlns="http://www.w3.org/2000/svg"></svg>', 200, ['Content-Type' => 'image/svg+xml']),
    'text sent as a photo' => fn () => fn () => Http::response('not really a photo', 200, ['Content-Type' => 'image/jpeg']),
    'a photo sent as something else' => fn () => fn () => fakePhotoResponse('application/octet-stream'),
    'an error' => fn () => fn () => Http::response('', 500),
    'a photo with too many pixels' => fn () => fn () => Http::response(substr_replace(fakePng(), pack('NN', 10_000, 10_000), 16, 8), 200, ['Content-Type' => 'image/png']),
    'a damaged photo' => fn () => fn () => Http::response(substr_replace(fakePng(), str_repeat("\0", 20), strpos(fakePng(), 'IDAT') + 4, 20), 200, ['Content-Type' => 'image/png']),
    'a photo that is too large' => fn () => fn () => Http::response(str_repeat('a', PublicHttp::MAX_BYTES + 1), 200, ['Content-Type' => 'image/jpeg']),
]);

test('it refuses photos on private addresses', function () {
    Http::preventStrayRequests();
    $this->resolveHostsTo(['192.168.1.10']);

    expect((new DownloadRecipePhoto)->handle('https://router.example.com/cake.jpg'))->toBeNull();

    Http::assertNothingSent();
});

test('it stops trying once the photos have taken too long', function () {
    Http::preventStrayRequests();
    Http::fake([
        'cdn.example.com/slow.jpg' => function () {
            $this->travel(DownloadRecipePhoto::MAX_SECONDS)->seconds();

            return Http::response('', 504);
        },
        'cdn.example.com/*' => fakePhotoResponse(),
    ]);

    expect((new DownloadRecipePhoto)->handle(['https://cdn.example.com/slow.jpg', 'https://cdn.example.com/cake.jpg']))->toBeNull();

    Http::assertSentCount(1);
});
