<?php require __DIR__.'/../../controller/RegistrationController.php'; ?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Supervisor Authentication</title><link rel="stylesheet" href="../css/style.css">
<style>
    #userresponse { display: block; color: #ae2525; }
    #userresponse .success { color: #14743a; }
</style>
<script defer src="../js/auth.js"></script></head>
<body>
<main class="main-content" style="max-width:520px;margin:40px auto">
<section class="content-card"><h2>Supervisor <?= $register?'Registration':'Login' ?></h2><p role="alert"><?= h($error) ?></p>
<form id="auth" method="post"><input type="hidden" id="csrf" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><?php if($register): ?>
<label>Name<input name="name" required maxlength="100"></label>
<label>Email<input name="email" type="email" required maxlength="190"></label>
<label>Phone<input name="phone" required pattern="(?:\+880|0)1[3-9][0-9]{8}"></label><?php endif; ?>
<label for="username">Username
    <input type="text" id="username" name="username" oninput="checkUser()" aria-describedby="userresponse" required pattern="[A-Za-z0-9_]{4,20}" value="<?= h($register?'':$user) ?>"></label>
<span id="userresponse" class="error" aria-live="polite"></span>
<label>Password<input type="password" name="password" required minlength="8" maxlength="72"></label><?php if(!$register): ?>
<label style="display:flex;align-items:center;gap:8px"><input style="width:auto" type="checkbox" name="remember" <?= $Remember ? "checked" : "" ?>> Remember Me</label><?php endif; ?>
<button>Register</button>
</form><p><a href="<?= $register?'login.php':'register.php' ?>"><?= $register?'Login':'Create account' ?></a> | <a href="../../../index.php">Home</a></p>
</section>
</main>
<script src="../js/checkUser.js"></script>
</body>
</html>
