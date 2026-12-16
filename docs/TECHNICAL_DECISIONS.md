# Technical Decisions

This record distinguishes approved choices from items still to confirm. It will be updated as decisions are made; it does not claim that Henok understands a topic without checking with him.

## Approved decisions

| Area | Decision | Reason |
|---|---|---|
| Identity | Personal name is Henok Mulugeta; site brand is ENOCH.COM; title is Software Engineering Student. | Keep personal identity separate from the website brand. |
| Project location | Use the existing My Portfolio folder directly as the project root. | Keep the requested project in the currently open folder. |
| GitHub | Planned repository name is `enoch-portfolio`; initialize a separate repository inside My Portfolio at the Git stage. | Keep this project independent from other projects and let Henok participate in Git setup. |
| Architecture | Seven PHP pages: Home, About, Skills, Projects, Experience, Blog, Contact. | Learn page organization while keeping the assignment scope manageable. |
| Shared layout | Reuse PHP components for the header, navigation, and footer. | Avoid repeating common page structure. |
| Content | Manually maintain projects and multiple blog articles. Blog articles are read on the Blog page; no CMS or extra PHP article pages. | Keep content simple and avoid a CMS. |
| Frontend stack | HTML5, CSS3, and vanilla JavaScript. | Use the approved technologies without frontend frameworks. |
| Backend stack | PHP and MySQL-compatible SQL. | Meet the assignment requirements with server-side form handling and database storage. |
| Homepage order | Hero, Featured Projects, About preview, Skills/Experience/Blog previews, Footer. | Showcase projects immediately after the hero while keeping previews concise. |
| Photo | Use Henok's real photograph with a rounded-rectangle crop. | The real asset will be supplied by Henok; do not fabricate a personal photo. |
| Color palette | Light: `#FFFFFF`, `#F3F4F6`, `#1F2937`, `#3B82F6`. Dark: `#0B1120`, `#111827`, `#F9FAFB`, `#3B82F6`. | Use the exact approved background, surface, text, and accent colors. |
| Theme | Default to light; allow switching and remember the selected theme in `localStorage`. | Preserve the visitor's choice across visits. |
| Contact data | Database `enoch_portfolio`; table `contact_messages` with `id`, `name`, `email`, `subject`, `message`, `created_at` and the approved types. | Store only the required contact submissions for phpMyAdmin inspection. |
| Contact behavior | Require name, email, subject, and message; validate server-side; use prepared statements; show success or error feedback. | Reject invalid input and safely store valid messages. |
| Security | Keep credentials outside the public directory and out of Git; escape displayed submitted content; include basic spam protection; never expose secrets in responses. | Protect credentials and reduce common form risks. |
| Local database inspection | Use phpMyAdmin to inspect stored messages. | No admin dashboard is needed. |
| Scope | No email service, admin dashboard, authentication, CMS, external API, or framework in the initial version. | Keep the university project focused. |
| Learning process | Henok writes most code; implementation is taught and reviewed step by step. | Make learning and the ability to explain the project central goals. |

## Proposed project layout

The project root is the existing `My Portfolio` folder. The planned `public/` directory will be the Apache document root. Shared PHP components and local database configuration will live outside `public/`. The proposed documentation and page tree is recorded in the project README and requirements document. Only planning documents are being created at this stage; application folders and files will wait for the relevant phase.

Local database credentials will use a local configuration file excluded by `.gitignore`; a non-secret example configuration may be committed. No credential file is being created now.

## Open decisions and prerequisites

| Item | Status / next step |
|---|---|
| MariaDB vs. university MySQL requirement | Confirm with the university before installing XAMPP or beginning backend work. XAMPP packages MariaDB; compatibility with basic MySQL coursework does not guarantee acceptance where a specific product/version is required. |
| XAMPP setup | Not installed. Installation and system changes require Henok's permission and will be a guided setup task. |
| Spam-protection method | Requirement is approved; choose a simple method together before implementation. No external service is planned. |
| Database access library | Prepared statements are required. PDO is a possible option, but the specific PHP database API will be explained and confirmed before backend implementation. |
| Theme secondary colors | Main palette is fixed. Supporting muted-text and border shades will be chosen for readable contrast during CSS work. |
| Theme first-visit behavior | Light is the approved default. If the visitor has no saved preference, use light; a saved `localStorage` choice takes precedence. |
| Personal content and assets | Henok will supply the photo, bio, skills, project details, experience, social links, and blog articles during the appropriate stages. |

## Deferred decisions

- Exact implementation details and markup will be decided and taught during the relevant development phase.
- Git commands and repository setup will be explained and performed from the My Portfolio folder during the Git stage. No Git repository has been initialized yet.
- Hosting, domain configuration, and public deployment are not part of the current approved implementation scope.
