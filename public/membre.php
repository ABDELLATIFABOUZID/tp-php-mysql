<?php
require __DIR__ . '/_app.php';

if (!isset($_SESSION['member_id'])) {
    redirect('/connexion.php');
}
if (is_post()) {
    require_csrf();
    session_unset();
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600, 'path' => $cookie['path'],
        'domain' => $cookie['domain'], 'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'], 'samesite' => 'Lax',
    ]);
    session_destroy();
    redirect('/connexion.php');
}
$member = query('SELECT name, email FROM members WHERE id = ?', [$_SESSION['member_id']])->fetch();
if (!$member) {
    unset($_SESSION['member_id']);
    redirect('/connexion.php');
}

start_page('Espace membre');
?>
<section><h2>Bienvenue, <?= h($member['name']) ?></h2>
<p>Adresse e-mail de votre profil. <strong><?= h($member['email']) ?></strong></p>
<form method="post"><?= csrf() ?><button>Se déconnecter</button></form></section>
<?php end_page(); ?>
