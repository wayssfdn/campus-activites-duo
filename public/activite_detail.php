<?php
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$activite = false;
if ($id) {
    $req = $pdo->prepare('SELECT id, titre, description, date_activite, lieu, capacite, etat
                          FROM activite
                          WHERE id = :id');
    $req->execute(['id' => $id]);
    $activite = $req->fetch();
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
            <p><strong>Capacité :</strong> <?= (int) $activite['capacite'] ?> places</p>
        <?php endif; ?>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>