# Quiethall

Daycare Manager is the operating desk Quiethall uses in Shanghai for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Quiethall](docs/screenshots/dashboard.svg)

Daycare Manager is the local business desk Quiethall runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quiethall
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0865`
- Three roles: owner, lead, and floor
- Sample rows that name Quiethall and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 965 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quiethall uses Daycare Manager to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0865`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quiethall only.

## Books

### Daycare Manager

Table `b0865_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Finished** (`finished`, bool)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Daycare Manager record 1 · Hana Tan Quiethall · Quiethall · 2075.00
- Daycare Manager record 2 · Kenji Pham Quiethall · Quiethall · 2099.00
- Daycare Manager record 3 · Mei Tan Quiethall · Quiethall · 2123.00
- Daycare Manager record 4 · Sora Pham Quiethall · Quiethall · 2147.00

### Accounts · Daycare Manager

Table `b0865_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Daycare Manager party 1 · Minh Tan Quiethall · Quiethall · 2086.00
- Daycare Manager party 2 · Aya Pham Quiethall · Quiethall · 2110.00
- Daycare Manager party 3 · Wei Tan Quiethall · Quiethall · 2134.00
- Daycare Manager party 4 · Haruto Pham Quiethall · Quiethall · 2158.00

### Money · Quiethall

Table `b0865_cash`.

- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Daycare Manager cash 1 · Linh Tan Quiethall · Quiethall · 2097.00
- Daycare Manager cash 2 · Jiwoo Pham Quiethall · Quiethall · 2121.00
- Daycare Manager cash 3 · An Tan Quiethall · Quiethall · 2145.00
- Daycare Manager cash 4 · Riku Pham Quiethall · Quiethall · 2169.00

### Crew · Shanghai

Table `b0865_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Daycare Manager crew 1 · Hana Tan Quiethall · Quiethall · 2108.00
- Daycare Manager crew 2 · Kenji Pham Quiethall · Quiethall · 2132.00
- Daycare Manager crew 3 · Mei Tan Quiethall · Quiethall · 2156.00
- Daycare Manager crew 4 · Sora Pham Quiethall · Quiethall · 2180.00

### Suppliers · Daycare Manager

Table `b0865_supply`.

- **Ships from** (`warehouse_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Daycare Manager supply 1 · Minh Tan Quiethall · Quiethall · 2119.00
- Daycare Manager supply 2 · Aya Pham Quiethall · Quiethall · 2143.00
- Daycare Manager supply 3 · Wei Tan Quiethall · Quiethall · 2167.00
- Daycare Manager supply 4 · Haruto Pham Quiethall · Quiethall · 2191.00

### Diary · Quiethall

Table `b0865_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Daycare Manager diary 1 · Linh Tan Quiethall · Quiethall · 2130.00
- Daycare Manager diary 2 · Jiwoo Pham Quiethall · Quiethall · 2154.00
- Daycare Manager diary 3 · An Tan Quiethall · Quiethall · 2178.00
- Daycare Manager diary 4 · Riku Pham Quiethall · Quiethall · 2202.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quiethall Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Quiethall | manager@daycare-manager.test | password | Money, crew, and suppliers |
| Kenji Pham Quiethall | staff@daycare-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Daycare Manager**. The first sample already there is “Daycare Manager record 1 · Hana Tan Quiethall · Quiethall”.
3. The lead checks **Money · Quiethall** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Daycare Manager**.
5. The day closes with a line on **Diary · Quiethall**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quiethall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quiethall uses it for the desk assistant: draft a reply, summarize **Diary · Quiethall**, or turn a local business note into a customer message in the language of China.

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

Quiethall uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `QUIE-0865`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Daycare Manager stay readable in the local script. A post, a knowledge article, or a record title from **Daycare Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quiethall in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

