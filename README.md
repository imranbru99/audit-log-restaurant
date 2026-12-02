# Orcharddesk

Open Orcharddesk when the kitchen in Karachi needs Audit Log Restaurant handled beside payroll, vendors, and the week's cash.

![Dashboard of Orcharddesk](docs/screenshots/dashboard.svg)

Audit Log Restaurant is the restaurant desk Orcharddesk runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orcharddesk
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0141`
- Three roles: owner, lead, and floor
- Sample rows that name Orcharddesk and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 241 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orcharddesk uses Audit Log Restaurant to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0141`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orcharddesk only.

## Books

### Audit Log Restaurant

Table `b0141_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Reference** (`reference_code`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Audit Log Restaurant record 1 · Amina Rahman Orcharddesk · Orcharddesk · 2719.00
- Audit Log Restaurant record 2 · Yusuf Khan Orcharddesk · Orcharddesk · 2743.00
- Audit Log Restaurant record 3 · Noor Rahman Orcharddesk · Orcharddesk · 2767.00
- Audit Log Restaurant record 4 · Farid Khan Orcharddesk · Orcharddesk · 2791.00

### Accounts · Audit Log Restaurant

Table `b0141_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Audit Log Restaurant party 1 · Hana Rahman Orcharddesk · Orcharddesk · 2730.00
- Audit Log Restaurant party 2 · Imran Khan Orcharddesk · Orcharddesk · 2754.00
- Audit Log Restaurant party 3 · Sadia Rahman Orcharddesk · Orcharddesk · 2778.00
- Audit Log Restaurant party 4 · Rahim Khan Orcharddesk · Orcharddesk · 2802.00

### Money · Orcharddesk

Table `b0141_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Audit Log Restaurant cash 1 · Lamia Rahman Orcharddesk · Orcharddesk · 2741.00
- Audit Log Restaurant cash 2 · Kabir Khan Orcharddesk · Orcharddesk · 2765.00
- Audit Log Restaurant cash 3 · Nusrat Rahman Orcharddesk · Orcharddesk · 2789.00
- Audit Log Restaurant cash 4 · Tariq Khan Orcharddesk · Orcharddesk · 2813.00

### Crew · Karachi

Table `b0141_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Audit Log Restaurant crew 1 · Amina Rahman Orcharddesk · Orcharddesk · 2752.00
- Audit Log Restaurant crew 2 · Yusuf Khan Orcharddesk · Orcharddesk · 2776.00
- Audit Log Restaurant crew 3 · Noor Rahman Orcharddesk · Orcharddesk · 2800.00
- Audit Log Restaurant crew 4 · Farid Khan Orcharddesk · Orcharddesk · 2824.00

### Suppliers · Audit Log Restaurant

Table `b0141_supply`.

- **Supplier** (`supplier_name`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Audit Log Restaurant supply 1 · Hana Rahman Orcharddesk · Orcharddesk · 2763.00
- Audit Log Restaurant supply 2 · Imran Khan Orcharddesk · Orcharddesk · 2787.00
- Audit Log Restaurant supply 3 · Sadia Rahman Orcharddesk · Orcharddesk · 2811.00
- Audit Log Restaurant supply 4 · Rahim Khan Orcharddesk · Orcharddesk · 2835.00

### Diary · Orcharddesk

Table `b0141_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Audit Log Restaurant diary 1 · Lamia Rahman Orcharddesk · Orcharddesk · 2774.00
- Audit Log Restaurant diary 2 · Kabir Khan Orcharddesk · Orcharddesk · 2798.00
- Audit Log Restaurant diary 3 · Nusrat Rahman Orcharddesk · Orcharddesk · 2822.00
- Audit Log Restaurant diary 4 · Tariq Khan Orcharddesk · Orcharddesk · 2846.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orcharddesk Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Orcharddesk | manager@audit-log-restaurant.test | password | Money, crew, and suppliers |
| Yusuf Khan Orcharddesk | staff@audit-log-restaurant.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Audit Log Restaurant**. The first sample already there is “Audit Log Restaurant record 1 · Amina Rahman Orcharddesk · Orcharddesk”.
3. The lead checks **Money · Orcharddesk** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Audit Log Restaurant**.
5. The day closes with a line on **Diary · Orcharddesk**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orcharddesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orcharddesk uses it for the desk assistant: draft a reply, summarize **Diary · Orcharddesk**, or turn a restaurant note into a customer message in the language of Pakistan.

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

Orcharddesk uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `ORCH-0141`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Audit Log Restaurant stay readable in the local script. A post, a knowledge article, or a record title from **Audit Log Restaurant** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orcharddesk in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

