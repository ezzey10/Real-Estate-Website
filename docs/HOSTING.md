# Put the site on cPanel

Use a private staging site for now. Listings and chat still use preview data locally. The live version needs permanent storage for those features, email delivery and a finished password reset flow before customers can use it.

## Files

Use PHP 8.1 or newer with PDO MySQL and fileinfo. In cPanel File Manager turn on **Show Hidden Files**. Back up existing files before replacing anything.

The cPanel ZIP already contains both folders. Extract it in an empty staging folder outside the web directory. Move the files into place after checking for existing files.

For a main domain using `public_html`, create a folder called `warri` beside `public_html`. The two folders should look like this.

```text
Home
├── warri/
│   ├── app/
│   ├── config/
│   ├── routes/
│   ├── storage/uploads/
│   └── views/
└── public_html/
    ├── .htaccess
    ├── index.php
    └── assets/
```

Copy the contents of the project's **public** folder into `public_html`. The top-level index.php and .htaccess are only for XAMPP. Leave local sample files, Git history and database exports off the web server.

For a domain that lets you choose the document root, you can keep the project together outside `public_html` and point the domain to `warri/public`.

## Database

Use the cPanel database wizard to create a new database and a user with access to that database. In the private folder edit `config/local.php`. If starting from source, copy `config/local.example.php` to `config/local.php` first. Fill in the full database name and username including the cPanel prefix, host, port and password. Set `'development' => false`.

In phpMyAdmin select the new database. Use **Import** for `database/accounts.sql` first, then `database/market.sql`. Use the files from your laptop. For an existing database, export a backup first. If it still uses the old column names, run only the matching lines in the SQL tab.

```sql
ALTER TABLE users CHANGE demo_user_id user_id VARCHAR(12) NULL;
ALTER TABLE properties CHANGE demo_property_id property_id VARCHAR(12) NULL;
ALTER TABLE listings CHANGE demo_listing_id listing_id VARCHAR(12) NULL;
```

## First administrator

Enable HTTPS. Register your own account on the private site. In phpMyAdmin open the users table, verify your email and find your numeric **id**. In the SQL tab replace 42 below with your number and run it once.

```sql
INSERT INTO user_roles (user_id, role) VALUES (42, 'admin');
```

Sign out and back in. Open `/admin`. Check that `/setup` returns 404, `/about` refreshes and the server can save photos to `warri/storage/uploads`.

## Updates

Keep the private config and uploaded photos when deploying updates. Back up the database first. If the team adds Tailwind classes, rebuild `public/assets/css/app.css` from `resources/css/input.css` on a development laptop before uploading. The live site uses the saved CSS.
