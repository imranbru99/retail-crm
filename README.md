# Goldenlane

Goldenlane's Retail CRM is the retail record: a customer, a job, a price, and the person who did the work.

![Dashboard of Goldenlane](docs/screenshots/dashboard.svg)

Retail CRM is the retail desk Goldenlane runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenlane
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0023`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenlane and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 123 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenlane uses Retail CRM to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0023`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenlane only.

## Books

### Retail CRM

Table `b0023_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Owner** (`owner_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Retail CRM record 1 · Elena Keller Goldenlane · Goldenlane · 477.00
- Retail CRM record 2 · Jonas Lind Goldenlane · Goldenlane · 501.00
- Retail CRM record 3 · Ines Keller Goldenlane · Goldenlane · 525.00
- Retail CRM record 4 · Hugo Lind Goldenlane · Goldenlane · 549.00

### Accounts · Retail CRM

Table `b0023_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Last visit** (`last_visit_on`, date)
- **Account note** (`account_note`, text)

Sample rows already loaded:

- Retail CRM party 1 · Greta Keller Goldenlane · Goldenlane · 488.00
- Retail CRM party 2 · Luca Lind Goldenlane · Goldenlane · 512.00
- Retail CRM party 3 · Freya Keller Goldenlane · Goldenlane · 536.00
- Retail CRM party 4 · Mateo Lind Goldenlane · Goldenlane · 560.00

### Money · Goldenlane

Table `b0023_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Retail CRM cash 1 · Clara Keller Goldenlane · Goldenlane · 499.00
- Retail CRM cash 2 · Soren Lind Goldenlane · Goldenlane · 523.00
- Retail CRM cash 3 · Petra Keller Goldenlane · Goldenlane · 547.00
- Retail CRM cash 4 · Nolan Lind Goldenlane · Goldenlane · 571.00

### Crew · Warsaw

Table `b0023_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Retail CRM crew 1 · Elena Keller Goldenlane · Goldenlane · 510.00
- Retail CRM crew 2 · Jonas Lind Goldenlane · Goldenlane · 534.00
- Retail CRM crew 3 · Ines Keller Goldenlane · Goldenlane · 558.00
- Retail CRM crew 4 · Hugo Lind Goldenlane · Goldenlane · 582.00

### Suppliers · Retail CRM

Table `b0023_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Retail CRM supply 1 · Greta Keller Goldenlane · Goldenlane · 521.00
- Retail CRM supply 2 · Luca Lind Goldenlane · Goldenlane · 545.00
- Retail CRM supply 3 · Freya Keller Goldenlane · Goldenlane · 569.00
- Retail CRM supply 4 · Mateo Lind Goldenlane · Goldenlane · 593.00

### Diary · Goldenlane

Table `b0023_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)

Sample rows already loaded:

- Retail CRM diary 1 · Clara Keller Goldenlane · Goldenlane · 532.00
- Retail CRM diary 2 · Soren Lind Goldenlane · Goldenlane · 556.00
- Retail CRM diary 3 · Petra Keller Goldenlane · Goldenlane · 580.00
- Retail CRM diary 4 · Nolan Lind Goldenlane · Goldenlane · 604.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenlane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Goldenlane | manager@retail-crm.test | password | Money, crew, and suppliers |
| Jonas Lind Goldenlane | staff@retail-crm.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail CRM**. The first sample already there is “Retail CRM record 1 · Elena Keller Goldenlane · Goldenlane”.
3. The lead checks **Money · Goldenlane** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Retail CRM**.
5. The day closes with a line on **Diary · Goldenlane**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenlane uses it for the desk assistant: draft a reply, summarize **Diary · Goldenlane**, or turn a retail note into a customer message in the language of Poland.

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

Goldenlane uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `GOLD-0023`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail CRM stay readable in the local script. A post, a knowledge article, or a record title from **Retail CRM** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenlane in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

