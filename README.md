# Henok Mulugeta — Personal Portfolio

**Website brand:** ENOCH.COM  
**Professional title:** Software Engineering Student  
**Planned GitHub repository:** `enoch-portfolio`

## Purpose

This is a university web design project and personal portfolio. It will introduce Henok, present skills and projects, share manually maintained blog articles, and provide a contact form.

The project is in the planning and design documentation stage. Application pages, styles, scripts, PHP processing, and database files have not been implemented.

## Approved technology stack

- HTML5 for page structure
- CSS3 for visual design and responsive layouts
- Vanilla JavaScript for browser interactions, including the theme switch
- PHP for shared page components and contact form processing
- MySQL-compatible SQL for local contact message storage

No frontend or backend framework is planned.

## Approved site scope

The site will have seven PHP pages: Home, About, Skills, Projects, Experience, Blog, and Contact. The Blog page will contain manually maintained articles; it will not use a CMS or separate PHP article pages.

Contact submissions will require a name, email, subject, and message. PHP will validate submissions and save valid messages in the local `enoch_portfolio` database, in the `contact_messages` table. Visitors will receive success or error feedback. Henok will inspect saved messages using phpMyAdmin. Email notifications and an admin dashboard are out of scope for the initial version.

## Visual direction

The design is minimalist, uses a blue accent, and supports light and dark themes. Light mode is the default. Visitors can switch themes, and their choice will be remembered using browser `localStorage`.

| Color | Light theme | Dark theme |
|---|---|---|
| Background | `#FFFFFF` | `#0B1120` |
| Surface | `#F3F4F6` | `#111827` |
| Text | `#1F2937` | `#F9FAFB` |
| Accent | `#3B82F6` | `#3B82F6` |

## Repository and local environment

The existing **My Portfolio** folder is the project root. A separate Git repository named `enoch-portfolio` will be initialized here during the Git learning stage; it has not been initialized yet.

XAMPP has not been installed. XAMPP's MariaDB compatibility with the university's MySQL requirements must be confirmed before installation and backend development. No software or system settings have been changed.

## Documentation

- [Project requirements](docs/PROJECT_REQUIREMENTS.md)
- [Development roadmap](docs/DEVELOPMENT_ROADMAP.md)
- [Learning log](docs/LEARNING_LOG.md)
- [Technical decisions](docs/TECHNICAL_DECISIONS.md)
