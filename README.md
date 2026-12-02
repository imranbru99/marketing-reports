# Marketreport

Marketreport saves a period, the headline, and the decision it supports.

![List of Marketing Reports records in Marketreport](docs/screenshots/list.svg)

![New Reports form in Marketreport](docs/screenshots/form.svg)

![Pocket view of Marketreport](docs/screenshots/pocket.svg)

Marketreport is the Marketing Reports for a person in Osaka. The only working list in the admin is **Reports**. Records live in `market_reports`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Marketreport when they need period written down before the day moves on. Marketreport saves a period, the headline, and the decision it supports. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Reports, and add a row. Each row is one marketing reports entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Marketreport screens, not a shared mock. The list shows saved rows. The form shows a new reports entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Period, Headline, Decision, Shared.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Period | `period` | string | free value |
| Headline | `headline` | string | free value |
| Decision | `decision` | text | free value |
| Shared | `shared` | bool | free value |

- **Period** (`period`) is the string a person fills when they are working in Marketreport. On the Reports screen it is not optional decoration. Example: Period 1.
- **Headline** (`headline`) is the string a person fills when they are working in Marketreport. On the Reports screen it is not optional decoration. Example: Headline 1.
- **Decision** (`decision`) is the text a person fills when they are working in Marketreport. On the Reports screen it is not optional decoration. Example: Notes for decision on record 1..
- **Shared** (`shared`) is the bool a person fills when they are working in Marketreport. On the Reports screen it is not optional decoration. Example: yes.

## Sample entries

| Period | Headline | Decision | Shared |
| --- | --- | --- | --- |
| Period 1 | Headline 1 | Notes for decision on record 1. | yes |
| Period 2 | Headline 2 | Notes for decision on record 2. | no |
| Period 3 | Headline 3 | Notes for decision on record 3. | yes |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many reports rows exist.
3. Open **Reports**.
4. Create a row. Start with **Period**.
5. Fill Headline, Decision, Shared.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Marketreport does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on marketing reports.

## Later

- Export the `market_reports` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Headline** falls due.
- Let two people share one Marketreport login without overwriting each other's last edit.
- Add a quiet weekly email that lists open reports rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

