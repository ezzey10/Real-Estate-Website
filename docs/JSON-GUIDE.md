# Using the sample people and properties

[Back to the team guide](TEAM.md) · [Open the data folder](../storage/data)

All names, prices and records are fictional. Start with **Ese (U1)** on the saved page, **Kevwe (U7)** on the agent page and **Dafe (U8)** in admin. The JSON files are in storage/data. Sign in with a sample account after local setup.

## Which account should I use?

Use the normal sign-in form with the sample email and the local password created during setup. For example, Kevwe uses `demo7@example.invalid`. Sign out to change accounts. Register with full name, email, phone and password. A new registration starts as a seeker. Complete the profile afterwards. Upload, change or remove a profile photo under My account. Initials appear when the picture is missing. The labels in [demo.json](../storage/data/demo.json) correspond to [users.json](../storage/data/users.json). A visitor has no user ID. Use the same ID on every page. Never use the person’s position in the file as their ID.

| Who | What to show |
|---|---|
| Visitor | Can browse. Save and Message lead to sign-in. |
| U1 · Ese | Verified seeker. Two saved offers, two chats, one unread reply. Prefers two-bedroom flats around Effurun up to ₦900,000 a year. |
| U2 · Tega | New seeker. Show empty saved homes and a phone verification reminder before messaging. |
| U3 · Boma | Approved owner. Show land for sale, a bungalow needing a new photo and a sold house. |
| U4 · Okiemute | Agent application pending. Show draft L105. Allow editing and explain why submission must wait. |
| U5 · Amaka | Both agent and owner. Show L102 as an agent and L108 as an owner in the same dashboard. |
| U6 · Oghene | Suspended. Hide the profile and listing L110 even though the earlier check passed. |
| U7 · Kevwe | Approved agent. Show one live flat, one pending flat and one expired flat on the private dashboard. Only the live flat appears publicly. |
| U8 · Dafe | Local example reviewer. Ezzey creates the first real admin manually. Existing admins can create others. One pending property, one pending agent and two reports. Only R1 allows access to a reported conversation. |
| U9 · Company desk | Example company listing L109 with a company badge. Represents an inbox for company posts. The client still needs to confirm who manages it. |
| U10 · Ada | Owner application returned for corrections. Show “Please provide evidence of ownership.” |

## How to display a profile

Use the same person to build three different views. For example, Kevwe signs in as U7.

| Screen | What appears |
|---|---|
| Public agent page | Delta Homes (demo), March 2026 join date, Effurun and Warri, identity and business checks, typical reply in 2 hours, one active listing. No biography. |
| My account | Kevwe Efe, initials or profile picture, masked phone, email, confirmation marks, area, roles, preferred theme, language and notification choices. |
| Advertiser dashboard | Listings grouped by status, the approval result and incoming chats. Each section uses U7 as the advertiser ID. |
| Verification review | Only the assigned work and necessary evidence labels. No links to unrelated chats. |

**Build the public page from a short list of permitted fields.** Keep the full user file on the PHP side. Leave email, phone, private preferences, saved items, application feedback and messages out of public responses. Use initials if there is no picture. Try a photo on U7, then reset the example to see KE again. A missing reply time means “No response data yet”.

The sample phone values are display labels. The emails use a fictional domain. There are no passwords, real contact details, ID numbers or document files. Never send verification codes or emails to the sample records.

## Where to find each piece

| File | How to use it |
|---|---|
| [demo.json](../storage/data/demo.json) | Names the examples and supplies a fixed date for the local property preview. Login selects the user. |
| [users.json](../storage/data/users.json) | Find a user by id. Read contact, location, preferences, property_search and agent_profile only as needed. A person can have several roles. |
| [verifications.json](../storage/data/verifications.json) | Match user_id and requested_role. This tells you whether someone may advertise as an owner or agent. Phone and email checks in users.json are separate. |
| [listings.json](../storage/data/listings.json) | Match advertiser_id to the user. Use slug for the page address. The labels stand in for photos. |
| [favourites.json](../storage/data/favourites.json) | Find each user’s saved listing IDs. Check they are still visible. Recently viewed homes stay on the visitor’s device. |
| [reviews.json](../storage/data/reviews.json) | Sample of the pending and returned work. Match listing_id and revision to show the correct feedback. |
| [conversations.json](../storage/data/conversations.json) | Match the seeker and the listing’s advertiser. Each conversation contains its own messages. |
| [reports.json](../storage/data/reports.json) | Look up the open case assigned to the reviewer. A listing report and a message report have different access. |
| [notifications.json](../storage/data/notifications.json) | Select only alerts for the current user. Count unread alerts separately from unread messages. |

## Four examples everyone can follow

1. **Search.** Use the demo date of 15 December 2026 from demo.json. An offer must be published, unexpired and tied to an active, authorised advertiser. The company desk is a designated account in this example. The four public offers are L101, L102, L103 and L109. L107 is expired. U6 is suspended. Never apply the demo date to real listings.
2. **Two offers for one flat.** P31 is the building unit. L101 is U7’s ₦800,000 offer. L102 is U5’s ₦850,000 offer. Both appear at a ₦900,000 annual budget in Effurun, only L101 at ₦825,000 and neither at ₦700,000. A saved offer or chat belongs to one listing.
3. **Review.** U8 opens L104. Requesting a new photo should keep it out of search. To see the result of a similar request immediately, open U3’s L106. These are separate examples. Approval starts 30 days of availability.
4. **Privacy.** U1 has two chats about P31. R1 concerns C2 and permits U8 to review that conversation through the open case. R2 concerns the listing L101 only. It gives no access to C1. Keep a record of each admin evidence view when building real reviews.

## Keep examples predictable

- Store prices as whole naira. Zero means no charge. A missing amount marked `null` means unknown when the fee applies. Use `sale_naira` for sales and `rent_naira` with a period for rentals. [See the fee calculation](../app/Listing.php).
- Keep trial changes in the current PHP session. Clear them on sign-out or Reset demo. Never change the original files when someone tries out a form. Reuse these field names when reading from MySQL so the team can keep their page layouts.
- Display a clear setup error if a file cannot be read. An empty list is a successful result with nothing to show. That is when the shared empty state belongs on the page.

## Listing statuses

Ghost and Propeller should use these exact values in the listing's status field.

| Value | Meaning | Example |
|---|---|---|
| `draft` | The advertiser can edit it before submission. | L105 |
| `pending` | A reviewer needs to check it. | L104 |
| `changes_requested` | The advertiser can edit it using the reviewer's feedback. | L106 |
| `published` | It can appear in search while the advertiser is eligible and the offer is current. | L101 |
| `expired` | The offer has passed its availability date. | L107 |
| `rented` | Someone rented the property. | L108 |
| `sold` | Someone bought the property. | L111 |

An advertiser application can be `approved`. A listing that passes review becomes `published`. Use `Listing::visible($offer)` for public pages. L110 shows why checking the listing status alone misses suspended advertisers.
