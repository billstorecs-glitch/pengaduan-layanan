# Laravel Railway Docker Design

## Intent

Provide a reproducible Railway Docker deployment for this Laravel app and
install the PHP extensions required by PhpSpreadsheet, including `gd` and `zip`.

## Goals and constraints

- Use PHP 8.3, matching `composer.json`.
- Build frontend assets with Node.js and Vite, and install production Composer
  dependencies in the image.
- Serve Laravel from the `public` document root, enable Apache rewrite support,
  and bind to Railway's runtime `PORT`.
- Install the PHP modules required by Laravel and PhpSpreadsheet, including
  `pdo_mysql`, `gd`, `zip`, `mbstring`, and XML support.
- Keep secrets out of the image and Docker build context.
- Synchronize `composer.lock` with the remote manifest's `ext-gd` requirement
  without upgrading package versions.

## Non-goals

- Do not run database migrations during image build or startup.
- Do not configure a queue worker, scheduler, external database, or persistent
  user-upload storage in this web container.
- Do not change application login/session behavior.

## Approaches

- **Apache + PHP image (selected):** A PHP 8.3 Apache runtime with rewrite
  enabled, a Node build stage for Vite, and Composer production dependencies.
  This keeps Railway deployment to one web container and uses Apache's direct
  PHP integration.
- **Nginx + PHP-FPM:** Separates web server and PHP runtime, but requires
  additional server configuration and process management for this app.

The Apache approach was selected for the smaller operational footprint.

## Implementation scope

- Add a root `Dockerfile` with multi-stage frontend build, PHP extensions,
  Composer dependencies, Laravel public document root, and Railway port binding.
- Add `.dockerignore` to exclude local dependencies, build output, and secrets
  from the Docker context.
- Update only the Composer lock metadata needed to match the already-selected
  root manifest; do not resolve newer package versions.

## Remaining implementation decisions

- Ensure the Apache startup command honors the Railway-provided port.
- Make Laravel cache/storage directories writable at runtime.

## Validation notes

- Composer manifest validation and a production dependency install dry run
  passed; no package versions changed.
- Vite production build passed.
- Docker image build could not be run because Docker CLI is unavailable in this
  workspace.
- Composer initially blocked lock metadata refresh due security advisories
  affecting existing locked dependencies. The lock metadata was refreshed with
  Composer's one-command `--no-security-blocking` option; no project-level audit
  setting was changed. The advisories remain and package upgrades should be
  handled separately.
