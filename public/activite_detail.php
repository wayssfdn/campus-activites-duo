<?php
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$activite = false;
if ($id) {
    $req = $pdo->prepare('SELECT activite.id, activite.titre, activite.description, activite.date_activite,
                               activite.lieu, activite.capacite, activite.etat, categorie.nom AS categorie
                                FROM activite
                                JOIN categorie ON activite.ref_categorie = categorie.id_categorie
                                WHERE activite.id = :id');
    $req->execute(['id' => $id]);
    $activite = $req->fetch();
}
$placesRestantes = 0;
if ($activite) {
    $req = $pdo->prepare('SELECT COUNT(*) FROM inscription WHERE ref_activite = :id');
    $req->execute(['id' => $id]);
    $nbInscrits = (int) $req->fetchColumn();
    $placesRestantes = $activite['capacite'] - $nbInscrits;
}

$titrePage = 'Fiche activité';
require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <a href="activites.php" class="btn btn-secondary mb-3">Retour au catalogue</a>

        <?php if (!$activite): ?>
            <p class="lead">Cette activité n'existe pas.</p>
        <?php else: ?>
            <h1><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h1>

            <?php if ($activite['etat'] === 'annulee'): ?>
                <p class="text-danger">Cette activité a été annulée.</p>
            <?php endif; ?>

            <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Date :</strong> <?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></p>
            <p><strong>Lieu :</strong> <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Places :</strong> <?= (int) $activite['capacite'] ?> au total, <?= (int) $placesRestantes ?> restante(s)</p>
            <p><strong>Catégorie :</strong> <?= htmlspecialchars($activite['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>