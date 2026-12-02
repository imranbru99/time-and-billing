# Timebill

Timebill turns hours into a bill: the client, the hours, the rate, and a billed flag.

![List of Time and Billing records in Timebill](docs/screenshots/list.svg)

![New Time and bill form in Timebill](docs/screenshots/form.svg)

![Pocket view of Timebill](docs/screenshots/pocket.svg)

Timebill is the Time and Billing for a person in Lagos. The only working list in the admin is **Time and bill**. Records live in `time_bills`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Timebill when they need client written down before the day moves on. Timebill turns hours into a bill: the client, the hours, the rate, and a billed flag. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Time and bill, and add a row. Each row is one time and billing entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Timebill screens, not a shared mock. The list shows saved rows. The form shows a new time and bill entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Client, Hours, Rate, Billed.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Client | `client` | string | free value |
| Hours | `hours` | decimal | free value |
| Rate | `rate` | decimal | free value |
| Billed | `billed` | bool | free value |

- **Client** (`client`) is the string a person fills when they are working in Timebill. On the Time and bill screen it is not optional decoration. Example: Client 1.
- **Hours** (`hours`) is the decimal a person fills when they are working in Timebill. On the Time and bill screen it is not optional decoration. Example: 18.50.
- **Rate** (`rate`) is the decimal a person fills when they are working in Timebill. On the Time and bill screen it is not optional decoration. Example: 18.50.
- **Billed** (`billed`) is the bool a person fills when they are working in Timebill. On the Time and bill screen it is not optional decoration. Example: yes.

## Sample entries

| Client | Hours | Rate | Billed |
| --- | --- | --- | --- |
| Client 1 | 18.50 | 18.50 | yes |
| Client 2 | 36.50 | 36.50 | no |
| Client 3 | 54.50 | 54.50 | yes |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many time and bill rows exist.
3. Open **Time and bill**.
4. Create a row. Start with **Client**.
5. Fill Hours, Rate, Billed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Timebill does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on time and billing.

## Later

- Export the `time_bills` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Hours** falls due.
- Let two people share one Timebill login without overwriting each other's last edit.
- Add a quiet weekly email that lists open time and bill rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

