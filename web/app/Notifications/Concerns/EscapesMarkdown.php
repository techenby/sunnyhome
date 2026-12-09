<?php

declare(strict_types=1);

namespace App\Notifications\Concerns;

trait EscapesMarkdown
{
    private function plain(string $text): string
    {
        return addcslashes($text, '\\`*_[]()#!|~');
    }
}
