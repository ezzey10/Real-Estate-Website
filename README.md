# Jubba RE

## Open the site

Use XAMPP with PHP 8.2 or newer for a new installation.

**Team members** should clone the [shared project](https://github.com/ezzey10/Real-Estate-Website) into `htdocs/warri` with their Git app. If you have a ZIP for testing, extract it into `htdocs` and keep the hidden `.htaccess` file. Check that you have one `warri` folder, with `index.php` immediately inside it.

Start Apache and open [localhost/warri](http://localhost/warri/).

On Windows, check that `C:\xampp\htdocs\warri\index.php` exists. If the address opens another project, check the Apache port in the XAMPP Control Panel. The [setup page](http://localhost/warri/setup) shows the PHP version used by the browser.

**Toritse** can open [About](http://localhost/warri/about) and edit [about.php](views/pages/about.php). **Esther** can open [Contact](http://localhost/warri/contact) and edit [contact.php](views/pages/contact.php). Save and refresh. The header and footer appear automatically. Public pages work without MySQL.

Edit the copy inside `htdocs`. When adding a link, write `<a href="properties">Browse homes</a>`. The shared layout supplies the folder name.

## Find your first page

| Person | Address | First file |
|---|---|---|
| Ghost | /properties | [Search results](views/pages/properties/index.php) |
| Propeller | /admin/listings | [Review queue](views/pages/admin/listings.php) |
| Toritse | /about | [About](views/pages/about.php) |
| Esther | /contact | [Contact](views/pages/contact.php) |
| Ezzey | /messages | [Chat routes](routes/chat.php) |

See [team assignments](docs/TEAM.md) for responsibilities, [design guide](docs/DESIGN.md) for colours and [shared controls](views/components/README.md) for examples.

## Set up accounts

Start MySQL in XAMPP and open [localhost/warri/setup](http://localhost/warri/setup). Choose **Prepare database**. On a new laptop, enter the first admin details and a separate password for the fictional accounts. Choose **Finish setup**.

Already have a database? [Back it up first](docs/XAMPP.md#upgrade-an-existing-database). Setup updates the old column names and keeps your passwords.

## Choose a sample account

Use the normal login form with the sample password from setup. Sign out between accounts.

| Email | Where to look |
|---|---|
| demo1@example.invalid | Saved properties and two conversations |
| demo2@example.invalid | Empty saved page and unconfirmed phone |
| demo4@example.invalid | Draft while waiting for agent approval |
| demo7@example.invalid | Published, pending and expired listings |
| demo8@example.invalid | Admin reviews, reported conversation and property complaint |

[All ten profiles and their linked records](docs/JSON-GUIDE.md)

## Preview password recovery

Open [Sign in](http://localhost/warri/login) and choose **Forgot password?**. Enter a sample email, open the link in the same browser and try a sample password twice. The link expires after 15 minutes or one successful use. The preview sends no email and changes no account passwords.

## What gets saved

New registrations, their account details and profile photos use the local database and private uploads. Public signup creates a seeker. To add an admin, sign in as an admin and open Create admin. Access to a reported conversation is recorded locally.

Sample listing changes, saves, drafts, message previews, review decisions and sample profile changes last for the current PHP session. Reset demo in My account or sign out to discard them. Recently viewed homes and the theme stay in this browser. Sample availability uses 15 December 2026 to keep examples stable.

Sample properties use real Nigerian photographs from Unsplash. The photos load online and illustrate fictional offers. See [photo credits](docs/TEAM.md#sample-photos). Live messages, contact email, real verification, payment handling and production listing storage are still team work.

## Edit a page

Save a PHP file and refresh. Tailwind Play CDN picks up new classes while you are online. The starting stylesheet and Lucide icons are stored in the project.

## More help

See [XAMPP folders and common problems](docs/XAMPP.md) or [cPanel instructions](docs/HOSTING.md).
