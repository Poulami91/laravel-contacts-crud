# Laravel Contacts CRUD

A simple Laravel CRUD application for managing contacts with bulk XML import functionality.

## Features

- Create, Read, Update, Delete contacts
- Bulk import contacts from XML files
- Validations and file type checking

## Usage

1. Clone the repo
2. Run `composer install`
3. Setup `.env` file and DB
4. Run migrations: `php artisan migrate`
5. Serve: `php artisan serve`

## Sample XML Format

```xml
<contacts>
    <contact>
        <name>John Doe</name>
        <email>john@example.com</email>
        <phone>1234567890</phone>
    </contact>
</contacts>

License
MIT