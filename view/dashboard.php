<?php include __DIR__ . '/header.php'; ?>

<h2>Bonjour <?= htmlspecialchars($user_nom) ?> !</h2>

<p>
    <a href="index.php?action=edit-user">Modifier mon profil</a> |
    <a href="index.php?action=logout">Se déconnecter</a>
</p>

<p>Voici vos livres :</p>

<?php if (!empty($livres)): ?>
    <ul>
        <?php foreach ($livres as $livre): ?>
            <li><?= htmlspecialchars($livre->getTitre()) ?> — <?= htmlspecialchars($livre->getAuteur()) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucun livre trouvé.</p>
<?php endif; ?>


<?php include __DIR__ . '/footer.php'; ?>
