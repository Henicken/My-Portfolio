<?php

// 1. SESSION CONFIGURATION
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

// 2. GENERATE CSRF TOKEN
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 3. INITIAL VARIABLES
$errors = [];
$successMessage = '';
$name = '';
$email = '';
$subject = '';
$message = '';

// 4. PROCESS FORM SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';
    $honeypot = $_POST['website'] ?? '';

    // 5. CSRF PROTECTION
    if (!is_string($csrfToken) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $errors[] = 'Invalid form submission. Please refresh the page and try again.';
    }

    // 6. BASIC SPAM PROTECTION
    if (!is_string($honeypot) || trim($honeypot) !== '') {
        $errors[] = 'Your submission could not be processed.';
    }

    // 7. SERVER-SIDE VALIDATION
    if ($name === '') {
        $errors[] = 'Name is required.';
    } elseif (mb_strlen($name, 'UTF-8') > 100) {
        $errors[] = 'Name must not exceed 100 characters.';
   }

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($subject === '') {
        $errors[] = 'Subject is required.';
    } elseif (mb_strlen($subject, 'UTF-8') > 150) {
        $errors[] = 'Subject must not exceed 150 characters.';
    }

    if ($message === '') {
        $errors[] = 'Message is required.';
    } elseif (mb_strlen($message, 'UTF-8') > 20000) {
        $errors[] = 'Message is too long. Please shorten it.';
    }

    // 8. INSERT INTO DATABASE
    if (empty($errors)) {
        try {
            require __DIR__ . '/../config/database.php';

            $sql = 'INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message,
            ]);

            // 9. SUCCESSFUL SUBMISSION
            $_SESSION['contact_success'] = 'Your message has been sent successfully. Thank you for contacting me!';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header('Location: contact.php');
            exit;
        } catch (PDOException $e) {
            error_log('Contact form database error: ' . $e->getMessage());
            $errors[] = 'We could not send your message right now. Please try again later.';
        }
    }
}

// 10. DISPLAY SUCCESS MESSAGE
if (isset($_SESSION['contact_success'])) {
    $successMessage = $_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}

// 11. OUTPUT ESCAPING FUNCTION
function escapeOutput(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | ENOCH.COM</title>
    <link rel="stylesheet" href="assets/css/style.css?v=8">
</head>

<body class="contact-page">
    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main>
        <h1>Contact</h1>

        <!-- SUCCESS MESSAGE -->
        <?php if ($successMessage !== ''): ?>
            <div class="form-success" role="status">
                <?= escapeOutput($successMessage); ?>
            </div>
        <?php endif; ?>

        <!-- ERROR MESSAGES -->
        <?php if (!empty($errors)): ?>
            <div class="form-errors" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= escapeOutput($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- CONTACT FORM -->
        <form action="" method="post" class="contact-form">
            <!-- CSRF TOKEN -->
            <input type="hidden" name="csrf_token" value="<?= escapeOutput($_SESSION['csrf_token']); ?>">

            <!-- HONEYPOT SPAM FIELD -->
            <div aria-hidden="true" style="position: absolute; left: -10000px;">
                <label for="website">Leave this field empty</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="new-password">
            </div>

            <div class="form-field">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" maxlength="100" value="<?= escapeOutput($name); ?>" autocomplete="name" required>
            </div>

            <div class="form-field">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" maxlength="254" value="<?= escapeOutput($email); ?>" autocomplete="email" required>
            </div>

            <div class="form-field">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" maxlength="150" value="<?= escapeOutput($subject); ?>" required>
            </div>

            <div class="form-field">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="6" maxlength="20000" required><?= escapeOutput($message); ?></textarea>
            </div>

            <button type="submit">Send Message</button>
        </form>
    </main>

    <?php require __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | ENOCH.COM</title>
    <link rel="stylesheet" href="assets/css/style.css?v=8">
</head>
<body class="contact-page">
    
    <main>
       <h1>Contact</h1>

       <form action="" method="post" class="contact-form">
           <div class="form-field">
              <label for="name">Name:</label>
              <input type="text" id="name" name="name" required>
           </div>

           <div class="form-field">
              <label for="email">Email:</label>
              <input type="email" id="email" name="email" required>
           </div>

           <div class="form-field">
              <label for="subject">Subject:</label>
              <input type="text" id="subject" name="subject" required>
           </div>

           <div class="form-field">
              <label for="message">Message:</label>
              <textarea id="message" name="message" rows="6" required></textarea>
           </div>

           <button type="submit">Send Message</button>
          
       </form>
    </main>
  
</body>
</html>
 -->