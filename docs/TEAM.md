# Open your own page first

Start with the [setup instructions and first page links](../README.md). Find your files in the [page list](#page-list). Ghost can use `demo7@example.invalid` for the agent dashboard, Propeller can use `demo8@example.invalid` for reviews and Ezzey can use `demo1@example.invalid` for messages. Use the sample password you chose during setup.

## Start your branch

In your Git app, start on `main`, pull the latest changes and create a branch for your task. Toritse could use `toritse/about`. Work in the folder that XAMPP opens.

Save your changes, refresh the page and check the files listed in your Git app. Select only the files for your task. Commit with a short description, then publish your branch. On GitHub open a pull request into `main`. Include the page address, what you tested and anything that still needs connecting. Send the link to your reviewer.

If you prefer the terminal, here is the same example for Toritse.

```sh
git switch main
git pull --ff-only
git switch -c toritse/about
# Edit views/pages/about.php and check the page before continuing.
git status
git add views/pages/about.php
git commit -m "Add the About page"
git push -u origin HEAD
```

## Toritse

Keep your page inside the existing section. Write About, FAQ and How it works in `views/pages/about.php`, `faq.php` and `how-it-works.php`. The header, theme and footer load automatically. Ghost reviews your pages. Give him the page address and a phone screenshot.

## Esther

You own `views/pages/contact.php`, `safety.php`, `privacy.php` and `terms.php`. Keep the names `name`, `email` and `message` on the contact form and leave the hidden form token in place. Propeller owns [form delivery](../routes/contact.php) and reviews your work. Leave legal wording for the client to supply.

## Ghost

Start with [properties.php](../routes/properties.php), [Listing.php](../app/Listing.php) and [the search form](../views/components/search.php). The homepage, filters, cards, property details, saved homes, agents and advertiser dashboard have examples. In Effurun the same flat has two offers. At ₦825,000 only L101 should remain. At ₦900,000 both should appear.

Complete property entry, 3–15 photo uploads, fee rules, draft submission, renewal and closing listings. Connect your pages to the database tables in [market.sql](../database/market.sql). The sample JSON is read only. Keep listing ID, advertiser ID and property ID separate. Propeller uses the [same listing preview](../views/components/listing-preview.php).

## Propeller

Start with [admin.php](../routes/admin.php) and the files in [admin](../views/pages/admin). Use L104 for a pending listing and V2 for an agent application. The review buttons change the local preview until sign-out or Reset demo. Build the full approval process, private evidence, company posts, user management, alerts, support form delivery, reporting and statistics. Reviewers open a reported chat through its assigned case. The sample R1 has C2. R2 is a property report and cannot open C1.

## Ezzey

Own the shared code, account checks, password recovery and real chat. Replace the session preview in [chat.php](../routes/chat.php) with stored conversations. Keep one thread per seeker and offer. Add blocking, reporting and unread counts. Connect message alerts with Propeller.

## When a shared piece needs work

See [examples you can copy](../views/components/README.md). The contact page shows fields and errors, the account page shows initials, photo removal and a success message. Look at [saved homes](../views/pages/saved.php) for an empty state. Use `<?= icon('heart') ?>` for an included Lucide icon. Available names are in [lucide.svg](../public/assets/lucide.svg).

Make page-specific changes in your own files. Ask Ezzey to fix shared navigation or layout issues once. When your part is ready, send the branch name, page link and anything that still needs connecting.

## Page list

Add each address to `http://localhost/warri`. For example, `/about` opens [About](http://localhost/warri/about). Each file opens the page body. Ezzey handles the shared layout, navigation, footer and [error page](../views/pages/error.php). For an address with `{id}`, use a real ID such as `/admin/listings/L104`. For `{slug}`, open a listing or agent from the site and use its address.

| Owner | Browser address | Page file |
|---|---|---|
| Toritse | /about · /faq · /how-it-works | [about.php](../views/pages/about.php) · [faq.php](../views/pages/faq.php) · [how-it-works.php](../views/pages/how-it-works.php) |
| Esther | /contact · /safety | [contact.php](../views/pages/contact.php) · [safety.php](../views/pages/safety.php) |
| Esther | /privacy · /terms | [privacy.php](../views/pages/privacy.php) · [terms.php](../views/pages/terms.php) |
| Ghost | / · /properties · /properties/{slug} | [home.php](../views/pages/home.php) · [properties/index.php](../views/pages/properties/index.php) · [properties/show.php](../views/pages/properties/show.php) |
| Ghost | /agents · /agents/{slug} · /saved | [agents/index.php](../views/pages/agents/index.php) · [agents/show.php](../views/pages/agents/show.php) · [saved.php](../views/pages/saved.php) |
| Ghost | /dashboard/listings · /dashboard/listings/new | [listings/index.php](../views/pages/listings/index.php) · [listings/new.php](../views/pages/listings/new.php) |
| Ghost | /dashboard/listings/{id}/edit · /dashboard/listings/{id}/preview | [listings/edit.php](../views/pages/listings/edit.php) · [listings/preview.php](../views/pages/listings/preview.php) |
| Propeller | /account/verification · /notifications | [account/verification.php](../views/pages/account/verification.php) · [notifications.php](../views/pages/notifications.php) |
| Propeller | /admin · /admin/users · /admin/verifications | [admin/index.php](../views/pages/admin/index.php) · [admin/users.php](../views/pages/admin/users.php) · [admin/verifications.php](../views/pages/admin/verifications.php) |
| Propeller | /admin/listings · /admin/listings/{id} | [admin/listings.php](../views/pages/admin/listings.php) · [admin/review.php](../views/pages/admin/review.php) |
| Propeller | /admin/company/new · /admin/reports · /admin/reports/{id} | [admin/company-new.php](../views/pages/admin/company-new.php) · [admin/reports.php](../views/pages/admin/reports.php) · [admin/report.php](../views/pages/admin/report.php) |
| Propeller | /admin/locations · /admin/analytics · /admin/activity | [admin/locations.php](../views/pages/admin/locations.php) · [admin/analytics.php](../views/pages/admin/analytics.php) · [admin/activity.php](../views/pages/admin/activity.php) |
| Ezzey | /register · /login · /forgot-password · /reset-password | [auth/register.php](../views/pages/auth/register.php) · [auth/login.php](../views/pages/auth/login.php) · [auth/forgot.php](../views/pages/auth/forgot.php) · [auth/reset.php](../views/pages/auth/reset.php) |
| Ezzey | /account · /dashboard · /admin/users/new | [account/index.php](../views/pages/account/index.php) · [dashboard.php](../views/pages/dashboard.php) · [admin/create-admin.php](../views/pages/admin/create-admin.php) |
| Ezzey | /messages · /messages/{id} | [chat/index.php](../views/pages/chat/index.php) · [chat/thread.php](../views/pages/chat/thread.php) |
| Ezzey | /signed-out | [auth/signed-out.php](../views/pages/auth/signed-out.php) |
| Ezzey | /setup | [setup.php](../views/pages/setup.php) |

Ghost and Propeller can compare `/dashboard/listings/L104/preview` as U7 with `/admin/listings/L104` as U8. Both use the same preview. Keep the review controls on the admin page.

For chat, pass the offer ID to `/messages/new/{listing}`. L101 goes to U7 and L102 goes to U5 even though both advertise P31. Ezzey handles the conversation and Propeller handles the notification. See the [sample data guide](JSON-GUIDE.md).

## Sample photos

Use real Nigerian photos for new examples. Keep sample photos labelled. For a live offer use photos of that exact property. The Effurun listings share one apartment image because both refer to P31.

These photos load from Unsplash. The original locations are [Lagos for the homepage](https://unsplash.com/photos/a-yellow-and-white-building-with-two-balconies-7W6O8y7U30s), [Abuja for flats](https://unsplash.com/photos/a-tall-building-with-multiple-balconies-and-balconies-on-top-of-it-DCvE9l_OowY), [Abuja for land](https://unsplash.com/photos/a-field-with-trees-and-buildings-in-the-background-Pfd5-2eKE3Q), [Abuja for the shop](https://unsplash.com/photos/man-in-blue-shirt-standing-in-a-small-shop-iLv6fkrr6Jk) and [Abeokuta for houses](https://unsplash.com/photos/a-house-with-a-fence-around-it-CPn_MXEDjUM).
