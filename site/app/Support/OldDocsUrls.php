<?php

declare(strict_types=1);

namespace App\Support;

final class OldDocsUrls
{
    private const string GITHUB_DOCS = 'https://github.com/techenby/sunnyhome/blob/main/docs/';

    public const array PATHS = [
        'users' => '/docs',
        'users/getting-started' => '/docs/getting-started',
        'users/routines' => '/docs/routines',
        'users/checklists' => '/docs/checklists',
        'users/recipes' => '/docs/recipes',
        'users/inventory' => '/docs/inventory',
        'users/teams' => '/docs/teams',
        'users/account-and-security' => '/docs/account-and-security',
        'users/mobile-app' => '/docs/mobile-app',
        'users/ai-assistants' => '/docs/ai-assistants',
        'users/self-hosting' => '/docs/self-hosting',
        'users/kiosk' => '/docs/kiosk',
        'users/kiosk/getting-started' => '/docs/kiosk/set-up',
        'users/kiosk/display-settings' => '/docs/kiosk/display-settings',
        'users/kiosk/calendar-feeds' => '/docs/kiosk/calendar-feeds',
        'developers' => self::GITHUB_DOCS . 'README.md',
        'developers/architecture' => self::GITHUB_DOCS . 'architecture.md',
        'developers/database' => self::GITHUB_DOCS . 'database.md',
        'developers/local-development' => self::GITHUB_DOCS . 'local-development.md',
        'developers/http-api' => self::GITHUB_DOCS . 'web/http-api.md',
        'developers/mcp/setup' => self::GITHUB_DOCS . 'web/mcp.md',
        'developers/mobile-ota' => self::GITHUB_DOCS . 'mobile/ota.md',
        'developers/components/dashboard' => self::GITHUB_DOCS . 'web/components/dashboard.md',
        'developers/components/tables' => self::GITHUB_DOCS . 'web/components/tables.md',
    ];

    public const array ANCHORS = [
        '/docs/getting-started' => [
            'use-the-dashboard' => 'the-dashboard',
            'move-around-sunnyhome' => 'find-your-way-around',
            'next-steps' => 'whats-next',
        ],
        '/docs/routines' => [
            'create-a-routine-in-the-main-app' => 'create-a-routine-in-the-web-app',
            'how-daily-completion-works' => 'how-checking-off-works',
        ],
        '/docs/checklists' => [
            'create-a-list-in-the-main-app' => 'create-a-list-in-the-web-app',
            'work-with-lists' => 'use-your-lists',
        ],
        '/docs/recipes' => [
            'organize-ingredients-and-instructions-with-headings' => 'group-ingredients-and-steps',
            'find-remix-and-organize-recipes' => 'find-remix-and-copy-recipes',
        ],
        '/docs/inventory' => [
            'choose-an-entry-type' => 'choose-what-kind-it-is',
            'add-an-inventory-entry' => 'add-something',
            'view-an-entry' => 'look-at-one-thing',
            'search-filter-and-update-inventory' => 'find-filter-and-change-things',
        ],
        '/docs/teams' => [
            'understand-roles' => 'roles',
            'transfer-ownership' => 'hand-over-ownership',
        ],
        '/docs/mobile-app' => [
            'offline-mode-and-syncing' => 'using-it-offline',
            'when-syncing-happens' => 'using-it-offline',
            'what-requires-a-connection' => 'what-needs-a-connection',
            'settings-appearance-and-privacy' => 'settings',
            'what-still-requires-the-website' => 'what-you-do-on-the-website',
        ],
        '/docs/kiosk/set-up' => [
            'refresh-and-automatic-recovery' => 'keeping-it-up-to-date',
        ],
        '/docs/kiosk/display-settings' => [
            'configure-kiosk-settings' => 'change-kiosk-settings',
            'who-can-change-which-settings' => 'change-kiosk-settings',
            'calendar-layout-and-event-style' => 'calendar-view-and-event-style',
        ],
        '/docs/kiosk/calendar-feeds' => [
            'troubleshoot-failing-feeds' => 'if-a-feed-stops-working',
        ],
    ];

    public static function target(string $path): ?string
    {
        return self::PATHS[trim($path, '/')] ?? null;
    }

    /**
     * @return array<string, string>
     */
    public static function anchors(string $target): array
    {
        return self::ANCHORS[$target] ?? [];
    }

    /**
     * @return list<string>
     */
    public static function urls(): array
    {
        return array_map(fn (string $path): string => "/docs/{$path}", array_keys(self::PATHS));
    }
}
