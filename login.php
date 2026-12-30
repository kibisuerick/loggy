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
        $error = 'This sign-in page has expired. Refresh it and try again.';
    } elseif (count($attempts) >= 5) {
        http_response_code(429);
        $error = 'There have been several sign-in attempts. Please wait 15 minutes, then try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 150
        || !is_string($password)
        || $password === ''
        || strlen($password) > 255) {
        http_response_code(422);
        $error = 'Enter a valid work email and password.';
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
            $error = 'We could not sign you in with those details. Check your email and password, then try again.';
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
                $error = 'We could not finish signing you in. Please try again in a moment.';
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
$notice = isset($_GET['logged_out']) && is_string($_GET['logged_out']) && $_GET['logged_out'] === '1'
    ? 'You are signed out. See you next time.'
    : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101a35">
  <meta name="robots" content="noindex, nofollow">
  <title>Team Sign-in | Coregrazer Technologies</title>
  <style>
    :root { color-scheme: light; --ink: #17213a; --muted: #64708a; --navy: #101a35; --blue: #2563eb; --paper: #f2f5fb; --line: #e4e8f0; --red: #a13737; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    * { box-sizing: border-box; }
    body { display: grid; min-height: 100vh; margin: 0; place-items: center; padding: 24px; background: radial-gradient(ellipse at 50% 0, #e5edff 0, transparent 56%), var(--paper); color: var(--ink); }
    a { color: inherit; text-decoration: none; }
    .login-layout { display: grid; width: min(100%, 1020px); grid-template-columns: minmax(0, 1fr) minmax(0, .92fr); overflow: hidden; border: 1px solid rgba(220, 227, 239, .9); border-radius: 28px; background: #fff; box-shadow: 0 28px 90px rgba(19, 38, 81, .14); }
    .form-panel { min-width: 0; padding: clamp(28px, 5vw, 58px); }
    .brand { display: inline-flex; align-items: center; gap: 12px; margin-bottom: 43px; font-size: 1rem; font-weight: 850; letter-spacing: -.03em; }
    .brand-mark { display: grid; width: 43px; height: 43px; place-items: center; border-radius: 14px; background: linear-gradient(145deg, #3b82f6, #1d4ed8); color: #fff; box-shadow: 0 8px 18px rgba(37, 99, 235, .24); }
    .brand small { display: block; margin-top: 2px; color: var(--muted); font-size: .62rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .eyebrow { margin: 0 0 9px; color: var(--blue); font-size: .7rem; font-weight: 850; letter-spacing: .14em; text-transform: uppercase; }
    h1 { margin: 0; font-size: clamp(1.9rem, 4vw, 2.45rem); line-height: 1.08; letter-spacing: -.055em; }
    .intro { max-width: 390px; margin: 11px 0 26px; color: var(--muted); font-size: .9rem; line-height: 1.6; }
    .field { display: grid; gap: 8px; margin: 17px 0; }
    label { color: #39445f; font-size: .78rem; font-weight: 750; }
    .input-wrap { position: relative; }
    .input-wrap input { display: block; width: 100%; min-height: 52px; border: 1px solid #dfe3ed; border-radius: 12px; padding: 12px 48px; background: #fff; color: var(--ink); font: inherit; font-size: .91rem; transition: border-color .18s ease, box-shadow .18s ease, background .18s ease; }
    .input-wrap input:hover { border-color: #b9c5da; }
    .input-wrap input:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(37, 99, 235, .12); outline: none; }
    .input-icon { position: absolute; z-index: 1; top: 50%; left: 16px; width: 19px; height: 19px; color: #8290a8; pointer-events: none; transform: translateY(-50%); transition: color .18s ease; }
    .input-wrap:focus-within .input-icon { color: var(--blue); }
    .input-icon svg, .visibility-toggle svg { display: block; width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.8; }
    .visibility-toggle { position: absolute; top: 50%; right: 6px; display: grid; width: 40px; height: 40px; place-items: center; padding: 10px; border: 0; border-radius: 9px; background: transparent; color: #71809a; cursor: pointer; transform: translateY(-50%); transition: background .18s ease, color .18s ease; }
    .visibility-toggle:hover { background: #eef3ff; color: var(--blue); }
    .visibility-toggle svg { width: 19px; height: 19px; }
    .visibility-toggle .eye-off, .visibility-toggle[aria-pressed="true"] .eye-on { display: none; }
    .visibility-toggle[aria-pressed="true"] .eye-off { display: block; }
    .caps-warning { margin: 0; color: #9a5b08; font-size: .76rem; line-height: 1.4; }
    .remember-row { display: flex; align-items: center; gap: 9px; min-height: 34px; margin: 2px 0 17px; color: #4c5870; font-size: .8rem; cursor: pointer; }
    .remember-row input { width: 17px; height: 17px; margin: 0; accent-color: var(--blue); }
    .storage-note { margin: -10px 0 15px 26px; color: var(--muted); font-size: .71rem; line-height: 1.45; }
    .alert { display: flex; align-items: flex-start; gap: 10px; margin: 0 0 18px; padding: 12px 14px; border: 1px solid; border-radius: 12px; font-size: .81rem; line-height: 1.45; }
    .alert svg { flex: 0 0 18px; width: 18px; height: 18px; margin-top: 1px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.8; }
    .alert-error { border-color: #f2cccc; background: #fff6f5; color: #9c3434; }
    .alert-success { border-color: #bce7d1; background: #f1fbf5; color: #176b43; }
    .submit-button { display: flex; width: 100%; min-height: 52px; align-items: center; justify-content: center; gap: 10px; margin-top: 7px; border: 0; border-radius: 12px; background: var(--blue); color: #fff; font: inherit; font-size: .9rem; font-weight: 800; cursor: pointer; box-shadow: 0 8px 18px rgba(37, 99, 235, .2); transition: background .18s ease, box-shadow .18s ease, transform .18s ease; }
    .submit-button:hover { background: #1d4ed8; box-shadow: 0 10px 22px rgba(37, 99, 235, .26); transform: translateY(-1px); }
    .submit-button:disabled { cursor: wait; opacity: .85; transform: none; }
    .spinner { display: none; width: 17px; height: 17px; border: 2px solid rgba(255,255,255,.42); border-top-color: white; border-radius: 50%; animation: spin .7s linear infinite; }
    .submit-button[aria-busy="true"] .spinner { display: block; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .forgot { margin: 17px 0 0; color: var(--muted); font-size: .77rem; line-height: 1.55; text-align: center; }
    .forgot a { color: #3656b9; font-weight: 750; text-decoration: underline; text-underline-offset: 2px; }
    .back { display: block; margin-top: 23px; color: var(--muted); font-size: .78rem; text-align: center; }
    .back:hover { color: var(--blue); }
    .ops-panel { position: relative; display: flex; min-width: 0; flex-direction: column; justify-content: space-between; overflow: hidden; padding: clamp(34px, 5vw, 58px); background: radial-gradient(circle at 90% 8%, rgba(59, 130, 246, .35), transparent 31%), linear-gradient(145deg, #111c3b, #0b1530 76%); color: #fff; }
    .ops-panel::after { position: absolute; right: -94px; bottom: -128px; width: 330px; height: 330px; border: 1px solid rgba(151, 183, 255, .14); border-radius: 50%; box-shadow: 0 0 0 35px rgba(151, 183, 255, .035), 0 0 0 72px rgba(151, 183, 255, .025); content: ""; pointer-events: none; }
    .ops-content, .ops-footer { position: relative; z-index: 1; }
    .ops-kicker { display: inline-flex; align-items: center; gap: 8px; margin: 0 0 22px; color: #b9cbff; font-size: .7rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
    .status-dot { width: 8px; height: 8px; border-radius: 50%; background: #6ee7b7; box-shadow: 0 0 0 4px rgba(110, 231, 183, .12); }
    .ops-panel h2 { max-width: 360px; margin: 0; font-size: clamp(1.85rem, 4vw, 2.65rem); line-height: 1.08; letter-spacing: -.055em; }
    .ops-copy { max-width: 340px; margin: 16px 0 30px; color: #b6c2da; font-size: .88rem; line-height: 1.65; }
    .info-label { margin: 0 0 12px; color: #9eacc8; font-size: .7rem; font-weight: 800; letter-spacing: .11em; text-transform: uppercase; }
    .zone-list { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }
    .zone-list li { padding: 8px 11px; border: 1px solid rgba(195, 210, 243, .18); border-radius: 999px; background: rgba(255, 255, 255, .055); color: #edf2ff; font-size: .75rem; font-weight: 650; }
    .role-list { display: grid; gap: 11px; margin: 25px 0 0; padding: 0; list-style: none; }
    .role-list li { display: flex; align-items: center; gap: 10px; color: #d4dced; font-size: .81rem; }
    .role-check { display: grid; width: 20px; height: 20px; flex: 0 0 20px; place-items: center; border-radius: 50%; background: rgba(96, 165, 250, .16); color: #93c5fd; font-size: .75rem; font-weight: 850; }
    .ops-footer { margin-top: 36px; padding-top: 18px; border-top: 1px solid rgba(198, 211, 239, .14); color: #9eacc8; font-size: .73rem; line-height: 1.5; }
    :focus-visible { outline: 3px solid #9aabfa; outline-offset: 3px; }
    @media (max-width: 991px) {
      body { padding: 18px; }
      .login-layout { width: min(100%, 520px); grid-template-columns: 1fr; border-radius: 24px; }
      .form-panel { padding: clamp(25px, 7vw, 40px); }
      .brand { margin-bottom: 33px; }
      .ops-panel { min-height: 0; padding: 30px clamp(25px, 7vw, 40px); }
      .ops-panel h2 { max-width: 420px; font-size: 1.8rem; }
      .ops-copy { margin: 12px 0 23px; }
      .role-list { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-top: 20px; }
      .ops-footer { margin-top: 24px; }
    }
    @media (max-width: 430px) {
      body { padding: 12px; }
      .login-layout { border-radius: 20px; }
      .form-panel { padding: 24px 20px 27px; }
      .brand { margin-bottom: 29px; }
      .intro { margin-bottom: 21px; }
      .ops-panel { padding: 25px 20px; }
      .role-list { grid-template-columns: 1fr; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <main class="login-layout">
    <section class="form-panel" aria-labelledby="login-title">
      <a class="brand" href="networking.php"><span class="brand-mark" aria-hidden="true">C</span><span>Coregrazer<small>Technologies</small></span></a>
      <p class="eyebrow">Team sign-in</p>
      <h1 id="login-title">Good to have you back.</h1>
      <p class="intro">Sign in to pick up where you left off and help keep customer requests moving.</p>
      <form id="login-form" method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($notice !== ''): ?>
          <div class="alert alert-success" role="status" aria-live="polite">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"></path></svg>
            <span><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
          <div class="alert alert-error" role="alert" aria-live="assertive">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 8v4m0 4h.01"></path></svg>
            <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        <?php endif; ?>
        <div class="field">
          <label for="email">Work email</label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg></span>
            <input id="email" name="email" type="email" autocomplete="username" maxlength="150" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path></svg></span>
            <input id="password" name="password" type="password" autocomplete="current-password" maxlength="255" required aria-describedby="caps-warning">
            <button class="visibility-toggle" id="password-toggle" type="button" aria-label="Toggle password visibility" aria-pressed="false" title="Show password">
              <svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              <svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"></path><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.4-.3 3.4-.7"></path></svg>
            </button>
          </div>
          <p class="caps-warning" id="caps-warning" role="status" hidden>Caps Lock is on</p>
        </div>
        <label class="remember-row" for="remember-email">
          <input id="remember-email" type="checkbox">
          <span>Remember this email on this device</span>
        </label>
        <p class="storage-note" id="storage-note">Only your email is saved on this device, never your password.</p>
        <button class="submit-button" id="submit-button" type="submit">
          <span class="spinner" aria-hidden="true"></span>
          <span class="submit-label">Sign in</span>
        </button>
        <p class="forgot">Forgot your password? Call your Super Admin on <a href="tel:0759506718">0759506718</a>.</p>
      </form>
      <a class="back" href="networking.php">← Back to the website</a>
    </section>
    <aside class="ops-panel" aria-label="Coregrazer operations overview">
      <div class="ops-content">
        <p class="ops-kicker"><span class="status-dot" aria-hidden="true"></span> The Coregrazer team</p>
        <h2>Good work starts with a good connection.</h2>
        <p class="ops-copy">Keep customer requests close at hand and help our field teams get the right work done in the right place.</p>
        <p class="info-label">Where we work</p>
        <ul class="zone-list">
          <li>Ongata Rongai</li>
          <li>Wangige</li>
          <li>Bungoma</li>
        </ul>
        <ul class="role-list" aria-label="People who use this workspace">
          <li><span class="role-check" aria-hidden="true">✓</span> Super Admin</li>
          <li><span class="role-check" aria-hidden="true">✓</span> Sales &amp; Billing</li>
          <li><span class="role-check" aria-hidden="true">✓</span> Field Technicians</li>
        </ul>
      </div>
      <div class="ops-footer">A shared workspace for the people our customers count on.</div>
    </aside>
  </main>
  <script>
    (() => {
      const emailInput = document.getElementById('email');
      const rememberEmail = document.getElementById('remember-email');
      const storageNote = document.getElementById('storage-note');
      const passwordInput = document.getElementById('password');
      const passwordToggle = document.getElementById('password-toggle');
      const capsWarning = document.getElementById('caps-warning');
      const loginForm = document.getElementById('login-form');
      const submitButton = document.getElementById('submit-button');
      const submitLabel = submitButton.querySelector('.submit-label');

      try {
        const savedEmail = localStorage.getItem('coregrazer_login_email');
        if (savedEmail && !emailInput.value) {
          emailInput.value = savedEmail;
          rememberEmail.checked = true;
        }
      } catch (error) {
        rememberEmail.disabled = true;
        storageNote.textContent = 'Email saving is unavailable in this browser.';
      }

      const updateRememberedEmail = () => {
        try {
          if (rememberEmail.checked && emailInput.value) {
            localStorage.setItem('coregrazer_login_email', emailInput.value);
          } else {
            localStorage.removeItem('coregrazer_login_email');
          }
        } catch (error) {
          rememberEmail.checked = false;
          rememberEmail.disabled = true;
          storageNote.textContent = 'Email saving is unavailable in this browser.';
        }
      };

      rememberEmail.addEventListener('change', updateRememberedEmail);
      emailInput.addEventListener('input', () => {
        if (rememberEmail.checked) updateRememberedEmail();
      });

      passwordToggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        passwordToggle.setAttribute('aria-pressed', String(!isVisible));
        passwordToggle.title = isVisible ? 'Show password' : 'Hide password';
        passwordInput.focus();
      });

      const updateCapsLockWarning = (event) => {
        const isLetter = /^[a-z]$/i.test(event.key);
        const keyCaseIndicatesCaps = isLetter
          && (event.key === event.key.toLowerCase()) === event.shiftKey;
        capsWarning.hidden = !event.getModifierState('CapsLock') && !keyCaseIndicatesCaps;
      };
      passwordInput.addEventListener('keydown', updateCapsLockWarning);
      passwordInput.addEventListener('keyup', updateCapsLockWarning);
      passwordInput.addEventListener('blur', () => {
        capsWarning.hidden = true;
      });

      loginForm.addEventListener('submit', () => {
        if (!loginForm.checkValidity()) return;
        if (rememberEmail.checked) updateRememberedEmail();
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        submitLabel.textContent = 'Signing in...';
      });
    })();
  </script>
</body>
</html>
