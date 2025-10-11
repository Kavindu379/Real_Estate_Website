# OnlineProperty.lk

A PHP and MySQL property listing site for Sri Lanka. Visitors can browse and search properties; registered users can publish and manage their own listings and save searches. Administrators can manage users, listings and site content.

## Run locally

You need PHP 8 with mysqli and fileinfo enabled, and MySQL or MariaDB. XAMPP includes these.

1. Start MySQL in XAMPP.
2. Import `database.sql` using phpMyAdmin or `mysql -u root < database.sql`. This creates the `real_estate` database. The script is intended for a fresh installation; it does not migrate older databases.
3. Copy `config.local.example.php` to `config.local.php` and set your database credentials. Alternatively, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` as environment variables. Do not commit your local configuration.
4. From this directory, run `php -d upload_max_filesize=5M -d post_max_size=42M -S localhost:8000` and open http://localhost:8000. Alternatively, serve the project through Apache and configure those upload limits in PHP. Make sure PHP can write to `uploads/` and its temporary upload directory.
5. Register an account. To make a trusted account an administrator, run `UPDATE users SET role = 'admin' WHERE email = 'your@email.com';` in the database.

Uploaded images and local configuration are excluded from Git. The initial database contains no listings. Contact and inquiry delivery are not configured; configure a real contact method before making the site public.

For optional fictional property listings, import `sample-data.sql` after `database.sql` (for example, `mysql -u root < sample-data.sql`). The sample images are already included in the repository. These listings do not have owners or contact details. Remove rows with titles beginning `Sample:` when you no longer need them.

## Existing databases

The original repository's schema is incomplete. Back up your database before upgrading. For a database created from the original `database.sql`, use `migration-from-original.sql` once, then update the connection to use the database you migrated. This migration is not for fresh installs or databases already modified with these columns.

If upgrading an existing database from the previous version of this project, back it up and run `migration-listing-improvements.sql` once. If upgrading from the original repository, run `migration-from-original.sql` first, then this migration. Fresh installations using the current `database.sql` do not need either migration.

## Git

Review changes with `git status` and `git diff`, then commit and push them to your repository. Keep production credentials and user uploads out of version control.

## Smoke test

`python tests/smoke.py` exercises registration, login, listings, search and authorization against the server at 127.0.0.1:8085. Use a disposable test database: the test creates two accounts and a saved search. It prints their email addresses for cleanup.

`python tests/listing_photos.py` exercises multiple photo uploads, rental listings, search, editing and photo deletion on the same local server. It also creates a disposable account.
