<?php

declare(strict_types=1);

require __DIR__ . '/auth_guard.php';

if (current_user() !== null) {
    header('Location: admin.php', true, 302);
    exit;
}

$error = '';
$email = '';
$attempts = isset($_SESSION['login_attempts']) && is_array($_SESSION['login_attempts'])
    ? array_values(array_filter($_SESSION['login_attempts'], static function ($timestamp): bool {
        return is_int($timestamp) && $timestamp >= time() - 900;
    }))
    : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = $_POST['password'] ?? null;
    $token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;

    if (!auth_require_csrf($token)) {
        http_response_code(403);
        $error = 'This sign-in form has expired. Refresh the page and try again.';
    } elseif (count($attempts) >= 5) {
        http_response_code(429);
        $error = 'Too many sign-in attempts. Wait 15 minutes and try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 150
        || !is_string($password)
        || $password === ''
        || strlen($password) > 255) {
        http_response_code(422);
        $error = 'Enter a valid email address and password.';
    } else {
        $statement = $authPdo->prepare(
            'SELECT id, full_name, email, password_hash
             FROM admin_users
             WHERE email = :email AND is_active = 1
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $admin = $statement->fetch();

        if ($admin === false || !password_verify($password, $admin['password_hash'])) {
            $attempts[] = time();
            $_SESSION['login_attempts'] = $attempts;
            http_response_code(401);
            $error = 'The email or password is incorrect.';
        } else {
            $authPdo->beginTransaction();
            try {
                $update = $authPdo->prepare(
                    'UPDATE admin_users
                     SET last_login_at = CURRENT_TIMESTAMP, password_hash = :password_hash
                     WHERE id = :id AND is_active = 1'
                );
                $update->execute([
                    'id' => (int) $admin['id'],
                    'password_hash' => password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)
                        ? password_hash($password, PASSWORD_DEFAULT)
                        : $admin['password_hash'],
                ]);
                $activeCheck = $authPdo->prepare(
                    'SELECT id FROM admin_users WHERE id = :id AND is_active = 1'
                );
                $activeCheck->execute(['id' => (int) $admin['id']]);
                if ($activeCheck->fetchColumn() === false) {
                    throw new RuntimeException('The account is no longer active.');
                }
                $authPdo->commit();
            } catch (Throwable $exception) {
                if ($authPdo->inTransaction()) {
                    $authPdo->rollBack();
                }
                error_log('Coregrazer admin sign-in update failed: ' . $exception->getMessage());
                http_response_code(500);
                $error = 'We could not complete sign-in. Please try again.';
            }

            if ($error === '') {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $admin['id'];
                $_SESSION['login_attempts'] = [];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: admin.php', true, 303);
                exit;
            }
        }
    }
}

$csrfToken = auth_csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101a35">
  <meta name="robots" content="noindex, nofollow">
  <title>Team Sign In | Coregrazer Technologies</title>
  <style>
    :root { color-scheme: light; --ink: #17213a; --muted: #64708a; --navy: #101a35; --blue: #3058e8; --paper: #f5f7fb; --line: #e4e8f0; --red: #a13737; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    * { box-sizing: border-box; }
    body { display: grid; min-height: 100vh; margin: 0; place-items: center; padding: 22px; background: radial-gradient(circle at 50% 0, #e7edff, transparent 55%), var(--paper); color: var(--ink); }
    a { color: inherit; text-decoration: none; }
    .login-card { width: min(430px, 100%); border: 1px solid var(--line); border-radius: 22px; padding: clamp(23px, 6vw, 34px); background: #fff; box-shadow: 0 20px 65px rgba(22, 38, 82, .1); }
    .brand { display: flex; align-items: center; gap: 11px; margin-bottom: 34px; font-size: 1rem; font-weight: 850; letter-spacing: -.03em; }
    .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 13px; background: var(--blue); color: #fff; }
    .brand small { display: block; margin-top: 2px; color: var(--muted); font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .eyebrow { margin: 0 0 8px; color: var(--blue); font-size: .7rem; font-weight: 850; letter-spacing: .14em; text-transform: uppercase; }
    h1 { margin: 0; font-size: clamp(1.8rem, 8vw, 2.2rem); line-height: 1.08; letter-spacing: -.055em; }
    .intro { margin: 10px 0 24px; color: var(--muted); font-size: .88rem; line-height: 1.55; }
    .field { display: grid; gap: 7px; margin: 15px 0; }
    label { color: #39445f; font-size: .78rem; font-weight: 750; }
    input { width: 100%; min-height: 49px; border: 1px solid #dfe3ed; border-radius: 11px; padding: 11px 13px; background: #fff; color: var(--ink); font: inherit; font-size: .9rem; }
    input:focus { border-color: #8eabf5; box-shadow: 0 0 0 3px rgba(37,99,235,.1); outline: none; }
    button { width: 100%; min-height: 48px; margin-top: 7px; border: 0; border-radius: 11px; background: var(--blue); color: white; font: inherit; font-size: .88rem; font-weight: 800; cursor: pointer; }
    button:hover { background: #2445c7; }
    .error { margin: 13px 0 0; color: var(--red); font-size: .82rem; line-height: 1.45; }
    .back { display: block; margin-top: 23px; color: var(--muted); font-size: .78rem; text-align: center; }
    .back:hover { color: var(--blue); }
    :focus-visible { outline: 3px solid #9aabfa; outline-offset: 3px; }
  </style>
</head>
<body>
  <main class="login-card">
    <a class="brand" href="networking.php"><span class="brand-mark" aria-hidden="true">C</span><span>Coregrazer<small>Technologies</small></span></a>
    <p class="eyebrow">Team access</p>
    <h1>Welcome back.</h1>
    <p class="intro">Sign in to securely review customer requests and product orders.</p>
    <form method="post" action="login.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <div class="field"><label for="email">Work email</label><input id="email" name="email" type="email" autocomplete="username" maxlength="150" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required></div>
      <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" maxlength="255" required></div>
      <button type="submit">Sign in</button>
      <?php if ($error !== ''): ?><p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    </form>
    <a class="back" href="networking.php">← Back to the website</a>
  </main>
</body>
</html>
