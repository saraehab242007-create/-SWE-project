<?php
require_once dirname(__DIR__, 3) . '/config/config_session.php';
require_once dirname(__DIR__, 3) . '/core/helpers.php';

/**
 * @var array $tiers  Tiers loaded from the database
 */
$tiers = $tiers ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Professional Training Academy</title>

    <link rel="stylesheet" href="/my-app/public/css/style.css">
</head>
<body>

<div class="login-page">

    <div class="login-visual" role="img" aria-label="Academy Building"></div>

    <section class="login-panel">

        <div class="login-card">

            <img
                class="logo"
                src="/my-app/public/assets/logo-full.png"
                alt="Professional Training Academy"
            >

            <h1>Welcome Trainee</h1>
            <p class="sub">Create your account to get started</p>

            <?php check_signup_errors(); ?>

            <form action="<?= BASE_URL ?>/signup/store" method="POST">
                <div class="field">
                    <?= icon('person') ?>

                    <input
                        type="text"
                        name="full_name"
                        placeholder="Full Name"
                        value="<?= old('full_name') ?>"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="row">

                    <div class="field">
                        <input
                            type="number"
                            name="age"
                            placeholder="Age"
                            min="15"
                            max="150"
                            value="<?= old('age') ?>"
                            required
                        >
                    </div>

                    <div class="field">
                        <select name="tier" required>
                            <option value="">Choose Tier</option>

                            <?php foreach ($tiers as $t): ?>
                                <option
                                    value="<?= (int) $t['id'] ?>"
                                    <?= old('tier') == $t['id'] ? 'selected' : '' ?>
                                >
                                    <?= e($t['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                </div>

                <div class="field">
                    <?= icon('mail') ?>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Email Address"
                        value="<?= old('email') ?>"
                        autocomplete="email"
                        required
                    >
                </div>
                <div id="email-hint" style="font-size:.85rem;margin:-.4rem 0 .8rem;min-height:1.1em" aria-live="polite"></div>

                <div class="field">
                    <?= icon('phone') ?>

                    <input
                        type="tel"
                        name="phone_number"
                        placeholder="+201234567890"
                        pattern="^\+20[0-9]{10}$"
                        value="<?= old('phone_number') ?>"
                        autocomplete="tel"
                        required
                    >
                </div>

                <div class="field">
                    <?= icon('lock') ?>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="pw-toggle"
                        data-toggle-password="password"
                    >
                        <?= icon('eye') ?>
                    </button>
                </div>

                <button class="btn btn-navy btn-block" type="submit">
                    Create Account <?= icon('arrow') ?>
                </button>

            </form>

            <div class="auth-links">

                <div class="divider">
                    <span>or</span>
                </div>

                <a class="home-link" href="/my-app/public/home">Return to Home</a>

            </div>

        </div>

        <svg
            class="login-curve"
            viewBox="0 0 260 150"
            preserveAspectRatio="none"
            aria-hidden="true"
        >
            <path
                d="M0 150 C90 140 200 100 260 20 L260 150 Z"
                fill="#0f2349"
            />

            <path
                d="M0 150 C90 140 200 100 260 20"
                fill="none"
                stroke="#c49a52"
                stroke-width="5"
            />
        </svg>

    </section>

</div>

<?php clear_signup_data(); ?>

<script src="/my-app/public/js/app.js"></script>

<script>
// Ajax: check the email in the background, without reloading the page
(function () {
  const input = document.getElementById('email');
  const hint  = document.getElementById('email-hint');
  let timer;

  async function check() {
    const email = input.value.trim();

    if (email === '') { hint.textContent = ''; return; }

    try {
      const res  = await fetch('<?= BASE_URL ?>/signup/checkEmail?email=' + encodeURIComponent(email));
      const data = await res.json();

      if (!data.valid) {
        hint.textContent = 'Enter a valid email address.';
        hint.style.color = '#a32d2d';
      } else if (data.taken) {
        hint.textContent = 'This email is already registered.';
        hint.style.color = '#a32d2d';
      } else {
        hint.textContent = 'This email is available.';
        hint.style.color = '#3b6d11';
      }
    } catch (e) {
      hint.textContent = '';
    }
  }

  input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(check, 400); });
  input.addEventListener('blur', check);
})();
</script>

</body>
</html>