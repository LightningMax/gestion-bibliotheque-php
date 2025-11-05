<?php include __DIR__ . '/header.php'; ?>

<h2>Inscription</h2>

<?php if (!empty($message)) : ?>
    <p style="color:red;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="index.php?action=register" method="post">
    <label>
        Nom :
        <input type="text" name="nom" required>
    </label><br><br>

    <label>
        Email :
        <input type="email" name="email" required>
    </label><br><br>

    <label>
        Mot de passe :
        <input type="password" name="password" required>
    </label><br><br>

    <button type="submit">S'inscrire</button>
</form>

