<?php
require __DIR__ . '/_app.php';

$error = '';
if (is_post()) {
    require_csrf();
    $challenge = $_SESSION['challenge'] ?? '';
    unset($_SESSION['challenge']);
    if (field('action', $_POST) === 'refresh') {
        redirect('/captcha.php');
    }
    $response = $_POST['response'] ?? null;
    if ($challenge !== '' && is_string($response) && hash_equals($challenge, $response)) {
        redirect('/captcha.php', 'CAPTCHA validé.');
    }
    $error = 'Code incorrect ou expiré. Recopiez le nouveau code en respectant la casse.';
}
if (!isset($_SESSION['challenge'])) {
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
    $_SESSION['challenge'] = '';
    for ($i = 0; $i < 6; $i++) {
        $_SESSION['challenge'] .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
}
start_page('Vérification CAPTCHA');
?>
<section>
<p>Recopiez le code en respectant les majuscules et les minuscules.</p>
<img class="captcha" src="/code.php?v=<?= h(bin2hex(random_bytes(8))) ?>" alt="Code de vérification" width="240" height="80">
<?php show_error($error); ?>
<form method="post" class="inline"><?= csrf() ?><label>Code <input name="response" maxlength="6" required autocomplete="off"></label>
<button>Valider</button><button name="action" value="refresh" formnovalidate>Autre code</button></form>
</section>
<?php end_page(); ?>
