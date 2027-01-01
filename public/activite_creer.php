<?php
$titrePage = 'Créer une activité';
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();
$categories = $pdo->query('SELECT id_categorie, nom FROM categorie')->fetchAll();
require __DIR__ . '/../src/inclusions/entete.php';
session_start();
if (!isset($_SESSION['compte_id'])) {
    header('Location: connexion.php', true, 302);
    exit();
}
?>
    <main class="container py-5">
        <?php if (($_GET['erreur'] ?? '') === 'date'): ?>
            <p class="text-danger">La date de l'activité doit être dans le futur.</p>
        <?php endif; ?>
        <h1>Créer une activité</h1>
        <form method="post" action="../src/traitements/ajouterActivite.php">
            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" required> <br>

            <label for="description">Description</label>
            <input type="text" name="description" id="description" required> <br>

            <label for="date">Date</label>
            <input type="datetime-local" name="date" id="date" required> <br>

            <label for="lieu">Lieu</label>
            <input type="text" name="lieu" id="lieu" required> <br>

            <label for="capacite">Capacité</label>
            <input type="number" name="capacite" id="capacite" min="1" required> <br>

            <label for="ref_categorie">Catégorie</label>
            <select name="ref_categorie" id="ref_categorie" required>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id_categorie'] ?>">
                        <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select> <br>
            

            <button type="submit">Créer</button>
        </form>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>