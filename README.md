# Sadhsangat

Sadhsangat names a divan or a youth sitting, the gurdwara, the theme, and how many people came.

![List in Sadhsangat](docs/screenshots/list.svg)

![Form in Sadhsangat](docs/screenshots/form.svg)

![Pocket view of Sadhsangat](docs/screenshots/pocket.svg)

Sadhsangat is a Sikhism desk for **Sikh Community**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sangat** and **Families**.

## Why it exists now

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Sadhsangat, that week is not a banner. You open **Sangat** and write **Gathering** while the date is still true. Sadhsangat names a divan or a youth sitting, the gurdwara, the theme, and how many people came.

## Pictures

The three pictures are this product. The list shows saved sangat rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Gathering | `gathering_name` | string | written by the steward |
| Gurdwara | `gurdwara_name` | string | written by the steward |
| Meets | `meets_on` | date | written by the steward |
| Theme | `theme_name` | string | written by the steward |
| Attended | `attended` | int | written by the steward |
| Youth sitting | `youth` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Gathering.** On the Sangat form this is the string a steward fills for Sadhsangat. A saved example from the seeder looks like: Gathering 1.

**Gurdwara.** On the Sangat form this is the string a steward fills for Sadhsangat. A saved example from the seeder looks like: Gurdwara 1.

**Meets.** On the Sangat form this is the date a steward fills for Sadhsangat. A saved example from the seeder looks like: 2026-12-02.

**Theme.** On the Sangat form this is the string a steward fills for Sadhsangat. A saved example from the seeder looks like: Theme 1.

**Attended.** On the Sangat form this is the int a steward fills for Sadhsangat. A saved example from the seeder looks like: 3.

**Youth sitting.** On the Sangat form this is the bool a steward fills for Sadhsangat. A saved example from the seeder looks like: yes.

**Note.** On the Sangat form this is the text a steward fills for Sadhsangat. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Gathering | Gurdwara | Meets | Theme | Attended | Youth sitting | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Gathering 1 | Gurdwara 1 | 2026-12-02 | Theme 1 | 3 | yes | Notes for note on record 1. |
| Gathering 2 | Gurdwara 2 | 2026-12-03 | Theme 2 | 7 | no | Notes for note on record 2. |
| Gathering 3 | Gurdwara 3 | 2026-12-04 | Theme 3 | 11 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Sangat can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sangat rows and families.
3. Open **Sangat**. Edit a seeded row or create one.
4. Fill Gathering, Gurdwara, Meets, Theme, Attended, Youth sitting, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Sadhsangat does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `sangat_nights` when a household asks for its own copy.
- Remind stewards the day before a dated **Gurdwara** falls due.
- Let two people edit the same Sadhsangat row without overwriting each other’s last note.
- Keep a weekly digest that lists open sangat rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

