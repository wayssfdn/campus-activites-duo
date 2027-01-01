<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?> | Campus activités</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="container site-nav" aria-label="Navigation principale">
        <a class="brand" href="index.php">Campus activités</a>
        <a class="brand" href="activites.php">Catalogue</a>
        <a class="brand" href="mes_activites.php">Mes activite</a>
        <a class="brand" href="activite_creer.php">Crée</a>

        <?php if (isset($_SESSION['compte_id'])): ?>
            <span class="brand"><?= htmlspecialchars(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
            <a class="brand" href="../src/traitements/deconnexion.php">Se déconnecter</a>
        <?php else: ?>
            <a class="brand" href="connexion.php">Connexion</a>
        <?php endif; ?>
    </nav>
</header>