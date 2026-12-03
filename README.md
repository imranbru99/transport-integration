# Lanternline

For transport in Cairo, Lanternline uses Transport Integration instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Lanternline](docs/screenshots/dashboard.svg)

Transport Integration is the transport desk Lanternline runs in Cairo, Egypt. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EGP. Tax is seeded as VAT at 14%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternline
- Admin at `/admin` with a dashboard that counts every book in EGP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0488`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternline and are not the rows of another app
- Chat on the public site
- Egypt profile: EGP, VAT 14%, timezone Africa/Cairo, locale ar_EG, address 588 Talaat Harb
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternline uses Transport Integration to keep the day's work in Cairo: the main record, the people who pay, the money in EGP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0488`

This copy is seeded for Egypt (EGP, VAT 14%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternline only.

## Books

### Transport Integration

Table `b0488_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Opened** (`opened_on`, date)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Transport Integration record 1 · Omar Khan Lanternline · Lanternline · 4512.00
- Transport Integration record 2 · Layla Nasser Lanternline · Lanternline · 4536.00
- Transport Integration record 3 · Hassan Khan Lanternline · Lanternline · 4560.00
- Transport Integration record 4 · Yara Nasser Lanternline · Lanternline · 4584.00

### Accounts · Transport Integration

Table `b0488_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Transport Integration party 1 · Karim Khan Lanternline · Lanternline · 4523.00
- Transport Integration party 2 · Hiba Nasser Lanternline · Lanternline · 4547.00
- Transport Integration party 3 · Samir Khan Lanternline · Lanternline · 4571.00
- Transport Integration party 4 · Dina Nasser Lanternline · Lanternline · 4595.00

### Money · Lanternline

Table `b0488_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Transport Integration cash 1 · Rashid Khan Lanternline · Lanternline · 4534.00
- Transport Integration cash 2 · Salma Nasser Lanternline · Lanternline · 4558.00
- Transport Integration cash 3 · Farid Khan Lanternline · Lanternline · 4582.00
- Transport Integration cash 4 · Amira Nasser Lanternline · Lanternline · 4606.00

### Crew · Cairo

Table `b0488_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Transport Integration crew 1 · Omar Khan Lanternline · Lanternline · 4545.00
- Transport Integration crew 2 · Layla Nasser Lanternline · Lanternline · 4569.00
- Transport Integration crew 3 · Hassan Khan Lanternline · Lanternline · 4593.00
- Transport Integration crew 4 · Yara Nasser Lanternline · Lanternline · 4617.00

### Suppliers · Transport Integration

Table `b0488_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Transport Integration supply 1 · Karim Khan Lanternline · Lanternline · 4556.00
- Transport Integration supply 2 · Hiba Nasser Lanternline · Lanternline · 4580.00
- Transport Integration supply 3 · Samir Khan Lanternline · Lanternline · 4604.00
- Transport Integration supply 4 · Dina Nasser Lanternline · Lanternline · 4628.00

### Diary · Lanternline

Table `b0488_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Transport Integration diary 1 · Rashid Khan Lanternline · Lanternline · 4567.00
- Transport Integration diary 2 · Salma Nasser Lanternline · Lanternline · 4591.00
- Transport Integration diary 3 · Farid Khan Lanternline · Lanternline · 4615.00
- Transport Integration diary 4 · Amira Nasser Lanternline · Lanternline · 4639.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternline Owner | admin@example.com | password | Every book, settings, and users |
| Omar Khan Lanternline | manager@transport-integration.test | password | Money, crew, and suppliers |
| Layla Nasser Lanternline | staff@transport-integration.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport Integration**. The first sample already there is “Transport Integration record 1 · Omar Khan Lanternline · Lanternline”.
3. The lead checks **Money · Lanternline** and marks what was paid.
4. Crew changes go on **Crew · Cairo**. Supplier changes go on **Suppliers · Transport Integration**.
5. The day closes with a line on **Diary · Lanternline**.
6. Settings is where the owner changes the logo, the Egypt tax, or the EGP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternline uses it for the desk assistant: draft a reply, summarize **Diary · Lanternline**, or turn a transport note into a customer message in the language of Egypt.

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

Lanternline uses it when a EGP document has to print in the script Cairo actually uses. An invoice prefix `LANT-0488`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport Integration stay readable in the local script. A post, a knowledge article, or a record title from **Transport Integration** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternline in Cairo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in EGP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Egypt and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

