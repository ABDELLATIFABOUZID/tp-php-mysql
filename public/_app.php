<?php
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
date_default_timezone_set('UTC');

function db(): PDO
{
    static $pdo;
    return $pdo ??= new PDO(
        'mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1')
        . ';port=' . (getenv('DB_PORT') ?: '3306')
        . ';dbname=' . (getenv('DB_NAME') ?: 'tp_php') . ';charset=utf8mb4',
        getenv('DB_USER') ?: 'tp',
        getenv('DB_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
}

function query(string $sql, array $parameters = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($parameters);
    return $statement;
}

function h(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(string $name, array $source = []): string
{
    $value = $source[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . h(token()) . '">';
}

function require_csrf(): void
{
    if (!hash_equals(token(), field('csrf', $_POST))) {
        http_response_code(403);
        exit('Formulaire expiré ou invalide.');
    }
}

function redirect(string $target, string $message = ''): never
{
    if ($message !== '') {
        $_SESSION['flash'] = $message;
    }
    header('Location: ' . $target, true, 303);
    exit;
}

function start_page(string $title): void
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    ?>
    <!doctype html>
    <html lang="fr"><head><meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> · TP PHP et MySQL</title>
    <link rel="stylesheet" href="/style.css"></head>
    <body><header><nav><a href="/">TP PHP et MySQL</a>
    <a href="/crud.php">CRUD</a><a href="/captcha.php">CAPTCHA</a>
    <a href="/chat.php">Chat</a><a href="/inscription.php">Inscription</a>
    <a href="/membre.php">Espace membre</a><a href="/fichiers.php">Fichiers</a>
    </nav></header><main><h1><?= h($title) ?></h1>
    <?php if ($message !== ''): ?><p class="success" role="status"><?= h($message) ?></p><?php endif;
}

function end_page(): void
{
    echo '</main></body></html>';
}

function show_error(string $message): void
{
    if ($message !== '') {
        echo '<p class="error" role="alert">' . h($message) . '</p>';
    }
}
