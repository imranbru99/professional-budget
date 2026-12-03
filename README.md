# Quietgate

Quietgate's Professional Budget is the professional services record: a customer, a job, a price, and the person who did the work.

![Dashboard of Quietgate](docs/screenshots/dashboard.svg)

Professional Budget is the professional services desk Quietgate runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietgate
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0615`
- Three roles: owner, lead, and floor
- Sample rows that name Quietgate and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 715 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietgate uses Professional Budget to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0615`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietgate only.

## Books

### Professional Budget

Table `b0615_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Variance** (`variance_amt`, decimal)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Professional Budget record 1 · Elena Silva Quietgate · Quietgate · 2125.00
- Professional Budget record 2 · Jonas Horvat Quietgate · Quietgate · 2149.00
- Professional Budget record 3 · Ines Silva Quietgate · Quietgate · 2173.00
- Professional Budget record 4 · Hugo Horvat Quietgate · Quietgate · 2197.00

### Accounts · Professional Budget

Table `b0615_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Professional Budget party 1 · Greta Silva Quietgate · Quietgate · 2136.00
- Professional Budget party 2 · Luca Horvat Quietgate · Quietgate · 2160.00
- Professional Budget party 3 · Freya Silva Quietgate · Quietgate · 2184.00
- Professional Budget party 4 · Mateo Horvat Quietgate · Quietgate · 2208.00

### Money · Quietgate

Table `b0615_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional Budget cash 1 · Clara Silva Quietgate · Quietgate · 2147.00
- Professional Budget cash 2 · Soren Horvat Quietgate · Quietgate · 2171.00
- Professional Budget cash 3 · Petra Silva Quietgate · Quietgate · 2195.00
- Professional Budget cash 4 · Nolan Horvat Quietgate · Quietgate · 2219.00

### Crew · Madrid

Table `b0615_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Professional Budget crew 1 · Elena Silva Quietgate · Quietgate · 2158.00
- Professional Budget crew 2 · Jonas Horvat Quietgate · Quietgate · 2182.00
- Professional Budget crew 3 · Ines Silva Quietgate · Quietgate · 2206.00
- Professional Budget crew 4 · Hugo Horvat Quietgate · Quietgate · 2230.00

### Suppliers · Professional Budget

Table `b0615_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Professional Budget supply 1 · Greta Silva Quietgate · Quietgate · 2169.00
- Professional Budget supply 2 · Luca Horvat Quietgate · Quietgate · 2193.00
- Professional Budget supply 3 · Freya Silva Quietgate · Quietgate · 2217.00
- Professional Budget supply 4 · Mateo Horvat Quietgate · Quietgate · 2241.00

### Diary · Quietgate

Table `b0615_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional Budget diary 1 · Clara Silva Quietgate · Quietgate · 2180.00
- Professional Budget diary 2 · Soren Horvat Quietgate · Quietgate · 2204.00
- Professional Budget diary 3 · Petra Silva Quietgate · Quietgate · 2228.00
- Professional Budget diary 4 · Nolan Horvat Quietgate · Quietgate · 2252.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietgate Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Quietgate | manager@professional-budget.test | password | Money, crew, and suppliers |
| Jonas Horvat Quietgate | staff@professional-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Budget**. The first sample already there is “Professional Budget record 1 · Elena Silva Quietgate · Quietgate”.
3. The lead checks **Money · Quietgate** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Professional Budget**.
5. The day closes with a line on **Diary · Quietgate**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietgate uses it for the desk assistant: draft a reply, summarize **Diary · Quietgate**, or turn a professional services note into a customer message in the language of Spain.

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

Quietgate uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `QUIE-0615`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Budget stay readable in the local script. A post, a knowledge article, or a record title from **Professional Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietgate in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

