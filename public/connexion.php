<?php
$titrePage = 'Créer un compte';
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <h1>Créer un compte</h1>
        <form method="post" action="creer_compte.php">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" maxlength="50" required> <br>

            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" maxlength="50" required> <br>

            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" maxlength="255" required> <br>

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe" minlength="8" required> <br>

            <button type="submit">Créer mon compte</button>
        </form>
        <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>