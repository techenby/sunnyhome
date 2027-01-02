<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * A file the server fetched, handled like an upload. Its temporary copy is deleted once the object is gone.
 */
class DownloadedFile extends UploadedFile
{
    public static function fromContents(string $contents, string $name, string $mimeType): self
    {
        $path = tempnam(sys_get_temp_dir(), 'download');

        throw_if($path === false || file_put_contents($path, $contents) === false, RuntimeException::class, 'The download could not be saved.');

        return new self($path, $name, $mimeType, test: true);
    }

    public function __destruct()
    {
        if (is_file($this->getPathname())) {
            File::delete($this->getPathname());
        }
    }
}
