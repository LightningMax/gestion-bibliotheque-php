<?php include __DIR__ . '/header.php'; ?>

<h2>Modifier mon profil</h2>

<?php if (!empty($message)) : ?>
    <p style="color:red;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="index.php?action=edit-user" method="post">
    <label>
        Nom :
        <input type="text" name="nom" value="<?= htmlspecialchars($utilisateur->getNom()) ?>" required>
    </label><br><br>

    <label>
        Email :
        <input type="email" name="email" value="<?= htmlspecialchars($utilisateur->getEmail()) ?>" required>
    </label><br><br>

    <label>
        Nouveau mot de passe (laisser vide pour garder l'ancien) :
        <input type="password" name="password">
    </label><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<p><a href="index.php?action=dashboard">Retour au dashboard</a></p>

<?php include __DIR__ . '/footer.php'; ?>