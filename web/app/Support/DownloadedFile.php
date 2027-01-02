<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * A file the server fetched, handled like an upload.
 *
 * It lives in a tmpfile(), which PHP deletes itself when the handle is closed or the process ends, even if a request fails part way.
 */
class DownloadedFile extends UploadedFile
{
    /** @var resource */
    private $temporaryFile;

    public static function fromContents(string $contents, string $name, string $mimeType): self
    {
        $temporaryFile = tmpfile();

        throw_if($temporaryFile === false, RuntimeException::class, 'The download could not be saved.');

        $path = stream_get_meta_data($temporaryFile)['uri'] ?? null;

        if ($path === null || fwrite($temporaryFile, $contents) !== strlen($contents) || ! fflush($temporaryFile)) {
            fclose($temporaryFile);

            throw new RuntimeException('The download could not be saved.');
        }

        $file = new self($path, $name, $mimeType, test: true);
        $file->temporaryFile = $temporaryFile;

        return $file;
    }

    public function __destruct()
    {
        if (is_resource($this->temporaryFile)) {
            fclose($this->temporaryFile);
        }
    }
}
