# Groveloft

Open Groveloft when the garage in Hanoi needs Parts Inventory Auto handled beside payroll, vendors, and the week's cash.

![Dashboard of Groveloft](docs/screenshots/dashboard.svg)

Parts Inventory Auto is the automotive desk Groveloft runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Groveloft
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0733`
- Three roles: owner, lead, and floor
- Sample rows that name Groveloft and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 833 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Groveloft uses Parts Inventory Auto to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0733`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Groveloft only.

## Books

### Parts Inventory Auto

Table `b0733_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **Unit cost** (`unit_cost`, decimal)
- **Odometer** (`odometer_km`, int)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Parts Inventory Auto record 1 · Hana Park Groveloft · Groveloft · 4367.00
- Parts Inventory Auto record 2 · Kenji Kim Groveloft · Groveloft · 4391.00
- Parts Inventory Auto record 3 · Mei Park Groveloft · Groveloft · 4415.00
- Parts Inventory Auto record 4 · Sora Kim Groveloft · Groveloft · 4439.00

### Accounts · Parts Inventory Auto

Table `b0733_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Parts Inventory Auto party 1 · Minh Park Groveloft · Groveloft · 4378.00
- Parts Inventory Auto party 2 · Aya Kim Groveloft · Groveloft · 4402.00
- Parts Inventory Auto party 3 · Wei Park Groveloft · Groveloft · 4426.00
- Parts Inventory Auto party 4 · Haruto Kim Groveloft · Groveloft · 4450.00

### Money · Groveloft

Table `b0733_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Parts Inventory Auto cash 1 · Linh Park Groveloft · Groveloft · 4389.00
- Parts Inventory Auto cash 2 · Jiwoo Kim Groveloft · Groveloft · 4413.00
- Parts Inventory Auto cash 3 · An Park Groveloft · Groveloft · 4437.00
- Parts Inventory Auto cash 4 · Riku Kim Groveloft · Groveloft · 4461.00

### Crew · Hanoi

Table `b0733_crew`.

- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Parts Inventory Auto crew 1 · Hana Park Groveloft · Groveloft · 4400.00
- Parts Inventory Auto crew 2 · Kenji Kim Groveloft · Groveloft · 4424.00
- Parts Inventory Auto crew 3 · Mei Park Groveloft · Groveloft · 4448.00
- Parts Inventory Auto crew 4 · Sora Kim Groveloft · Groveloft · 4472.00

### Suppliers · Parts Inventory Auto

Table `b0733_supply`.

- **Item** (`item_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Parts Inventory Auto supply 1 · Minh Park Groveloft · Groveloft · 4411.00
- Parts Inventory Auto supply 2 · Aya Kim Groveloft · Groveloft · 4435.00
- Parts Inventory Auto supply 3 · Wei Park Groveloft · Groveloft · 4459.00
- Parts Inventory Auto supply 4 · Haruto Kim Groveloft · Groveloft · 4483.00

### Diary · Groveloft

Table `b0733_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Parts Inventory Auto diary 1 · Linh Park Groveloft · Groveloft · 4422.00
- Parts Inventory Auto diary 2 · Jiwoo Kim Groveloft · Groveloft · 4446.00
- Parts Inventory Auto diary 3 · An Park Groveloft · Groveloft · 4470.00
- Parts Inventory Auto diary 4 · Riku Kim Groveloft · Groveloft · 4494.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Groveloft Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Groveloft | manager@parts-inventory-auto.test | password | Money, crew, and suppliers |
| Kenji Kim Groveloft | staff@parts-inventory-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Parts Inventory Auto**. The first sample already there is “Parts Inventory Auto record 1 · Hana Park Groveloft · Groveloft”.
3. The lead checks **Money · Groveloft** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Parts Inventory Auto**.
5. The day closes with a line on **Diary · Groveloft**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Groveloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Groveloft uses it for the desk assistant: draft a reply, summarize **Diary · Groveloft**, or turn a automotive note into a customer message in the language of Vietnam.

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

Groveloft uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `GROV-0733`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Parts Inventory Auto stay readable in the local script. A post, a knowledge article, or a record title from **Parts Inventory Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Groveloft in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

