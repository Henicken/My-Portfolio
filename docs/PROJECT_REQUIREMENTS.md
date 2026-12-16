# Project Requirements

## Project identity

- **Personal name:** Henok Mulugeta
- **Website brand:** ENOCH.COM
- **Professional title:** Software Engineering Student
- **Project type:** Personal portfolio for a university web design assignment
- **Planned repository:** `enoch-portfolio`, to be initialized separately inside the existing My Portfolio folder during the Git stage

Henok will provide the profile photograph, biography, skill list, project descriptions, experience details, social links, and blog content during the appropriate development stages. The project must not invent achievements, experience, or skill levels.

## Functional requirements

### Pages and navigation

The site will contain seven separate PHP pages:

1. **Home** — name, professional title, a short personal introduction, a real profile photograph, and Explore Projects and Contact Me actions. Featured Projects follows the hero immediately. The page then has concise About, Skills, Experience, and Blog previews with links to the full pages, followed by the footer.
2. **About** — background, education, interests, and goals.
3. **Skills** — manually maintained skills and tools, without invented proficiency levels.
4. **Projects** — project descriptions and information, including FixForward and Drum Machine.
5. **Experience** — education, achievements, activities, and relevant experience supplied by Henok.
6. **Blog** — multiple manually maintained articles, readable directly on this page. No CMS or separate PHP article pages.
7. **Contact** — a form requiring name, email, subject, and message.

Shared navigation must let visitors move among the pages. Shared header, navigation, and footer components should keep the page shell consistent.

### Theme and responsive behavior

- Provide light and dark themes and a visitor-operated switch.
- Use light mode as the default and remember the visitor's selected theme using `localStorage`.
- Match the approved color values:
  - Light: background `#FFFFFF`, surface `#F3F4F6`, text `#1F2937`, accent `#3B82F6`.
  - Dark: background `#0B1120`, surface `#111827`, text `#F9FAFB`, accent `#3B82F6`.
- Support desktop, tablet, and mobile layouts.
- On desktop, the home hero uses two columns, with text and actions beside a rounded-rectangle profile photograph. On mobile, the hero stacks vertically.
- Featured Projects immediately follows the hero. Project cards and page previews reflow into a single column on narrow screens.

### Contact processing and storage

- PHP performs server-side validation of all four required fields.
- Store valid submissions in a local database named `enoch_portfolio` and table named `contact_messages`.
- Show appropriate success or error feedback to the visitor.
- Henok inspects stored messages through phpMyAdmin.
- Do not send email notifications or provide an admin dashboard in the initial version.

The approved table design is:

| Field | Type and constraints |
|---|---|
| `id` | `INT UNSIGNED`, auto-increment, primary key |
| `name` | `VARCHAR(100)`, required |
| `email` | `VARCHAR(254)`, required |
| `subject` | `VARCHAR(150)`, required |
| `message` | `TEXT`, required |
| `created_at` | `TIMESTAMP`, defaults to the current time |

### Security requirements

- Keep database credentials outside the public directory and exclude local credentials from Git.
- Use prepared statements for database operations.
- Escape submitted content when displaying it.
- Include basic contact-form spam protection. The specific method will be selected before implementation.
- Never expose credentials or sensitive configuration in browser responses.

## Non-functional requirements

- Use HTML5, CSS3, vanilla JavaScript, PHP, and MySQL-compatible SQL only; no frameworks.
- Keep the design clean, professional, minimalist, and blue-accented.
- Use semantic page structure, readable text, clear form labels, keyboard-accessible controls, and visible feedback.
- Keep project and blog content manually maintained in the site files.
- Keep the implementation appropriate for a university assignment and the approved 14-day plan.

## Out of scope for the initial version

- Admin dashboard, user registration, or login
- CMS or database-managed blog/project editing
- Email delivery or external email services
- External APIs, search or recommendation features
- Frameworks such as React, Laravel, Bootstrap, or Tailwind
- Live deployment until separately planned

## Acceptance criteria

The project is ready for presentation when the seven pages and their navigation work; the approved themes, theme persistence, and responsive layouts work; the visitor can submit a valid contact message and see clear feedback; invalid submissions are rejected server-side; and saved messages are visible in phpMyAdmin. The presentation should explain the architecture and code in Henok's own words.
