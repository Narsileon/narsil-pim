# Setup

Install `narsil/pim` and register `Narsil\Pim\ServiceProvider::class` in the host application's `Narsil::plugins()` list. PIM requires only `narsil/base`. CMS is optional; both PIM inputs become available in CMS when both plugins are enabled.

Run migrations and synchronize permissions from the host application.

```sh
ddev artisan migrate
ddev artisan narsil:sync-permissions
```

The local workspace links `../narsil-pim` through Composer and mounts it into DDEV at `/var/www/narsil-pim`. The production Composer manifest points to the Git repository. PIM uses base's assets; scan installed Narsil package views in the host’s Tailwind sources.

The Home menu opens the PIM dashboard at `/narsil/pim`. The sidebar keeps PIM selected across its dashboard, collections, and structure editors. Tables define the collection menu entries. Structure routes use distinct `tables`, `attribute_groups`, and `attributes` resource names and permission prefixes.

Run Laravel's scheduler every minute to process scheduled publications and expiration. PIM registers `pim:publish-entities` with overlap protection.

All migrations use `2027_01_01`. Time prefixes preserve package dependencies: `00` for base, `01` for CMS, `02` for CMS Form, and `03` for PIM. PIM increments its migration suffixes from `030101` through `030601`. Existing installations must rename their migration-ledger entries when adopting the renamed files; the local workspace ledger has been reconciled.
