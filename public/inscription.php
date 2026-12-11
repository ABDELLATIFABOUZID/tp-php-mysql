<?php
require __DIR__ . '/_app.php';

$name = field('name', $_POST);
$email = field('email', $_POST);
$errors = [];
if (is_post()) {
    require_csrf();
    $password = $_POST['password'] ?? '';
    if (!preg_match("/^[\\p{L}][\\p{L}\\p{M} .’'-]{1,79}$/u", $name)) {
        $errors['name'] = 'Saisissez un nom de 2 à 80 caractères.';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Saisissez une adresse e-mail valide.';
    }
    if (!is_string($password) || strlen($password) > 72 || str_contains($password, "\0")
        || !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{10,}$/D', $password)) {
        $errors['password'] = 'Utilisez au moins 10 caractères, une majuscule, une minuscule et un chiffre (72 octets maximum).';
    }
    if (!$errors) {
        try {
            query('INSERT INTO members (name, email, password_hash) VALUES (?, ?, ?)', [
                $name, $email, password_hash($password, PASSWORD_DEFAULT),
            ]);
            $_SESSION['signup_summary'] = ['name' => $name, 'email' => $email];
            redirect('/inscription.php', 'Inscription confirmée.');
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) !== 1062) {
                throw $exception;
            }
            $errors['email'] = 'Un compte utilise déjà cette adresse.';
        }
    }
}
$summary = $_SESSION['signup_summary'] ?? null;
unset($_SESSION['signup_summary']);

start_page('Inscription');
?>
<section>
<?php if ($summary): ?>
<h2>Récapitulatif</h2>
<dl><dt>Nom</dt><dd><?= h($summary['name']) ?></dd><dt>E-mail</dt><dd><?= h($summary['email']) ?></dd></dl>
<a href="/connexion.php">Se connecter</a>
<?php else: ?>
<form method="post">
<?= csrf() ?>
<label>Nom <input name="name" required maxlength="80" autocomplete="name" value="<?= h($name) ?>"></label>
<?php show_error($errors['name'] ?? ''); ?>
<label>E-mail <input type="email" name="email" required maxlength="254" autocomplete="email" value="<?= h($email) ?>"></label>
<?php show_error($errors['email'] ?? ''); ?>
<label>Mot de passe <input type="password" name="password" required autocomplete="new-password"></label>
<p class="hint">Au moins 10 caractères, une majuscule, une minuscule et un chiffre.</p>
<?php show_error($errors['password'] ?? ''); ?>
<button>Créer mon compte</button>
</form>
<?php endif; ?></section>
<?php end_page(); ?>
