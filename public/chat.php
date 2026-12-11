<?php
require __DIR__ . '/_app.php';

$error = '';
if (is_post()) {
    require_csrf();
    if (field('action', $_POST) === 'name') {
        $name = field('name', $_POST);
        if (mb_strlen($name) >= 2 && mb_strlen($name) <= 30) {
            $_SESSION['chat_name'] = $name;
            redirect('/chat.php');
        }
        $error = 'Le pseudonyme doit contenir de 2 à 30 caractères.';
    } else {
        $message = field('message', $_POST);
        if (!isset($_SESSION['chat_name'])) {
            $error = 'Choisissez un pseudonyme avant d’envoyer un message.';
        } elseif ($message === '' || mb_strlen($message) > 500) {
            $error = 'Saisissez un message de 1 à 500 caractères.';
        } else {
            query('INSERT INTO messages (nickname, body) VALUES (?, ?)', [$_SESSION['chat_name'], $message]);
            redirect('/chat.php');
        }
    }
}
if (field('live', $_GET) === '1') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    session_write_close();
    $messages = query('SELECT nickname, body, created_at FROM (SELECT id, nickname, body, created_at FROM messages ORDER BY id DESC LIMIT 40) AS recent ORDER BY id ASC')->fetchAll();
    echo json_encode($messages, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
start_page('Salon de discussion');
show_error($error);
?>
<section>
<form method="post" class="inline"><?= csrf() ?><label>Pseudonyme <input name="name" required minlength="2" maxlength="30" value="<?= h($_SESSION['chat_name'] ?? '') ?>"></label><button name="action" value="name">Choisir</button></form>
<ol id="messages" aria-label="Derniers messages" aria-live="polite"></ol>
<p id="chat-status" role="status"></p>
<?php if (isset($_SESSION['chat_name'])): ?>
<form method="post"><?= csrf() ?><label>Message <textarea name="message" required maxlength="500"><?= h(field('message', $_POST)) ?></textarea></label><button>Envoyer</button></form>
<?php endif; ?>
</section>
<script src="/chat.js" defer></script>
<?php end_page(); ?>
