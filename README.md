# Amberdock

Open Amberdock when the warehouse in Lagos needs Wholesale White Label handled beside payroll, vendors, and the week's cash.

![Dashboard of Amberdock](docs/screenshots/dashboard.svg)

Wholesale White Label is the wholesale desk Amberdock runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberdock
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0813`
- Three roles: owner, lead, and floor
- Sample rows that name Amberdock and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 913 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberdock uses Wholesale White Label to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0813`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberdock only.

## Books

### Wholesale White Label

Table `b0813_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Wholesale White Label record 1 · Amara Diallo Amberdock · Amberdock · 1087.00
- Wholesale White Label record 2 · Chika Bello Amberdock · Amberdock · 1111.00
- Wholesale White Label record 3 · Kwame Diallo Amberdock · Amberdock · 1135.00
- Wholesale White Label record 4 · Amina Bello Amberdock · Amberdock · 1159.00

### Accounts · Wholesale White Label

Table `b0813_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale White Label party 1 · Jelani Diallo Amberdock · Amberdock · 1098.00
- Wholesale White Label party 2 · Zuri Bello Amberdock · Amberdock · 1122.00
- Wholesale White Label party 3 · Kofi Diallo Amberdock · Amberdock · 1146.00
- Wholesale White Label party 4 · Ayo Bello Amberdock · Amberdock · 1170.00

### Money · Amberdock

Table `b0813_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Wholesale White Label cash 1 · Imani Diallo Amberdock · Amberdock · 1109.00
- Wholesale White Label cash 2 · Thabo Bello Amberdock · Amberdock · 1133.00
- Wholesale White Label cash 3 · Nia Diallo Amberdock · Amberdock · 1157.00
- Wholesale White Label cash 4 · Sefu Bello Amberdock · Amberdock · 1181.00

### Crew · Lagos

Table `b0813_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Wholesale White Label crew 1 · Amara Diallo Amberdock · Amberdock · 1120.00
- Wholesale White Label crew 2 · Chika Bello Amberdock · Amberdock · 1144.00
- Wholesale White Label crew 3 · Kwame Diallo Amberdock · Amberdock · 1168.00
- Wholesale White Label crew 4 · Amina Bello Amberdock · Amberdock · 1192.00

### Suppliers · Wholesale White Label

Table `b0813_supply`.

- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Wholesale White Label supply 1 · Jelani Diallo Amberdock · Amberdock · 1131.00
- Wholesale White Label supply 2 · Zuri Bello Amberdock · Amberdock · 1155.00
- Wholesale White Label supply 3 · Kofi Diallo Amberdock · Amberdock · 1179.00
- Wholesale White Label supply 4 · Ayo Bello Amberdock · Amberdock · 1203.00

### Diary · Amberdock

Table `b0813_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Wholesale White Label diary 1 · Imani Diallo Amberdock · Amberdock · 1142.00
- Wholesale White Label diary 2 · Thabo Bello Amberdock · Amberdock · 1166.00
- Wholesale White Label diary 3 · Nia Diallo Amberdock · Amberdock · 1190.00
- Wholesale White Label diary 4 · Sefu Bello Amberdock · Amberdock · 1214.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberdock Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Amberdock | manager@wholesale-white-label.test | password | Money, crew, and suppliers |
| Chika Bello Amberdock | staff@wholesale-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale White Label**. The first sample already there is “Wholesale White Label record 1 · Amara Diallo Amberdock · Amberdock”.
3. The lead checks **Money · Amberdock** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Wholesale White Label**.
5. The day closes with a line on **Diary · Amberdock**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberdock uses it for the desk assistant: draft a reply, summarize **Diary · Amberdock**, or turn a wholesale note into a customer message in the language of Nigeria.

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

Amberdock uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `AMBE-0813`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale White Label stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberdock in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

