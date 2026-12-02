# Sadaqabox

Sadaqabox records a gift to a masjid fund, the amount, the purpose, and the receipt number the treasurer issued.

![List in Sadaqabox](docs/screenshots/list.svg)

![Form in Sadaqabox](docs/screenshots/form.svg)

![Pocket view of Sadaqabox](docs/screenshots/pocket.svg)

Sadaqabox is a Islam desk for **Mosque Donation Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Donations** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Sadaqabox, that week is not a banner. You open **Donations** and write **Donor** while the date is still true. Sadaqabox records a gift to a masjid fund, the amount, the purpose, and the receipt number the treasurer issued.

## Screens

The three pictures are this product. The list shows saved donations rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Donor | `donor_name` | string | written by the steward |
| Given | `given_on` | date | written by the steward |
| Amount | `amount` | decimal | written by the steward |
| Purpose | `purpose` | select | general, zakat, building, iftar, school |
| Receipt | `receipt_no` | string | written by the steward |
| Receipt sent | `receipt_sent` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Donor.** On the Donations form this is the string a steward fills for Sadaqabox. A saved example from the seeder looks like: Donor 1.

**Given.** On the Donations form this is the date a steward fills for Sadaqabox. A saved example from the seeder looks like: 2026-12-02.

**Amount.** On the Donations form this is the decimal a steward fills for Sadaqabox. A saved example from the seeder looks like: 18.50.

**Purpose.** On the Donations form this is the select a steward fills for Sadaqabox. A saved example from the seeder looks like: general.

**Receipt.** On the Donations form this is the string a steward fills for Sadaqabox. A saved example from the seeder looks like: Receipt 1.

**Receipt sent.** On the Donations form this is the bool a steward fills for Sadaqabox. A saved example from the seeder looks like: yes.

**Note.** On the Donations form this is the text a steward fills for Sadaqabox. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Donor | Given | Amount | Purpose | Receipt | Receipt sent | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Donor 1 | 2026-12-02 | 18.50 | general | Receipt 1 | yes | Notes for note on record 1. |
| Donor 2 | 2026-12-03 | 36.50 | zakat | Receipt 2 | no | Notes for note on record 2. |
| Donor 3 | 2026-12-04 | 54.50 | building | Receipt 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Donations can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts donations rows and households.
3. Open **Donations**. Edit a seeded row or create one.
4. Fill Donor, Given, Amount, Purpose, Receipt, Receipt sent, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Sadaqabox does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `masjid_gifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Given** falls due.
- Let two people edit the same Sadaqabox row without overwriting each other’s last note.
- Keep a weekly digest that lists open donations rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

