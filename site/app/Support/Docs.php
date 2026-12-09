<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Statamic\Contracts\Entries\Entry;
use Statamic\Facades\Collection as Collections;
use Statamic\Fields\Values;
use Statamic\Structures\Page;

/**
 * @phpstan-type NavItem array{id: string, title: string, url: string, description: string, icon: string, color: string, children: list<array<string, mixed>>}
 * @phpstan-type Heading array{id: string, text: string, level: int}
 */
final class Docs
{
    public const array GROUPS = [
        'start' => 'Start here',
        'house' => 'Around the house',
        'wall' => 'On the wall',
        'people' => 'Your people',
        'more' => 'More ways in',
    ];

    public const array PLATFORMS = [
        'web' => ['label' => 'Web', 'icon' => 'computer-desktop'],
        'mobile' => ['label' => 'Mobile', 'icon' => 'device-phone-mobile'],
        'kiosk' => ['label' => 'Kiosk', 'icon' => 'tv'],
    ];

    public const array COLORS = [
        'coral' => 'bg-accent/10 text-accent-content',
        'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300',
        'green' => 'bg-green-100 text-green-700 dark:bg-green-400/15 dark:text-green-300',
        'blue' => 'bg-blue-100 text-blue-800 dark:bg-blue-400/15 dark:text-blue-300',
        'violet' => 'bg-violet-100 text-violet-700 dark:bg-violet-400/15 dark:text-violet-300',
        'gray' => 'bg-zinc-100 text-zinc-500 dark:bg-white/10 dark:text-zinc-300',
    ];

    /**
     * @return list<array{label: string, items: list<NavItem>}>
     */
    public static function nav(): array
    {
        $home = self::home();

        return collect($home ? [$home] : [])
            ->concat(self::pages())
            ->groupBy(fn (Page $page): string => (string) $page->entry()->get('group'))
            ->map(fn (Collection $pages, string $group): array => [
                'label' => self::GROUPS[$group] ?? '',
                'items' => $pages->map(fn (Page $page): array => [
                    ...self::item($page->entry()),
                    'children' => $page->entry()->id() === $home?->entry()->id() ? [] : self::published($page)->map(fn (Page $child): array => self::item($child->entry()))->all(),
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array{previous: ?NavItem, next: ?NavItem, position: int, total: int}
     */
    public static function neighbours(Entry $entry): array
    {
        $entries = self::pages()
            ->flatMap(fn (Page $page): array => [$page->entry(), ...self::published($page)->map(fn (Page $child): Entry => $child->entry())->all()])
            ->values();

        $index = $entries->search(fn (Entry $candidate): bool => $candidate->id() === $entry->id());

        return [
            'previous' => $index > 0 ? self::item($entries[$index - 1]) : null,
            'next' => $index !== false && $index < $entries->count() - 1 ? self::item($entries[$index + 1]) : null,
            'position' => $index === false ? 0 : $index + 1,
            'total' => $entries->count(),
        ];
    }

    /**
     * @return list<array{label: string, url: ?string}>
     */
    public static function breadcrumbs(Entry $entry): array
    {
        $crumbs = [['label' => __('Docs'), 'url' => self::root()?->url()]];

        if ($entry->id() === self::root()?->id()) {
            return [];
        }

        $parent = $entry->parent();
        $top = $parent && $parent->id() !== self::root()?->id() ? $parent : $entry;

        if (filled($group = self::GROUPS[$top->get('group')] ?? null)) {
            $crumbs[] = ['label' => $group, 'url' => null];
        }

        if ($top->id() !== $entry->id()) {
            $crumbs[] = ['label' => self::navTitle($top), 'url' => $top->url()];
        }

        return $crumbs;
    }

    /**
     * @param  list<array<string, mixed>>  $blocks  the augmented Bard value
     * @return array{blocks: list<array<string, mixed>>, headings: list<Heading>}
     */
    public static function article(array $blocks): array
    {
        $headings = [];
        $used = [];

        $blocks = array_map(fn ($block): array => $block instanceof Values ? $block->all() : (array) $block, $blocks);

        foreach ($blocks as $i => $block) {
            if ((string) ($block['type'] ?? null) !== 'text') {
                continue;
            }

            $blocks[$i]['text'] = preg_replace_callback('/<h([23])>(.*?)<\/h\1>/s', function (array $match) use (&$headings, &$used): string {
                $text = html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5);
                $id = $base = Str::slug($text) ?: 'section';

                for ($n = 2; isset($used[$id]); $n++) {
                    $id = "{$base}-{$n}";
                }

                $used[$id] = true;
                $headings[] = ['id' => $id, 'text' => $text, 'level' => (int) $match[1]];

                return "<h{$match[1]} id=\"{$id}\">{$match[2]}</h{$match[1]}>";
            }, (string) $blocks[$i]['text']);
        }

        foreach ($blocks as $i => $block) {
            if ((string) ($block['type'] ?? null) === 'text') {
                $blocks[$i]['text'] = str_replace('<pre>', '<pre tabindex="0">', (string) $block['text']);
            }
        }

        return ['blocks' => array_values($blocks), 'headings' => $headings];
    }

    public static function color(?string $color): string
    {
        return self::COLORS[$color] ?? self::COLORS['gray'];
    }

    public static function icon(?string $icon): string
    {
        return filled($icon) ? $icon : 'document-text';
    }

    public static function navTitle(Entry $entry): string
    {
        return (string) ($entry->get('nav_title') ?: $entry->get('title'));
    }

    public static function root(): ?Entry
    {
        return self::home()?->entry();
    }

    /**
     * @return NavItem
     */
    private static function item(Entry $entry): array
    {
        return [
            'id' => (string) $entry->id(),
            'title' => self::navTitle($entry),
            'url' => (string) $entry->url(),
            'description' => (string) $entry->get('description'),
            'icon' => self::icon($entry->get('icon')),
            'color' => self::color($entry->get('color')),
            'children' => [],
        ];
    }

    /**
     * @return Collection<int, Page>
     */
    private static function pages(): Collection
    {
        $home = self::home();

        return $home ? self::published($home) : collect();
    }

    /**
     * @return Collection<int, Page>
     */
    private static function published(Page $parent): Collection
    {
        return $parent->pages()->all()
            ->filter(fn (Page $page): bool => $page->entry()?->published() ?? false)
            ->values();
    }

    private static function home(): ?Page
    {
        return Collections::find('docs')?->structure()?->in('default')->pages()->all()->first();
    }
}
