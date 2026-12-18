# Warri Homes

Use this folder for every team assignment. The listings and people are fictional.

## Get your working copy

Clone the shared repository when you have its address. If you received the Git bundle, open a terminal in its folder and run `git clone warri-handoff-v1.bundle warri`. Open the new `warri` folder. The ZIP works for a preview, but leaves out Git history.

## Open it in XAMPP

Use PHP 8.1 or newer. Follow the [Kali Linux setup](docs/XAMPP.md) or [Windows setup](docs/WINDOWS.md). Apache serves the `public` folder at `http://warri.test`. Open `/about` to see the shared header and footer.

For sign-in, start MySQL and run the database command in your setup guide once. It creates `warri_local`, asks for your local administrator details and lets you choose a separate password for all ten sample accounts. Passwords are visible while you type in the terminal.

## Find your first page

| Person | Address | First file |
|---|---|---|
| Ghost | /properties | [Search results](views/pages/properties/index.php) |
| Propeller | /admin/listings | [Review queue](views/pages/admin/listings.php) |
| Toritse | /about | [About](views/pages/about.php) |
| Esther | /contact | [Contact](views/pages/contact.php) |
| Ezzey | /messages | [Chat routes](routes/chat.php) |

See [team assignments](docs/TEAM.md) for responsibilities and [shared controls](views/components/README.md) for examples.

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

Open `http://warri.test/login` and choose **Forgot password?**. Enter a sample email, open the link in the same browser and try a sample password twice. The link expires after 15 minutes or one successful use. The preview sends no email and changes no account passwords.

## What gets saved

New registrations, their account details and profile photos use the local database and private uploads. Public signup creates a seeker. To add an admin, sign in as an admin and open Create admin. Access to a reported conversation is recorded locally.

Sample listing changes, saves, drafts, message previews, review decisions and sample profile changes last for the current PHP session. Reset demo in My account or sign out to discard them. Recently viewed homes and the theme stay in this browser. Sample availability uses 15 December 2026 to keep examples stable.

Sample properties use real Nigerian photographs from Unsplash. The photos load online and illustrate fictional offers. See [photo credits](docs/TEAM.md#sample-photos). Live messages, contact email, real verification, payment handling and production listing storage are still team work.

## Edit a page

Save a PHP file and refresh. Tailwind Play CDN picks up new classes while you are online. The starting stylesheet and Lucide icons are stored in the project.

Before deployment, build the final CSS from resources/css/input.css, replace preview data with real records, remove demo accounts and use a private database login.
