<?php include __DIR__ . '/header.php'; ?>

<h1>Bienvenue à la bibliothèque</h1>

<?php if (!empty($livres)): ?>
    <ul>
        <?php foreach ($livres as $livre): ?>
            <li><?= htmlspecialchars($livre->getTitre()) ?> — <?= htmlspecialchars($livre->getAuteur()) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucun livre trouvé.</p>
<?php endif; ?>
