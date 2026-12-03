# Timberandco

In Istanbul, Timberandco runs Exam Manager as the daily book of the campus, from the first quote to the paid invoice.

![Dashboard of Timberandco](docs/screenshots/dashboard.svg)

Exam Manager is the education desk Timberandco runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Timberandco
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `TIMB-0346`
- Three roles: owner, lead, and floor
- Sample rows that name Timberandco and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 446 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Timberandco uses Exam Manager to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `TIMB-0346`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Timberandco only.

## Books

### Exam Manager

Table `b0346_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Fee balance** (`fee_balance`, decimal)
- **Quantity** (`quantity_count`, int)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Exam Manager record 1 · Omar Qureshi Timberandco · Timberandco · 1814.00
- Exam Manager record 2 · Layla Haddad Timberandco · Timberandco · 1838.00
- Exam Manager record 3 · Hassan Qureshi Timberandco · Timberandco · 1862.00
- Exam Manager record 4 · Yara Haddad Timberandco · Timberandco · 1886.00

### Accounts · Exam Manager

Table `b0346_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Account** (`account_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Exam Manager party 1 · Karim Qureshi Timberandco · Timberandco · 1825.00
- Exam Manager party 2 · Hiba Haddad Timberandco · Timberandco · 1849.00
- Exam Manager party 3 · Samir Qureshi Timberandco · Timberandco · 1873.00
- Exam Manager party 4 · Dina Haddad Timberandco · Timberandco · 1897.00

### Money · Timberandco

Table `b0346_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Exam Manager cash 1 · Rashid Qureshi Timberandco · Timberandco · 1836.00
- Exam Manager cash 2 · Salma Haddad Timberandco · Timberandco · 1860.00
- Exam Manager cash 3 · Farid Qureshi Timberandco · Timberandco · 1884.00
- Exam Manager cash 4 · Amira Haddad Timberandco · Timberandco · 1908.00

### Crew · Istanbul

Table `b0346_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Exam Manager crew 1 · Omar Qureshi Timberandco · Timberandco · 1847.00
- Exam Manager crew 2 · Layla Haddad Timberandco · Timberandco · 1871.00
- Exam Manager crew 3 · Hassan Qureshi Timberandco · Timberandco · 1895.00
- Exam Manager crew 4 · Yara Haddad Timberandco · Timberandco · 1919.00

### Suppliers · Exam Manager

Table `b0346_supply`.

- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Exam Manager supply 1 · Karim Qureshi Timberandco · Timberandco · 1858.00
- Exam Manager supply 2 · Hiba Haddad Timberandco · Timberandco · 1882.00
- Exam Manager supply 3 · Samir Qureshi Timberandco · Timberandco · 1906.00
- Exam Manager supply 4 · Dina Haddad Timberandco · Timberandco · 1930.00

### Diary · Timberandco

Table `b0346_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Exam Manager diary 1 · Rashid Qureshi Timberandco · Timberandco · 1869.00
- Exam Manager diary 2 · Salma Haddad Timberandco · Timberandco · 1893.00
- Exam Manager diary 3 · Farid Qureshi Timberandco · Timberandco · 1917.00
- Exam Manager diary 4 · Amira Haddad Timberandco · Timberandco · 1941.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Timberandco Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Timberandco | manager@exam-manager.test | password | Money, crew, and suppliers |
| Layla Haddad Timberandco | staff@exam-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Exam Manager**. The first sample already there is “Exam Manager record 1 · Omar Qureshi Timberandco · Timberandco”.
3. The lead checks **Money · Timberandco** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Exam Manager**.
5. The day closes with a line on **Diary · Timberandco**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Timberandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Timberandco uses it for the desk assistant: draft a reply, summarize **Diary · Timberandco**, or turn a education note into a customer message in the language of Turkey.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Timberandco uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `TIMB-0346`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Exam Manager stay readable in the local script. A post, a knowledge article, or a record title from **Exam Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Timberandco in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

