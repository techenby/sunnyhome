# SunnyHome website

The public website at [sunnyhome.app](https://sunnyhome.app): the landing page, the user guides, comparison pages, costs and the legal pages. It's a [Statamic](https://statamic.dev) site with Blade templates and [Flux](https://fluxui.dev) components, so the pages look the same as the app at my.sunnyhome.app (the [`web/`](../web) folder).

## Running it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

Flux Pro needs a license, the same as `web/`. Copy `web/auth.json` here, or run `composer config http-basic.composer.fluxui.dev <username> <license-key>`.

Set `SUNNY_APP_URL` to your local copy of the app (for example `https://sunny.test`), so the Log in and Register buttons go there.

Run the tests with `vendor/bin/pest`.

## Where things live

| What | Where |
| --- | --- |
| Page content | `content/collections/pages/*.md` |
| User guides | `content/collections/docs/*.md`, in the order of `content/trees/collections/docs.yaml` |
| Screenshots in the guides | `public/assets/docs/` |
| Comparison pages | `content/collections/alternatives/*.md` |
| Roadmap items (Now, Next, Later) | `content/collections/roadmap/*.md`, in the order of `content/trees/collections/roadmap.yaml` |
| Fields for each kind of page | `resources/blueprints/collections/` |
| Templates | `resources/views/` (Blade, not Antlers) |
| Hosting costs | `resources/data/cloud-costs.json`, copied from `web/` each month by the Web Sync Costs workflow |
| Monthly sponsor income on /costs | `costs.sponsors_cents` in `config/sunny.php`, updated by hand from [GitHub Sponsors](https://github.com/sponsors/techenby/dashboard) |

Content is flat files in git. Edit it in the control panel at `/cp` on your own machine, or straight in the files, and commit the changes. The production server's files are replaced on every deploy, so changes made in its control panel don't last.

Create a control panel user with `php please make:user`. Users are kept out of git.

## Hosting

Production is a static site. `php please ssg:generate` renders every page into `storage/app/static`, and Laravel Cloud serves that folder as a "Laravel · Static" app (static path `storage/app/static`, build command ending in `php please ssg:generate`). Set `APP_URL` to `https://sunnyhome.app` for the build, because the generated pages use absolute URLs.

After generating, [Pagefind](https://pagefind.app) indexes the guides into `storage/app/static/pagefind` for the docs search. Search only works on generated pages: under `php artisan serve` the search box says so.

A page made in plain Laravel routes isn't crawled by the generator. Add it to `urls` in `config/statamic/ssg.php`, like `/sitemap.xml`.

## Links to the app

Anything that belongs to the app goes to `SUNNY_APP_URL` (my.sunnyhome.app).

In production, Laravel Cloud answers any path without a file with the home page. A script at the top of the home page sends those visitors to the same path, query and fragment in the app, so printed QR labels (`/i/*`), shared recipe links (`/recipes/shared/*`), sign-in links and a household's own pages all land in the right place. Requests other than GET, like an old MCP or API client posting to `/mcp`, can't be redirected by a static site.

When the site runs in PHP (locally, and in the tests), `routes/web.php` and `RedirectMissingPagesToApp` do the same with real redirects.

In a comparison page's moving steps, a link that starts with `/` opens in the app, except links to `/docs`, which stay on the site.

## User guides

The guides are the `docs` collection, at `/docs`. The docs home is the top entry of the collection's tree and every guide sits under it, so the tree's order is the sidebar's order and the "Up next" order. Each top-level guide picks its sidebar group, icon and icon colour on its Sidebar tab. The content is Bard: numbered lists show as steps, and the Callout and Guide cards sets cover the rest.
