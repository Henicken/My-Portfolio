<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | ENOCH.COM</title>
    <link rel="stylesheet" href="assets/css/style.css?v=8">
</head>
<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    
<main>
    <h1>My Projects</h1>
    <p class="projects-intro">
        A collection of projects I've built while learning,
        experimenting, and exploring software development.
    </p>

    <div class="project-grid">

        <!-- FixForward -->
        <article class="project-card">
            <img src="assets/images/fixforward.png"
                 alt="FixForward project preview">

            <h2>FixForward</h2>

            <p>
                A community problem-reporting platform designed
                to connect citizens with responsible organizations
                and improve how public issues are reported and addressed.
            </p>

            <h3>Project Objective</h3>
            <p>
                To make community problem reporting more organized
                and help responsible organizations respond to issues.
            </p>

            <h3>Technologies Used</h3>
            <p class="project-technologies">
                React · TypeScript · Node.js · Express · PostgreSQL · Prisma
            </p>

            <p class="project-status">Currently in development</p>

            <a
                href="https://drive.google.com/file/d/1m5Cil8xhRmW6d49ZKOMXW4uzfyowo8w-/view?usp=drive_link"
                target="_blank"
                rel="live demo"
                class="project-link live-demo-link"
              >
               Watch Demo
              </a>
              <a href="https://github.com/Henicken/FixForward"
                class="project-link project-link--github"
                target="_blank"
                rel="github repository">
                GitHub Repository
              </a>
        </article>

        <!-- Little Taco Shop -->
        <article class="project-card">
            <img src="assets/images/little-taco-shop-preview.png"
                 alt="Little Taco Shop project preview">

            <h2>Little Taco Shop</h2>

            <p>
                A responsive multi-page restaurant website
                presenting a welcoming fictional taco shop.
            </p>

            <h3>Project Objective</h3>
            <p>
                To practise semantic HTML, website navigation,
                responsive layouts, forms, and CSS styling.
            </p>

            <h3>Technologies Used</h3>
            <p class="project-technologies">HTML · CSS</p>

            <a href="https://henicken.github.io/Little-Taco-Shop/"
                class="project-link project-link--live"
                target="_blank"
                rel="live show">
                Live Project
              </a>

              <a href="https://github.com/Henicken/Little-Taco-Shop"
                class="project-link project-link--github"  
                target="_blank"
                rel="github repository">
                 GitHub Repository
              </a>
        </article>

        <!-- Games -->
        <article class="project-card">
              <img
                src="assets/images/games-preview.png"
                alt="Games project preview"
               />
            <h2>Games</h2>

            <p>
                A collection of two interactive web applications:
                an Ethiopian men's national football team dashboard
                and a browser-based Rock, Paper, Scissors game.
            </p>

            <h3>Project Objective</h3>
            <p>
                To practise JavaScript logic, user interactions,
                and building interactive browser applications.
            </p>

            <h3>Technologies Used</h3>
            <p class="project-technologies">HTML · CSS · JavaScript</p>

            <a href="https://henicken.github.io/Games/"
                class="project-link project-link--live"
                target="_blank"
                rel="live show">
                Live Projects
            </a>

            <a href="https://github.com/Henicken/Games"
                class="project-link project-link--github"  
                target="_blank"
                rel="github repository">
                 GitHub Repository
            </a>
        </article>

        <!-- Markdown Studio -->
        <article class="project-card">
            <h2>Markdown Studio</h2>

            <p>
                A lightweight web application that converts
                Markdown content into HTML.
            </p>

            <h3>Project Objective</h3>
            <p>
                To simplify the process of transforming
                Markdown text into HTML.
            </p>

            <h3>Technologies Used</h3>
            <p class="project-technologies">
                HTML · CSS · JavaScript
            </p>
            <a href="https://henicken.github.io/Markdown-Studio/"
                class="project-link project-link--live"
                target="_blank"
                rel="live show">
                Live Project
            </a>

            <a href="https://github.com/Henicken/Markdown-Studio"
                class="project-link project-link--github"  
                target="_blank"
                rel="github repository">
                GitHub Repository
            </a>
        </article>

        <!-- Drum Machine -->
        <article class="project-card">
            <img src="assets/images/drumMachine.png"
                 alt="Drum Machine project preview">

            <h2>Drum Machine</h2>

            <p>
                An interactive web application with nine sound pads.
                Users can play sounds using mouse clicks or assigned
                keyboard keys, with the active sound displayed on screen.
            </p>

            <h3>Project Objective</h3>
            <p>
                To practise JavaScript event handling, keyboard
                interactions, and dynamic interface updates.
            </p>

            <h3>Technologies Used</h3>
            <p class="project-technologies">
                HTML · CSS · JavaScript
            </p>

            <a href=" https://henicken.github.io/Drum-Machine/"
               class="project-link project-link--live"
               target="_blank"
               rel="live show">
                Live Project
             </a>

             <a href="https://github.com/Henicken/Drum-Machine"
               class="project-link project-link--github"
               target="_blank"
               rel="github repository">
                GitHub Repository
             </a>
        </article>

    </div>
</main>

    <?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
