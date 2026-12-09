# SunnyHome

**PHP:** 8.4
**Laravel:** 13
**Node:** 22
**Asset Compiler:** Vite
**Database:** Postgres 18
**Frontend:** [Livewire v4](https://livewire.laravel.com/docs/quickstart)
**Testing:** [Pest v4](https://pestphp.com/docs/installation)
**Hosting:** Cloud
**Monitoring:** Nightwatch

**Notable Composer Packages:**
- [bentonow/bento-laravel-sdk](https://github.com/bentonow/bento-laravel-sdk)
- [dedoc/scramble](https://scramble.dedoc.co/)
- [driftingly/rector-laravel](https://github.com/driftingly/rector-laravel)
- [laravel/boost](https://github.com/laravel/boost)
- [laravel/chisel](https://github.com/laravel/chisel)
- [laravel/fortify](https://github.com/laravel/fortify)
- [laravel/head](https://github.com/laravel/head)
- [laravel/mcp](https://github.com/laravel/mcp)
- [laravel/pao](https://github.com/laravel/pao)
- [laravel/passport](https://github.com/laravel/passport)
- [laravel/pennant](https://github.com/laravel/pennant)
- [livewire/flux-pro](https://fluxui.dev/)
- [nunomaduro/essentials](https://github.com/nunomaduro/essentials)
- [petebishwhip/laradocs](https://github.com/PeteBishwhip/laradocs)
- [sabre/vobject](https://github.com/sabre-io/vobject)
- [saloonphp/saloon](https://docs.saloon.dev/)

**Notable NPM Packages:**
- [@laravel/passkeys](https://www.npmjs.com/package/@laravel/passkeys)
- [playwright](https://github.com/microsoft/playwright)
- [tailwindcss](https://tailwindcss.com/)
- [tailwindcss/typography](https://github.com/tailwindlabs/tailwindcss-typography)

## Documentation

SunnyHome's user guides live in [`docs/`](docs/index.md) and are served by
Laradocs at `/docs`. Developer guides live at the root of the repository in
[`../docs`](../docs/README.md).

- [User Guides](docs/users/_index.md)
- [Developer Guides](../docs/README.md)

## Helpful Commands

- `composer run setup`
    Sets up the repo for development by installing PHP dependencies, creating the `.env` file if missing, generating the app key, running database migrations, and installing and building the frontend assets with npm.

- `composer run dev`
    Runs multiple development tasks in parallel using `npx concurrently`, including serving the site, running the queues, running `pail`, and compiling frontend assets.

- `composer run lint`
    Runs Rector and Pint to standardize the codebase.

- `composer run lint:check`
    Runs Rector and Pint in check-only mode, without applying fixes.

- `composer run ci:check`
    Runs all the commands that GitHub Actions will run, including Rector, Pint, PHPStan, and the test suite.

- `composer run stan`
    Runs PHPStan to check the codebase for type safety.

- `composer run test`
    Runs the test suite.

## ERD

The database diagrams for the web app and the phone app live in
[docs/database.md](../docs/database.md).
