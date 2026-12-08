# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
=======
# CodeIgniter 4 Application Starter

## Deploying RafOzone on cPanel

This project contains a CodeIgniter 4 application and a set of older PHP pages.
The CodeIgniter site is the main site; the older pages are available under
`/legacy/`.

### Deploying on Vercel

Vercel can run this PHP project using its
[Container Runtime](https://vercel.com/docs/functions/runtimes/container)
(currently in beta). The root `Dockerfile` builds an Apache/PHP image with the
public directory as the document root.

1. Create a remotely accessible MySQL database with your database provider.
   Vercel does not host this MySQL database for the project.
2. Export the existing `rafozone(1)` database from phpMyAdmin, then import that
   SQL backup into the remote database. This preserves its existing accounts,
   bookings, services, menu, and transaction data. Do not use the supplementary
   `database/schema.sql` as a replacement for that backup.
3. Run [`database/schema.sql`](database/schema.sql) against the remote database
   to add the `ci_sessions` table required by Vercel.
4. Import the project into Vercel from its Git repository and select the
   Container framework if Vercel does not detect the `Dockerfile` automatically.
5. Add these environment variables in the Vercel project settings:
   `CI_ENVIRONMENT=production`, `APP_BASE_URL` (your HTTPS domain ending in `/`),
   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, and
   `SESSION_DRIVER=database`.
   Do not commit database credentials or a production `.env` file.
6. To grant admin access to a registered account, set that account's `users.role` to
   `admin` in the database.

The CodeIgniter app and legacy PHP pages use the same `DB_*` connection
variables. CodeIgniter sessions are stored in the `ci_sessions` database table;
temporary cache and log files use `/tmp` and are not persistent between
container instances. Vercel's Container Runtime is beta, so verify your
database provider's network and SSL requirements before using it in production.

### Prepare the hosting account

1. Use a cPanel account with PHP 8.2 or newer and the `intl`, `mbstring`, and
   `mysqli` extensions enabled.
2. Upload the complete project so that `app`, `vendor`, `writable`, `includes`,
   and `public` are siblings. Set the domain's document root to this project's
   `public` directory. Do not put the project root in the public web directory.
3. Create a MySQL database and user in cPanel, grant the user access to the
   database, and import the database backup through phpMyAdmin.
4. Edit `.env` on the server:
   - Set `CI_ENVIRONMENT = production`.
   - Set `app.baseURL` to the HTTPS domain, including the final `/`.
   - Set the `database.default.*` values to the cPanel database name, user,
     password, host, and port.
5. Configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` for
   the legacy pages in the hosting environment, or update the local fallback
   values in `includes/db.php`. The legacy pages expect `rooms` and `bookings`
   tables; the CodeIgniter app uses its own tables. Export and import the
   existing database to preserve its structure and data.
6. Ensure `writable` and its subdirectories are writable by PHP (use the
   hosting provider's recommended permission, commonly `755` or `775`).
7. Enable the domain's SSL certificate, then test the main site at `/` and the
   legacy pages at `/legacy/`.

The legacy login link redirects to the CodeIgniter login page. Keep `.env`,
`app`, `vendor`, `includes`, and `writable` outside the document root.

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
