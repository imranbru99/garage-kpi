# Yarrowloft

Dublin is where Yarrowloft put Garage KPI. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Yarrowloft](docs/screenshots/dashboard.svg)

Garage KPI is the automotive desk Yarrowloft runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowloft
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0750`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowloft and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 850 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowloft uses Garage KPI to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0750`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowloft only.

## Books

### Garage KPI

Table `b0750_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Garage KPI record 1 · Elena Horvat Yarrowloft · Yarrowloft · 4690.00
- Garage KPI record 2 · Jonas Silva Yarrowloft · Yarrowloft · 4714.00
- Garage KPI record 3 · Ines Horvat Yarrowloft · Yarrowloft · 4738.00
- Garage KPI record 4 · Hugo Silva Yarrowloft · Yarrowloft · 4762.00

### Accounts · Garage KPI

Table `b0750_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Garage KPI party 1 · Greta Horvat Yarrowloft · Yarrowloft · 4701.00
- Garage KPI party 2 · Luca Silva Yarrowloft · Yarrowloft · 4725.00
- Garage KPI party 3 · Freya Horvat Yarrowloft · Yarrowloft · 4749.00
- Garage KPI party 4 · Mateo Silva Yarrowloft · Yarrowloft · 4773.00

### Money · Yarrowloft

Table `b0750_cash`.

- **Payer** (`payer_name`, string)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Garage KPI cash 1 · Clara Horvat Yarrowloft · Yarrowloft · 4712.00
- Garage KPI cash 2 · Soren Silva Yarrowloft · Yarrowloft · 4736.00
- Garage KPI cash 3 · Petra Horvat Yarrowloft · Yarrowloft · 4760.00
- Garage KPI cash 4 · Nolan Silva Yarrowloft · Yarrowloft · 4784.00

### Crew · Dublin

Table `b0750_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Garage KPI crew 1 · Elena Horvat Yarrowloft · Yarrowloft · 4723.00
- Garage KPI crew 2 · Jonas Silva Yarrowloft · Yarrowloft · 4747.00
- Garage KPI crew 3 · Ines Horvat Yarrowloft · Yarrowloft · 4771.00
- Garage KPI crew 4 · Hugo Silva Yarrowloft · Yarrowloft · 4795.00

### Suppliers · Garage KPI

Table `b0750_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Garage KPI supply 1 · Greta Horvat Yarrowloft · Yarrowloft · 4734.00
- Garage KPI supply 2 · Luca Silva Yarrowloft · Yarrowloft · 4758.00
- Garage KPI supply 3 · Freya Horvat Yarrowloft · Yarrowloft · 4782.00
- Garage KPI supply 4 · Mateo Silva Yarrowloft · Yarrowloft · 4806.00

### Diary · Yarrowloft

Table `b0750_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage KPI diary 1 · Clara Horvat Yarrowloft · Yarrowloft · 4745.00
- Garage KPI diary 2 · Soren Silva Yarrowloft · Yarrowloft · 4769.00
- Garage KPI diary 3 · Petra Horvat Yarrowloft · Yarrowloft · 4793.00
- Garage KPI diary 4 · Nolan Silva Yarrowloft · Yarrowloft · 4817.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowloft Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Yarrowloft | manager@garage-kpi.test | password | Money, crew, and suppliers |
| Jonas Silva Yarrowloft | staff@garage-kpi.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage KPI**. The first sample already there is “Garage KPI record 1 · Elena Horvat Yarrowloft · Yarrowloft”.
3. The lead checks **Money · Yarrowloft** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Garage KPI**.
5. The day closes with a line on **Diary · Yarrowloft**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowloft uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowloft**, or turn a automotive note into a customer message in the language of Ireland.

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

Yarrowloft uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `YARR-0750`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage KPI stay readable in the local script. A post, a knowledge article, or a record title from **Garage KPI** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowloft in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

