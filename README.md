# Jubba RE

Jubba RE helps people find homes, land and shops in Warri and nearby areas.

## Run the site

1. Install XAMPP with PHP 8.2 or newer.
2. Clone this repository into `htdocs/jubba`. Check that `index.php` is directly inside `jubba`.
3. Start Apache and open [localhost/jubba](http://localhost/jubba/).

You can browse properties and edit public pages without MySQL. Save your changes and refresh the browser.

## Sign in

Start MySQL in XAMPP. If you already have a `warri_local` database, [copy it to jubba_local](docs/XAMPP.md#upgrade-an-existing-database) before continuing.

Open [Setup](http://localhost/jubba/setup) and click **Prepare database**. On a new installation, enter your admin details, choose a separate password for the sample accounts and click **Finish setup**.

[Sign in](http://localhost/jubba/login) with your admin account or use the sample password with one of these emails.

| Email | What you can try |
|---|---|
| `demo1@example.invalid` | Save properties and preview messages |
| `demo7@example.invalid` | Manage listings as an agent |
| `demo8@example.invalid` | Review listings and reports |

Sample edits disappear when you sign out. Accounts you register stay in the database.

## Find your first page

Open the [team guide](docs/TEAM.md) to find your files. For help getting the site running, see the [XAMPP guide](docs/XAMPP.md).
