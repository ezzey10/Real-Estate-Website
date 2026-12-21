# Open the project in XAMPP

Copy the project into the folder for your laptop. Rename the folder to `jubba` if GitHub added a suffix such as `-main`. You should see `index.php`, `.htaccess` and `public` directly inside `jubba`.

| Laptop | Project folder |
|---|---|
| Windows | `C:\xampp\htdocs\jubba` |
| Linux | `/opt/lampp/htdocs/jubba` |
| macOS | `/Applications/XAMPP/xamppfiles/htdocs/jubba` |

Start Apache. Open [About](http://localhost/jubba/about). If Apache runs on port 8080, use [localhost:8080/jubba/about](http://localhost:8080/jubba/about).

For Git work, clone the repository into this folder with your Git app. A downloaded ZIP works for previews. Edit one copy so your browser and editor use the same files.

## Run from any folder with PHP

If you already have PHP installed, open a terminal in the project folder and run `php -S localhost:8000 -t public router.php`. Open [localhost:8000](http://localhost:8000/) or [Setup](http://localhost:8000/setup). Start MySQL for accounts. Apache can stay off.

## Upgrade an existing database

Start MySQL and open [phpMyAdmin](http://localhost/phpmyadmin/). Select your existing database and use **Export** to save a SQL backup outside htdocs.

If you used `warri_local` before, select it and open **Operations**. Under **Copy database to**, enter `jubba_local`, choose **Structure and data**, enable **CREATE DATABASE before copying** and click **Go**. If `jubba_local` already exists, check its contents before copying anything. Keep the original database until you have checked your accounts.

If you have a private `config/local.php`, set its database name to `jubba_local`. Keep your existing `storage/uploads` folder when moving the project.

Open [Setup](http://localhost/jubba/setup) and choose **Prepare database**. Existing accounts keep their passwords. Setup renames the columns below if it finds the old names.

| Table | Previous column | New column |
|---|---|---|
| users | demo_user_id | user_id |
| properties | demo_property_id | property_id |
| listings | demo_listing_id | listing_id |

The numeric primary key is still `users.id`. The separate `users.user_id` stores a sample code like U7. Real accounts leave it empty. Roles still refer to the numeric ID.

## If something goes wrong

If you see an old version warning after replacing the folder, restart Apache. Open [Setup](http://localhost/jubba/setup) to see the PHP version Apache uses. This copy allows PHP 7.2 for local testing only. Keep it offline from public traffic and use test accounts.

- **Unexpected equals sign on line 24.** Check that you extracted the updated folder and restarted Apache. The new version shows the PHP version at [Setup](http://localhost/jubba/setup). For an older Windows installation, keep a backup of your existing projects and databases before changing XAMPP. Use PHP 8.2 or newer for a fresh setup.

- **About gives a 404.** Check the folder name and hidden `.htaccess`. XAMPP needs Apache rewriting and permission to use that file. If Apache displays a folder listing or lets you read `/jubba/storage/data/users.json`, stop using the copy until the file is working.
- **Setup cannot connect.** Wait for MySQL to finish starting. For a custom login, copy [local.example.php](../config/local.example.php) to `config/local.php` and edit that copy.
- **Photos fail to save.** Create `storage/uploads` and give the Apache user write access to that folder only.
