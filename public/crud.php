<?php
require __DIR__ . '/_app.php';

$error = '';
$product = ['id' => 0, 'name' => '', 'description' => ''];
if (is_post()) {
    require_csrf();
    $id = filter_var(field('id', $_POST), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (field('action', $_POST) === 'delete' && $id !== false) {
        query('DELETE FROM products WHERE id = ?', [$id]);
        redirect('/crud.php', 'Produit supprimé.');
    }
    $product = ['id' => $id ?: 0, 'name' => field('name', $_POST), 'description' => field('description', $_POST)];
    if ($product['name'] === '' || mb_strlen($product['name']) > 100 || mb_strlen($product['description']) > 500) {
        $error = 'Saisissez un nom de 1 à 100 caractères et une description de 500 caractères au maximum.';
    } elseif ($id !== false) {
        query('UPDATE products SET name = ?, description = ? WHERE id = ?', [$product['name'], $product['description'], $id]);
        redirect('/crud.php', 'Produit mis à jour.');
    } else {
        query('INSERT INTO products (name, description) VALUES (?, ?)', [$product['name'], $product['description']]);
        redirect('/crud.php', 'Produit ajouté.');
    }
} elseif ($id = filter_var(field('edit', $_GET), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    $product = query('SELECT id, name, description FROM products WHERE id = ?', [$id])->fetch() ?: $product;
}
$search = field('q', $_GET);
$rows = query('SELECT id, name, description FROM products WHERE LOCATE(?, name) > 0 OR ? = \'\' ORDER BY name, id', [$search, $search])->fetchAll();

start_page('Catalogue de produits');
show_error($error);
?>
<section><h2><?= $product['id'] ? 'Modifier le produit' : 'Ajouter un produit' ?></h2>
<form method="post" action="/crud.php">
    <?= csrf() ?><input type="hidden" name="id" value="<?= h($product['id']) ?>">
    <label>Nom <input name="name" required maxlength="100" value="<?= h($product['name']) ?>"></label>
    <label>Description <textarea name="description" maxlength="500"><?= h($product['description']) ?></textarea></label>
    <button>Enregistrer</button><?php if ($product['id']): ?> <a href="/crud.php">Annuler</a><?php endif; ?>
</form></section>
<section><h2>Produits</h2>
<form method="get" class="inline"><label>Rechercher <input type="search" name="q" value="<?= h($search) ?>"></label><button>Rechercher</button></form>
<div class="scroll"><table><thead><tr><th>Nom</th><th>Description</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?>
<tr><td><?= h($row['name']) ?></td><td><?= h($row['description']) ?></td><td>
<a href="/crud.php?edit=<?= h($row['id']) ?>">Modifier</a>
<form method="post" action="/crud.php" class="inline" onsubmit="return confirm('Supprimer ce produit ?')">
<?= csrf() ?><input type="hidden" name="id" value="<?= h($row['id']) ?>"><button class="danger" name="action" value="delete">Supprimer</button>
</form></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="3">Aucun produit trouvé.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php end_page(); ?>
