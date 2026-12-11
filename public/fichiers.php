<?php
require __DIR__ . '/_app.php';

$directory = getenv('UPLOAD_DIR') ?: dirname(__DIR__) . '/storage';
$limit = 5 * 1024 * 1024;
$types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
          'gif' => 'image/gif', 'webp' => 'image/webp', 'pdf' => 'application/pdf'];
$owner = $_SESSION['file_owner'] ??= bin2hex(random_bytes(32));
$error = '';

if ($id = filter_var(field('download', $_GET), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    $file = query('SELECT * FROM uploads WHERE id = ? AND owner = ?', [$id, $owner])->fetch();
    if (!$file || !is_file($directory . '/' . $file['stored_name'])) {
        http_response_code(404);
        exit('Fichier introuvable.');
    }
    $inline = field('preview', $_GET) === '1' && str_starts_with($file['mime'], 'image/');
    header('Content-Type: ' . $file['mime']);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . "; filename*=UTF-8''" . rawurlencode($file['original_name']));
    header('Content-Length: ' . (int) $file['bytes']);
    session_write_close();
    readfile($directory . '/' . $file['stored_name']);
    exit;
}

if (is_post()) {
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $error = 'Le formulaire dépasse la taille acceptée par PHP.';
    } else {
        require_csrf();
        $id = filter_var(field('delete', $_POST), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id !== false) {
            $file = query('SELECT stored_name FROM uploads WHERE id = ? AND owner = ?', [$id, $owner])->fetch();
            if (!$file) {
                $error = 'Fichier introuvable.';
            } else {
                $path = $directory . '/' . $file['stored_name'];
                if (is_file($path) && !unlink($path)) {
                    $error = 'Impossible de supprimer le fichier.';
                } else {
                    query('DELETE FROM uploads WHERE id = ? AND owner = ?', [$id, $owner]);
                    redirect('/fichiers.php', 'Fichier supprimé.');
                }
            }
        } else {
            $upload = $_FILES['file'] ?? [];
            $code = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
            $error = match ($code) {
                UPLOAD_ERR_OK => '',
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille autorisée.',
                UPLOAD_ERR_PARTIAL => 'Le transfert a été interrompu.',
                UPLOAD_ERR_NO_FILE => 'Choisissez un fichier.',
                UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Le serveur ne peut pas enregistrer le fichier.',
                UPLOAD_ERR_EXTENSION => 'Une extension PHP a arrêté le transfert.',
                default => 'Erreur de transfert inconnue.',
            };
            if ($error === '') {
                $name = basename(str_replace('\\', '/', $upload['name']));
                $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                if ($upload['size'] < 1 || $upload['size'] > $limit) {
                    $error = 'Choisissez un fichier de 5 Mio au maximum.';
                } elseif (!isset($types[$extension]) || $types[$extension] !== $mime || mb_strlen($name) > 255) {
                    $error = 'Le nom, l’extension ou le type réel du fichier est invalide.';
                } else {
                    $stored = bin2hex(random_bytes(24)) . '.' . $extension;
                    if (!move_uploaded_file($upload['tmp_name'], $directory . '/' . $stored)) {
                        $error = 'Impossible de déplacer le fichier sur le serveur.';
                    } else {
                        try {
                            query('INSERT INTO uploads (owner, original_name, stored_name, mime, bytes) VALUES (?, ?, ?, ?, ?)', [
                                $owner, $name, $stored, $mime, $upload['size'],
                            ]);
                        } catch (Throwable $exception) {
                            unlink($directory . '/' . $stored);
                            throw $exception;
                        }
                        redirect('/fichiers.php', 'Fichier importé.');
                    }
                }
            }
        }
    }
}
$files = query('SELECT id, original_name, mime, bytes FROM uploads WHERE owner = ? ORDER BY id DESC', [$owner])->fetchAll();
start_page('Gestion des fichiers');
show_error($error);
?>
<section><h2>Importer un fichier</h2>
<p>JPEG, PNG, GIF, WebP ou PDF. Taille maximale de 5 Mio. Les fichiers de cette galerie sont accessibles depuis votre session.</p>
<form method="post" enctype="multipart/form-data"><?= csrf() ?>
<label>Fichier <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf" required></label>
<button>Importer</button></form></section>
<section><h2>Vos fichiers</h2>
<?php if (!$files): ?><p>Aucun fichier importé.</p><?php endif; ?>
<div class="grid">
<?php foreach ($files as $file): ?><article class="card">
<?php if (str_starts_with($file['mime'], 'image/')): ?>
<img class="thumbnail" src="/fichiers.php?preview=1&amp;download=<?= h($file['id']) ?>" alt="<?= h($file['original_name']) ?>">
<?php endif; ?>
<a href="/fichiers.php?download=<?= h($file['id']) ?>"><?= h($file['original_name']) ?></a>
<small><?= h((int) ceil($file['bytes'] / 1024)) ?> Kio</small>
<form method="post" onsubmit="return confirm('Supprimer ce fichier ?')"><?= csrf() ?><button class="danger" name="delete" value="<?= h($file['id']) ?>">Supprimer</button></form>
</article><?php endforeach; ?>
</div></section>
<?php end_page(); ?>
