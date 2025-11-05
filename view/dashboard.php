<?php include __DIR__ . '/header.php'; ?>

<h2>Bonjour <?= htmlspecialchars($user_nom) ?> !</h2>

<p>
    <a href="index.php?action=edit-user">Modifier mon profil</a> |
    <a href="index.php?action=logout">Se déconnecter</a>
</p>

<h2>Ajouter un livre</h2>

<?php if (!empty($message)) : ?>
    <p style="color: green;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="index.php?action=add-livre" method="post">
    <label>
        Titre :
        <input type="text" name="titre" required>
    </label><br><br>
    <label>
        Auteur :
        <input type="text" name="auteur" required>
    </label><br><br>
    <button type="submit">Ajouter</button>
</form>


<h3>Tous les livres</h3>
<ul>
<?php 
$favorisIds = array_map(fn($l) => $l->getId(), $this->mesFavoris() ?? []);
foreach ($livres as $livre): 
?>
    <li>
        <?= htmlspecialchars($livre->getTitre()) ?> — <?= htmlspecialchars($livre->getAuteur()) ?>
        <form action="index.php?action=toggle-favori" method="post" style="display:inline;">
            <input type="hidden" name="livre_id" value="<?= $livre->getId() ?>">
            <button type="submit">
                <?= in_array($livre->getId(), $favorisIds) ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>
            </button>
        </form>
    </li>
<?php endforeach; ?>
</ul>

<h3>Mes favoris</h3>
<ul>
<?php foreach ($this->mesFavoris() as $fav): ?>
    <li><?= htmlspecialchars($fav->getTitre()) ?> — <?= htmlspecialchars($fav->getAuteur()) ?></li>
<?php endforeach; ?>

<?php include __DIR__ . '/footer.php'; ?>
