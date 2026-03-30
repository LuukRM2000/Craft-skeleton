# Craft base

Craft CMS basic setup. The following plug-ins are installed by default.

-   Redactor
-   SEOMatic
-   Craft Vite
-   Linkfield

Install Blitz for intelligent static page caching for lightning-fast sites.

Update Craft and plugins before starting the project.

Both local, staging and production environments run through Docker which is managed by Docker Compose.

## Setup Craft

Requires MySQL 8.0.

1. Download database from Craft base and import it in new project database
2. Prepare your .env files: `cp .env.example .env`
3. Configure `APP_URL`, `VIRTUAL_HOST`, `DB_*` configuration to your preferences
4. Create and start Docker containers (php, queue, nginx): `docker compose up` or `dc up`
5. Install vendors: `dcomposer install`
5. Generate secrets: `docker compose exec php php craft setup/security-key` or `dcraft setup/security-key`
6. Generate App ID: `docker compose exec php php craft setup/app-id` or `dcraft setup/app-id`
7. Apply project config: `docker compose exec php php craft project-config/apply` or `dcraft project-config/apply`
8. Update Craft and plugins at start of project: `docker compose exec php craft update all` or `dcraft update all`

Setup `MAIL_*` to your liking, Mailtrap is often preferred for local development.

## Start development

1. Npm i
2. Npm run dev

## Tailwind config
Check the design system of the project. Edit the colors, font sizes and spacing.
That will generate the classes needed for the project.

## Craft CMS Section Color Legend

Use this color legend to identify and organize different sections within the Craft CMS structure:

| Section / Type                            | Color   | Description                                                                 |
|-------------------------------------------|---------|-----------------------------------------------------------------------------|
| **Homepage**                              | 🔴 Red   | Main landing page. Hero, intro content, high-level navigation.             |
| **News / Blog / Vacancies / Other pages** | 🔵 Blue  | Content-heavy, frequently updated sections (articles, press, jobs).        |
| **Single pages** *(e.g. About, Contact)*  | ⚪ White / Light Gray | Informational pages, rarely changed.                                |
| **Modules / Components / Elements**       | 🟢 Green | Reusable content blocks (testimonials, sliders, callouts, etc).            |
| **Category Groups**                       | 🟡 Yellow | Used for tagging and content filtering.                                    |
| **Globals** *(e.g. Footer, SEO, Contact)* | 🟣 Purple | Site-wide settings and content.                                            |
| **Assets**                                | 🟤 Brown  | Uploaded media files (images, docs, videos).                               |
| **Users / Authors**                       | ⚫ Black | CMS users, roles, authorship data.                                         |
| **Commerce** *(Products, Orders)*         | 🟠 Orange | Craft Commerce specific: shop, orders, products, etc.                      |

> 🔍 This legend can be used for internal documentation, visual UI keys, or content modeling maps.

## 🧼 CMS Hygiene & Field Guidelines

To keep the Craft CMS structure clean, scalable, and maintainable:

- **Reuse fields** whenever possible. Don’t create duplicates.
- **Use global, descriptive field names**, e.g. `heading`, `content`, `image`, etc.
- If a reused field is context-specific, **adjust the field label** at the layout level to reflect its role (e.g. “Intro text” instead of “textBlock”).
- **Avoid cluttering the UI** by using **conditionals** for fields that only apply to specific entry types or toggle states.
- Group fields logically into tabs (e.g. Content, Settings, SEO).
- Clean up unused fields, entry types, and categories periodically. Treat it like pruning — less is more.
