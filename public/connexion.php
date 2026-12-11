<?php
require __DIR__ . '/_app.php';

if (isset($_SESSION['member_id'])) {
    redirect('/membre.php');
}
$error = '';
$email = field('email', $_POST);
if (is_post()) {
    require_csrf();
    $password = $_POST['password'] ?? null;
    $member = filter_var($email, FILTER_VALIDATE_EMAIL)
        ? query('SELECT id, password_hash FROM members WHERE email = ?', [$email])->fetch()
        : false;
    if ($member && is_string($password) && strlen($password) <= 72 && password_verify($password, $member['password_hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['member_id'] = $member['id'];
        redirect('/membre.php');
    }
    $error = 'Identifiants incorrects.';
}
start_page('Connexion');
?>
<section>
<?php show_error($error); ?>
<form method="post"><?= csrf() ?>
<label>E-mail <input type="email" name="email" required maxlength="254" autocomplete="username" value="<?= h($email) ?>"></label>
<label>Mot de passe <input type="password" name="password" required autocomplete="current-password"></label>
<button>Se connecter</button>
</form><p><a href="/inscription.php">Créer un compte</a></p></section>
<?php end_page(); ?>
