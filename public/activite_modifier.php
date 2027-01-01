<?php
session_start();
if (!isset($_SESSION['compte_id'])) {
    header('Location: connexion.php', true, 302);
    exit();
}
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$activite = false;
$titrePage = 'Mes modifications';
require __DIR__ . '/../src/inclusions/entete.php';

if ($id) {
    $req = $pdo->prepare("SELECT id, titre, description, date_activite, lieu, capacite, etat, ref_categorie
                          FROM activite
                          WHERE ref_compte = :compte AND id = :id");
    $req->execute(['compte' => $_SESSION['compte_id'], 'id' => $id]);
    $activite = $req->fetch();
}

$categories = $pdo->query('SELECT id_categorie, nom FROM categorie')->fetchAll();

?>

<main class="container py-5">
    <h1>Modifier une activité</h1>
    <?php if (($_GET['erreur'] ?? '') === 'date'): ?>
        <p class="text-danger">La date de l'activité doit être dans le futur.</p>
    <?php endif; ?>
    <?php if (($_GET['erreur'] ?? '') === 'capacite'): ?>
        <p class="text-danger">La capacité ne peut pas être inférieure au nombre d'inscrits.</p>
    <?php endif; ?>

    <?php if (!$activite): ?>
        <p>Activité introuvable, ou elle ne vous appartient pas.</p>
    <?php else: ?>

        <form method="post" action="../src/traitements/modifierActivite.php">

            <input type="hidden" name="id" value="<?= (int) $activite['id'] ?>">

            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?>" required><br>

            <label for="description">Description</label>
            <input type="text" name="description" id="description" value="<?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?>" required><br>

            <label for="date">Date</label>
            <input type="datetime-local" name="date" id="date" value="<?= date('Y-m-d\TH:i', strtotime($activite['date_activite'])) ?>" required><br>

            <label for="lieu">Lieu</label>
            <input type="text" name="lieu" id="lieu" value="<?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?>" required><br>

            <label for="capacite">Capacite</label>
            <input type="number" name="capacite" id="capacite" min="1" value="<?= (int) $activite['capacite'] ?>" required><br>

            <label for="ref_categorie">Catégorie</label>
            <select name="ref_categorie" id="ref_categorie" required>
                <?php foreach ($categories as $categorie): ?>
                        <option value="<?= (int) $categorie['id_categorie'] ?>" <?= $categorie['id_categorie'] == $activite['ref_categorie'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                <?php endforeach; ?>
            </select><br>
            <button type="submit">Enregistre</button>
        </form>

    <?php endif; ?>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
