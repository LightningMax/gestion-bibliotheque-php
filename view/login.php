<?php include __DIR__ . '/header.php'; ?>

<?php if (!empty($message)) : ?>
    <p style="color:red;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="index.php?action=login" method="post">
    <label>
        Email :
        <input type="email" name="email" required>
    </label><br><br>

    <label>
        Mot de passe :
        <input type="password" name="password" required>
    </label><br><br>

    <button type="submit">Se connecter</button>
</form>