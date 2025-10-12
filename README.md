# OnlineProperty.lk

**A real estate listing website for discovering and sharing properties in Sri Lanka.**

OnlineProperty.lk is a PHP and MySQL project where visitors can explore properties for sale or rent, registered users can manage their own listings, and administrators can manage the platform's content and users.

## Features

- Browse houses, apartments, land, and commercial properties.
- Search by location, property type, sale or rent, price, and minimum bedrooms.
- Create an account and save searches for later.
- Add and edit listings with an address, city, district, features, and up to eight photos.
- Show rental prices per month and display multiple photos in a property gallery.
- Manage users, properties, and site content through administrator pages.
- Use optional sample listings to explore the site without creating real property data.

**Current limitation:** Seller inquiries and email delivery are not implemented. Sample listings are fictional and have no seller contact details.

## Technology

| Layer | Technology |
| --- | --- |
| Front end | HTML, CSS, JavaScript |
| Server | PHP 8 with mysqli and fileinfo |
| Database | MySQL or MariaDB |
| Local environment | XAMPP, or another PHP and MySQL installation |

## Getting started

### 1. Get the project

```sh
git clone https://github.com/Kavindu379/Real_Estate_Website.git
cd Real_Estate_Website
```

### 2. Create the database

Start MySQL or MariaDB. Import [database.sql](database.sql) using phpMyAdmin's **Import** tab, or from a command prompt:

```sh
mysql -u root -p < database.sql
```

The script creates a database named `real_estate` and its tables. If your local root account has no password, omit `-p`. For an existing database, follow the upgrade instructions below instead of relying on this script to migrate it.

### 3. Configure the connection

Copy [config.local.example.php](config.local.example.php) to `config.local.php` and set your local database host, name, user, and password. The local configuration file is ignored by Git; do not commit credentials.

Alternatively, configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` as environment variables. PHP needs write access to the `uploads/` directory and its temporary upload directory.

### 4. Start the website

From the project directory, run:

```sh
php -d upload_max_filesize=5M -d post_max_size=42M -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000). You can also use Apache through XAMPP; configure PHP's upload limits there if you do. Each photo must be a JPG or PNG no larger than 5 MB.

### 5. Add sample properties (optional)

Import [sample-data.sql](sample-data.sql) through phpMyAdmin or run:

```sh
mysql -u root -p < sample-data.sql
```

The six example properties are marked `Sample:`. Their images are included in the repository. To remove the examples later, delete the corresponding rows from the `properties` table.

## Accounts and roles

Register through the website to create a regular user account. Users can create and manage their own properties and saved searches. There is no default administrator account.

To grant administrator access to a trusted registered account, run the following in your database, replacing the example email:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
```

Sign out and back in after changing a role so the session receives the updated permissions.

## Upgrading an existing database

**Back up your database before applying migrations.** Each migration is intended to run once and should not be run on a fresh database created from the current `database.sql`.

- From the original repository schema: run [migration-from-original.sql](migration-from-original.sql), followed by [migration-listing-improvements.sql](migration-listing-improvements.sql).
- From the previous version of this project, before multiple photos and sale/rent fields: run [migration-listing-improvements.sql](migration-listing-improvements.sql).

Select the database you want to upgrade in phpMyAdmin before importing either migration. If you use a database name other than `real_estate`, configure it in `config.local.php`.

## Project structure

```text
├── backend/                    # Authentication, listings, search, and content handlers
├── images/                     # Site images and placeholder
├── uploads/                    # Property images
├── tests/                      # Local smoke tests
├── database.sql                # Fresh database schema
├── sample-data.sql             # Optional fictional listings
├── migration-*.sql             # Database upgrade scripts
├── index.php                   # Homepage
├── listings.php                # Property listings
├── property_details.php        # Listing details and photo gallery
├── search.php                  # Search and filters
└── style.css                   # Site styles
```

New user-uploaded images and local configuration are ignored by Git; the repository also contains existing sample images.

## Testing

The smoke tests expect a running site at `http://127.0.0.1:8085`, Python 3, and a **disposable test database**. They create test accounts and print their email addresses for cleanup.

```sh
python tests/smoke.py
python tests/listing_photos.py
```

The tests cover registration, login, property creation, search, ownership checks, request protection, photo uploads, editing, and photo deletion. They are a starting point rather than a full security or production-readiness audit.
