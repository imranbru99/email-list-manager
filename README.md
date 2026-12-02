# Listbook

Listbook is a list name, the count, the source of the names, and a consent flag.

![List of Email List Manager records in Listbook](docs/screenshots/list.svg)

![New Lists form in Listbook](docs/screenshots/form.svg)

![Pocket view of Listbook](docs/screenshots/pocket.svg)

Listbook is the Email List Manager for a person in Accra. The only working list in the admin is **Lists**. Records live in `mail_lists`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Listbook when they need list written down before the day moves on. Listbook is a list name, the count, the source of the names, and a consent flag. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Lists, and add a row. Each row is one email list manager entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Listbook screens, not a shared mock. The list shows saved rows. The form shows a new lists entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: List, Count, Source, Consent recorded.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| List | `name` | string | free value |
| Count | `count` | int | free value |
| Source | `source` | string | free value |
| Consent recorded | `consent` | bool | free value |

- **List** (`name`) is the string a person fills when they are working in Listbook. On the Lists screen it is not optional decoration. Example: List 1.
- **Count** (`count`) is the int a person fills when they are working in Listbook. On the Lists screen it is not optional decoration. Example: 3.
- **Source** (`source`) is the string a person fills when they are working in Listbook. On the Lists screen it is not optional decoration. Example: Source 1.
- **Consent recorded** (`consent`) is the bool a person fills when they are working in Listbook. On the Lists screen it is not optional decoration. Example: yes.

## Three saved records

| List | Count | Source | Consent recorded |
| --- | --- | --- | --- |
| List 1 | 3 | Source 1 | yes |
| List 2 | 7 | Source 2 | no |
| List 3 | 11 | Source 3 | yes |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many lists rows exist.
3. Open **Lists**.
4. Create a row. Start with **List**.
5. Fill Count, Source, Consent recorded.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Listbook does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on email list manager.

## What ships next

- Export the `mail_lists` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Count** falls due.
- Let two people share one Listbook login without overwriting each other's last edit.
- Add a quiet weekly email that lists open lists rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

