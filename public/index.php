<?php
require __DIR__ . '/_app.php';
start_page('Travaux pratiques PHP et MySQL');
$workshops = [
    'crud.php' => ['Catalogue CRUD', 'Ajoutez, recherchez, modifiez et supprimez des produits.'],
    'captcha.php' => ['CAPTCHA', 'Validez un formulaire avec un défi alphanumérique.'],
    'chat.php' => ['Salon de discussion', 'Échangez des messages avec les autres participants.'],
    'inscription.php' => ['Formulaire d’inscription', 'Créez un compte avec validation côté serveur.'],
    'membre.php' => ['Espace membre', 'Connectez-vous pour accéder à votre profil.'],
    'fichiers.php' => ['Gestion des fichiers', 'Importez, téléchargez et supprimez vos fichiers.'],
];
?>
<div class="grid">
<?php foreach ($workshops as $url => [$name, $description]): ?>
<a class="card" href="<?= h($url) ?>"><strong><?= h($name) ?></strong><span><?= h($description) ?></span></a>
<?php endforeach; ?>
</div>
<?php end_page(); ?>
