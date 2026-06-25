# LaraAi Laravel 12 Script

Laravel 12 application built with custom stubs, a pure repository pattern, DTOs, interfaces, model relationships, and admin/frontend structure.

## Developer And Maintainer

Developed and maintained by **Musharafullah**.

- Portfolio: [https://musharafullah.com/](https://musharafullah.com/)
- GitHub: [https://github.com/Musharafullah](https://github.com/Musharafullah)

## Architecture

- Laravel 12
- Repository pattern with interface bindings
- DTO-based request data transfer
- Custom Artisan stub command for model/controller/request/repository/interface/event generation
- Eloquent model relationships for users, roles, permissions, posts, categories, files, metadata, and schema markup
- Multi-language resources and admin panel layouts

## First Clone Setup

Requirements:

- PHP 8.2+
- Composer
- Node.js and npm
- MySQL or MariaDB

Run these steps after cloning:

```bash
composer install
cp .env.example .env
```

Create a database, then update these values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laraai
DB_USERNAME=root
DB_PASSWORD=
```

Then run the setup script:

```bash
composer run setup
php artisan serve
```

The setup script generates the app key, runs migrations and seeders, creates the storage link, installs npm dependencies, and builds frontend assets.

Open the app:

```text
http://127.0.0.1:8000
```

Default seeded accounts:

```text
Admin: admin@gmail.com / admin123
User:  user@gmail.com / test123
```

For active development, use the combined dev command:

```bash
composer run dev
```

## Custom Generator

Use the custom command to generate a repository-pattern module:

```bash
php artisan class ModelName --directory=auth.pages.model-names --route=model-names
```

The command creates the model, migration, controller, request, DTO, interface, repository, event, and repository provider binding.
