# Juniperpoint

Juniperpoint in Paris: For local business in Paris, Juniperpoint uses Business Project instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Juniperpoint](docs/screenshots/dashboard.svg)

Business Project is the local business desk Juniperpoint runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperpoint
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0936`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperpoint and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 1036 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperpoint uses Business Project to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0936`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperpoint only.

## Books

### Business Project

Table `b0936_record`.

- **Job code** (`job_code`, string)
- **Client** (`client_name`, string)
- **Job state** (`job_state`, select)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Business Project record 1 · Elena Rossi Juniperpoint · Juniperpoint · 3424.00
- Business Project record 2 · Jonas Berg Juniperpoint · Juniperpoint · 3448.00
- Business Project record 3 · Ines Rossi Juniperpoint · Juniperpoint · 3472.00
- Business Project record 4 · Hugo Berg Juniperpoint · Juniperpoint · 3496.00

### Accounts · Business Project

Table `b0936_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Business Project party 1 · Greta Rossi Juniperpoint · Juniperpoint · 3435.00
- Business Project party 2 · Luca Berg Juniperpoint · Juniperpoint · 3459.00
- Business Project party 3 · Freya Rossi Juniperpoint · Juniperpoint · 3483.00
- Business Project party 4 · Mateo Berg Juniperpoint · Juniperpoint · 3507.00

### Money · Juniperpoint

Table `b0936_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Project cash 1 · Clara Rossi Juniperpoint · Juniperpoint · 3446.00
- Business Project cash 2 · Soren Berg Juniperpoint · Juniperpoint · 3470.00
- Business Project cash 3 · Petra Rossi Juniperpoint · Juniperpoint · 3494.00
- Business Project cash 4 · Nolan Berg Juniperpoint · Juniperpoint · 3518.00

### Crew · Paris

Table `b0936_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Business Project crew 1 · Elena Rossi Juniperpoint · Juniperpoint · 3457.00
- Business Project crew 2 · Jonas Berg Juniperpoint · Juniperpoint · 3481.00
- Business Project crew 3 · Ines Rossi Juniperpoint · Juniperpoint · 3505.00
- Business Project crew 4 · Hugo Berg Juniperpoint · Juniperpoint · 3529.00

### Suppliers · Business Project

Table `b0936_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Business Project supply 1 · Greta Rossi Juniperpoint · Juniperpoint · 3468.00
- Business Project supply 2 · Luca Berg Juniperpoint · Juniperpoint · 3492.00
- Business Project supply 3 · Freya Rossi Juniperpoint · Juniperpoint · 3516.00
- Business Project supply 4 · Mateo Berg Juniperpoint · Juniperpoint · 3540.00

### Diary · Juniperpoint

Table `b0936_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Business Project diary 1 · Clara Rossi Juniperpoint · Juniperpoint · 3479.00
- Business Project diary 2 · Soren Berg Juniperpoint · Juniperpoint · 3503.00
- Business Project diary 3 · Petra Rossi Juniperpoint · Juniperpoint · 3527.00
- Business Project diary 4 · Nolan Berg Juniperpoint · Juniperpoint · 3551.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperpoint Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Juniperpoint | manager@business-project.test | password | Money, crew, and suppliers |
| Jonas Berg Juniperpoint | staff@business-project.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Project**. The first sample already there is “Business Project record 1 · Elena Rossi Juniperpoint · Juniperpoint”.
3. The lead checks **Money · Juniperpoint** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Business Project**.
5. The day closes with a line on **Diary · Juniperpoint**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperpoint uses it for the desk assistant: draft a reply, summarize **Diary · Juniperpoint**, or turn a local business note into a customer message in the language of France.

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

Juniperpoint uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `JUNI-0936`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Project stay readable in the local script. A post, a knowledge article, or a record title from **Business Project** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperpoint in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

