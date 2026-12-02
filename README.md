# Psalteroom

Psalteroom orders songs for one service, the musical key, and the moment in the liturgy where each song belongs.

![List in Psalteroom](docs/screenshots/list.svg)

![Form in Psalteroom](docs/screenshots/form.svg)

![Pocket view of Psalteroom](docs/screenshots/pocket.svg)

Psalteroom is a Christianity desk for **Christian Music Playlist**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Playlist** and **Households**.

## December 2026

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Psalteroom, that week is not a banner. You open **Playlist** and write **Song** while the date is still true. Psalteroom orders songs for one service, the musical key, and the moment in the liturgy where each song belongs.

## How it looks

The three pictures are this product. The list shows saved playlist rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Song | `song_title` | string | written by the steward |
| Service | `service_on` | date | written by the steward |
| Key | `song_key` | string | written by the steward |
| Moment | `moment` | select | gathering, word, offertory, communion, sending |
| Order | `order_no` | int | written by the steward |
| Rehearsed | `rehearsed` | bool | written by the steward |
| Chart note | `chart_note` | text | written by the steward |

**Song.** On the Playlist form this is the string a steward fills for Psalteroom. A saved example from the seeder looks like: Song 1.

**Service.** On the Playlist form this is the date a steward fills for Psalteroom. A saved example from the seeder looks like: 2026-12-02.

**Key.** On the Playlist form this is the string a steward fills for Psalteroom. A saved example from the seeder looks like: Key 1.

**Moment.** On the Playlist form this is the select a steward fills for Psalteroom. A saved example from the seeder looks like: gathering.

**Order.** On the Playlist form this is the int a steward fills for Psalteroom. A saved example from the seeder looks like: 3.

**Rehearsed.** On the Playlist form this is the bool a steward fills for Psalteroom. A saved example from the seeder looks like: yes.

**Chart note.** On the Playlist form this is the text a steward fills for Psalteroom. A saved example from the seeder looks like: Notes for chart note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Song | Service | Key | Moment | Order | Rehearsed | Chart note |
| --- | --- | --- | --- | --- | --- | --- |
| Song 1 | 2026-12-02 | Key 1 | gathering | 3 | yes | Notes for chart note on record 1. |
| Song 2 | 2026-12-03 | Key 2 | word | 7 | no | Notes for chart note on record 2. |
| Song 3 | 2026-12-04 | Key 3 | offertory | 11 | yes | Notes for chart note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Playlist can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts playlist rows and households.
3. Open **Playlist**. Edit a seeded row or create one.
4. Fill Song, Service, Key, Moment, Order, Rehearsed, Chart note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Psalteroom does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `service_songs` when a household asks for its own copy.
- Remind stewards the day before a dated **Service** falls due.
- Let two people edit the same Psalteroom row without overwriting each other’s last note.
- Keep a weekly digest that lists open playlist rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

