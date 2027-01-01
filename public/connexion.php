<?php
$titrePage = 'Connexion au compte';


require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <h1>Connexion au compte</h1>
        <form method="post" action="../src/traitements/login.php">

            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" maxlength="255" required> <br>

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe" minlength="8" required> <br>

            <button type="submit">Se connecter</button>
            <a href="creer_un_compte.php">S'inscrire</a>
        </form>

        <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

    </main>
<?php if (isset($_GET['erreur'])): ?>
    <p class="text-danger">E-mail ou mot de passe incorrect.</p>
<?php endif; ?>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>