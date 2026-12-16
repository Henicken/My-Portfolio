<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<header>
      <p>ENOCH.COM</p>
      <div class="header-controls">
        <nav>
          <a href="index.php" <?php if ($currentPage === 'index.php') echo 'aria-current="page"'; ?>>Home</a>
          <a href="about.php" <?php if ($currentPage === 'about.php') echo 'aria-current="page"'; ?>>About</a>
          <a href="skills.php" <?php if ($currentPage === 'skills.php') echo 'aria-current="page"'; ?>>Skills</a>
          <a href="projects.php" <?php if ($currentPage === 'projects.php') echo 'aria-current="page"'; ?>>Projects</a>
          <a href="experience.php" <?php if ($currentPage === 'experience.php') echo 'aria-current="page"'; ?>>Experience</a>
          <a href="blog.php" <?php if ($currentPage === 'blog.php') echo 'aria-current="page"'; ?>>Blog</a>
          <a href="contact.php" <?php if ($currentPage === 'contact.php') echo 'aria-current="page"'; ?>>Contact</a>
        </nav>
        <button
          type="button"
          id="theme-toggle"
          aria-label="Switch to dark mode"
          title="Switch to dark mode"
        >
          <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4"></circle>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path>
          </svg>
          <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19.2 15.4A8.3 8.3 0 0 1 8.6 4.8a8.3 8.3 0 1 0 10.6 10.6Z" fill="currentColor" stroke="none"></path>
            <path d="M17 3v4M15 5h4M21 9v3M19.5 10.5h3"></path>
          </svg>
        </button>
      </div>
    </header>
