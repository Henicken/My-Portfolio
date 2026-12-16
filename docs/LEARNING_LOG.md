# Learning Log

This log records concepts discussed, questions, and later practice. A concept is not marked as understood until Henok explains it or applies it and we review that work together.

## Planning session — 2026-11-30

### Decisions recorded

- The site has seven separate PHP pages and shared header, navigation, and footer components.
- The Home page introduces Henok and highlights projects before the About preview.
- The Blog page contains manually maintained articles on the same page.
- The contact workflow validates required visitor input in PHP and stores valid messages in a local database.
- The visitor can switch themes; the selected theme will be remembered in browser `localStorage`.

### Concepts discussed, not yet checked for understanding

- A browser requests a page from the server; PHP can include shared components before returning HTML.
- PHP validates submitted form values before database storage.
- A prepared statement separates SQL structure from submitted values.
- A database stores contact messages for inspection through phpMyAdmin.

### Environment and implementation status

- XAMPP has not been installed. No software or system settings were changed.
- The workspace did not have PHP or MySQL commands available on PATH during the read-only check.
- No application implementation or Git setup has begun.
- Understanding of the concepts above has not yet been assessed; none are marked mastered.

### Next learning checkpoints

- Before frontend work, review how one page includes shared PHP components and how navigation links connect the seven pages.
- During the contact feature, have Henok trace a form submission from the browser through validation to database storage.
- Review the code together and ask Henok to explain the decisions before marking concepts as learned.

## Day 4 — HTML foundations — 2026-11-30

### Practised

- Basic document structure: doctype, English-language `html`, `head`, metadata, `title`, and `body`.
- Headings and paragraphs: the name as the page-level `h1`, section titles as `h2`, and supporting text in paragraphs.
- Links with relative `href` paths to the planned pages.
- An image with a `src` path and descriptive `alt` text for the real portrait.
- Semantic regions: `header`, `nav`, `main`, `section`, and `footer`.
- Organized the homepage draft in the approved order: hero, Featured Projects, About, Skills, Experience, Blog, and footer.

### Review notes

- Henok explained that alternative text helps assistive technology and can describe an image if it does not load.
- We clarified that HTML does not strictly prohibit multiple `h1` elements; using one clear page-level `h1` is the convention chosen for this project. Understanding of that distinction has not yet been checked.
- The project page links and image path point to files that will be added later.
- Henok reports that he created the HTML homepage in `public/index.html` and successfully tested it in a browser.
- No personal achievements, skills, or biography were invented.

### Next step

- Confirm the draft is saved in `public/index.html` and preview the unstyled page in a browser. Continue with HTML structure only; CSS and website functionality remain for later steps.

## Day 5 - PHP basics - 2026-12-01

### Practised

- PHP executes on the server; the browser receives the resulting HTML.
- PHP opening and closing tags, variables, and `echo` statements.
- Mixing PHP with HTML markup.
- Using `require` with `__DIR__` to load shared header and footer components.
- Running the project locally with XAMPP and Apache.
- Confirmed the shared navigation and footer appear at `http://localhost/enoch/`.

### Review notes

- Henok wrote and tested the PHP exercises and component includes himself.
- Apache maps the local `/enoch/` URL to the project's `public` directory.
- Day 5 objectives are complete; no application code was changed by the mentor.

## Day 6 - CSS foundations and styling - 2026-12-02

### Practised and applied

- Practised CSS selectors and specificity.
- Learned and applied the CSS box model, Flexbox, and Grid.
- Applied the approved colors, typography, and spacing.
- Styled the header, hero section, buttons, and Featured Projects cards.
- Added responsive CSS rules for the hero and project cards.

### Remaining work

- Test the project cards at mobile widths.
- Add Henok's real profile photo and review its crop.
- Replace placeholders with Henok's actual content.
- Continue styling the remaining pages.
- Implement the theme switch later, according to the roadmap.

## Day 7 - Page development and reusable layouts - 2026-12-02

### Completed

- Tested the homepage at mobile widths; the hero and Featured Projects cards stacked vertically without overlap or horizontal scrolling.
- Built the About page with placeholder sections for background, education, interests, and goals.
- Built the Skills page with placeholder lists for technical skills and tools, without invented proficiency levels.
- Reused the shared PHP header and footer with `require` on both pages and confirmed they rendered without errors.
- Applied the shared stylesheet and learned how shared CSS keeps colors, typography, and spacing consistent across pages.
- Practised how reusable PHP components and CSS reduce repeated code.

### Remaining work

- Add Henok's real profile photo.
- Replace personal-content placeholders with Henok's actual content.
- Build the Projects, Experience, Blog, and Contact pages.
- Implement the theme switch on Day 8.

## Day 8 - Frontend development and responsive review - 2026-12-03

### Completed

- Created all seven PHP pages: Home, About, Skills, Projects, Experience, Blog, and Contact.
- Reused the shared PHP header and footer components across the pages.
- Applied consistent styling across the site.
- Implemented light and dark themes with the approved colors.
- Saved the visitor's theme preference in `localStorage` and confirmed theme switching works across all pages.
- Checked the responsive layouts. Henok confirmed the tested page layouts fit at desktop, tablet, and mobile sizes.

### Remaining Phase 3 requirements

- Add Henok's real profile photograph and review its crop.
- Replace personal-content placeholders with information supplied by Henok.
- Complete the visual review of all seven pages after the real photograph and available personal content have been added.

Phase 3 is not complete. Do not begin Phase 4 until the remaining frontend requirements are addressed and Henok has reviewed the finished site.

