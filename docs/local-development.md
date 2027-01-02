# Local Development

SunnyHome is a Laravel 13 application built with PHP 8.5, Livewire 4, Flux UI 2,
Tailwind CSS 4, Vite, and Pest 4. The frontend toolchain uses Node.js 22.

## Initial setup

From the repository root, run:

```bash
composer run setup
```

This command installs Composer dependencies, creates `.env` from
`.env.example` when needed, generates the application key, runs migrations,
installs npm dependencies, and builds the frontend assets.

To try the MCP server's OAuth flow locally, generate Passport's encryption
keys once:

```bash
php artisan passport:keys
```

See [MCP Setup](web/mcp.md) for connecting a client.

The example environment uses SQLite, so the default setup does not require a
separate database server. Configure `DB_*` variables if you want to use the
PostgreSQL environment used by the deployed application.

## Optional services

The base application works without third-party API keys. Add these variables
when developing the related kiosk features:

| Variable | Used for |
| --- | --- |
| `MAPBOX_API_KEY` | Address autocomplete in kiosk settings. |
| `OPENWEATHER_API_KEY` | Current weather on the kiosk. |

Mail uses the log driver by default. Team invitations are queued, so run a
queue worker when testing invitation delivery with a real mail provider.

## Run the application

```bash
composer run dev
```

The development script runs the PHP server, queue listener, Pail log viewer,
and Vite together. When using Laravel Herd, the site is also available through
its Herd `.test` domain; Vite and the queue listener are still needed while
developing interactive features.

## Run it with lerd

[lerd](https://lerd.sh) serves the app at `https://sunnyhome.test` on
PostgreSQL, like production, with Mailpit for mail, RustFS for S3 storage, and
a queue worker and the scheduler running in the background.

`.lerd.yaml` is gitignored, so write `web/.lerd.yaml` yourself:

```yaml
domains:
  - sunnyhome
php_version: "8.5"
node_version: "22"
framework: laravel
secured: true
services:
  - mailpit
  - postgres
  - rustfs
workers:
  - queue
  - schedule
worker_options:
  queue:
    timeout: "180"
env_overrides:
  DB_QUEUE_RETRY_AFTER: "190"
  QUEUE_CONNECTION: database
```

The longer queue timeout leaves room for the team export job, which may run
for up to 170 seconds. Then, from `web/`:

```bash
lerd link sunnyhome
lerd setup
```

`lerd setup` installs the dependencies, writes `.env`, runs the migrations and
starts the workers. Run the tests with `lerd test`, and Artisan with
`lerd php artisan`. To keep an existing database, set its name in
`.env.lerd_override` (`lerd env:override DB_DATABASE=<name>`) and run
`lerd env`.

### Conductor workspaces

lerd gives each git worktree of a site a `<branch>.<site>.test` address, but
only for a site linked at the root of its repository. This app is linked from
`web/`, so lerd never sees a worktree's copy of it. `.agents/conductor-setup`
does that work for a Conductor workspace instead. Set these in Conductor's
repository settings:

- **Setup script:** `bash .agents/conductor-setup`
- **Archive script:** `bash .agents/conductor-archive`

The setup script links the workspace's `web/` as its own site, grouped under
the main one at `https://<workspace>.sunnyhome.test`. It copies `auth.json`
from the main checkout, clones `vendor/` and `node_modules/` when the lockfiles
match, and builds the assets.

Every workspace gets a database of its own and never shares the main
checkout's. By default it is a copy of the main database, with the branch's own
migrations run on top. Set `SUNNY_LERD_DB=empty` for an empty database instead,
migrated and seeded with the Strawhat Pirates demo team
(`luffy@strawhat.pirates`, password `password`). When the main checkout has
migrations the branch lacks, the copy is ahead of the code and the script says
so: merge `main` into the branch.

A workspace stores files on the local disk inside its own folder, runs queued
jobs inline, and starts no workers, so it never writes to the main checkout's
bucket or runs a second scheduler. The script writes the site's name and
database to `.context/lerd.env`, and running it again only migrates. A
workspace set up when the script still shared the main database gets its own
copy the next time the script runs.

The archive script unlinks the site and drops the workspace's own database. It
never drops the main checkout's.

### Agents

With lerd, agents should use its MCP tools with `web/` as the path: `test` for
the Pest suite (browser tests included), `exec` for Artisan and Composer, and
`logs`, `request` and `diag` for logs, queries and browser errors. Don't use
lerd's `worktree` tool in this repository, since lerd can't serve worktrees of
an app in a subfolder.

## Quality checks

```bash
composer run test
composer run lint:check
composer run stan
composer run ci:check
```

- `test` clears cached configuration and runs the Pest suite.
- `lint:check` checks Rector and Pint without changing files.
- `stan` runs PHPStan.
- `ci:check` applies the repository's lint fixes and runs the tests, matching
  the continuous-integration workflow.

Use `composer run lint` when you want Rector and Pint to fix the working tree.

Many Livewire page and component tests are colocated beside their Blade and PHP
files under `resources/views`. Conventional feature, unit, and browser tests
live under `tests/`.

## Work on documentation

Developer guides, like this one, are plain Markdown in the repository's root
`docs` folder.

User guides are the `docs` collection of the public website in `site/`, served at
[sunnyhome.app/docs](https://sunnyhome.app/docs). Edit them in that site's
control panel on your own machine and commit the files it writes to
`site/content/collections/docs`. The order of the guides and the sidebar follow
the collection's tree, and screenshots go in `site/public/assets/docs`. See the
[site README](../site/README.md) for running it locally.
