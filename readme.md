# FHQ Web Admin

Web admin application for managing the FHQ An-Nashr Islamic education institution: students (santri), teachers (pengajar), study groups (halaqoh), semesters, attendance, finance, new student registration, and report cards (rapor).

## Tech Stack

- Laravel 8
- MySQL
- Blade templates with Materialize CSS, Vue 2 and jQuery
- Laravel Mix (Webpack)

## Requirements

- PHP 7.3 or newer
- Composer
- MySQL
- Node.js and npm (to compile assets)

## Local Setup

1. Install dependencies:

   ```bash
   composer install
   npm install
   ```

2. Create the environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Edit `.env`. Set the database credentials (`DB_*`), and put quotes around any value that contains spaces, such as `APP_NAME="Sistem FHQ"`.

4. Create the tables and default data:

   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan db:seed --class=TransactionKategoriSeeder
   ```

   The seeders do not create a user account.

5. Prepare storage:

   ```bash
   php artisan storage:link
   mkdir -p storage/export
   ```

   `storage:link` makes uploaded files publicly accessible. `storage/export` is where report cards are generated.

6. Compile assets and start the server:

   ```bash
   npm run dev
   php artisan serve
   ```

## Configuration

| Variable                 | Purpose                                                        |
|--------------------------|----------------------------------------------------------------|
| `APP_NAME`               | `HCQ` or `HPQ` selects that institution's report card template. Any other value uses the FHQ template |
| `AVAILABLE_DAYS`         | Comma-separated days on which halaqoh can be scheduled         |
| `TAKHOSSUS_IDS`          | Program IDs graded with the Takhassus report card layout       |
| `DEFAULT_RESET_PASSWORD` | Password assigned when a user's password is reset              |

## Tests

```bash
vendor/bin/phpunit
```

Tests run on an in-memory SQLite database, as set in `phpunit.xml`.

## Deployment

1. Upload the code to the server.
2. Install dependencies. This is required whenever `composer.lock` changes:

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. Create `.env` with production values, including `APP_ENV=production` and `APP_DEBUG=false`.
4. Back up the database, then run:

   ```bash
   php artisan migrate --force
   php artisan config:clear
   php artisan view:clear
   mkdir -p storage/export
   ```

5. Create the storage link (once):

   ```bash
   php artisan storage:link
   ```

### Creating the storage link without terminal access

If your hosting provider doesn't give you a terminal, create the link with the **Cron Jobs** tool in the hosting control panel.

1. Find the full path of the project folder in the hosting file manager, for example `/home/username/public_html/project_folder`.
2. Check that `public/storage` does not exist yet. If it is a regular folder, back up its contents and remove it first.
3. Add a new cron job with the command below, replacing `/project_folder` with the full path:

   ```bash
   ln -s /project_folder/storage/app/public /project_folder/public/storage
   ```

4. Set it to run every minute (`* * * * *`).
5. Wait a minute or two, then check in the file manager that `public/storage` has appeared.
6. **Delete the cron job.** The link only needs to be created once.
