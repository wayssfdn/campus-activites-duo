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
if ($id) {
    $req = $pdo->prepare('SELECT id, titre FROM activite WHERE ref_compte = :compte AND id = :id');
    $req->execute(['compte' => $_SESSION['compte_id'], 'id' => $id]);
    $activite = $req->fetch();
}

$inscrits = [];
if ($activite) {
    $req = $pdo->prepare('SELECT compte.nom, compte.prenom, compte.email, inscription.date_inscription
                          FROM inscription
                          JOIN compte ON inscription.ref_compte = compte.id_compte
                          WHERE inscription.ref_activite = :id');
    $req->execute(['id' => $id]);
    $inscrits = $req->fetchAll();
}

$titrePage = 'Inscrits';
require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <?php if (!$activite): ?>
            <p>Activité introuvable, ou elle ne vous appartient pas.</p>
        <?php else: ?>
            <h1>Inscrits à : <?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h1>

            <?php if (empty($inscrits)): ?>
                <p>Personne n'est encore inscrit à cette activité.</p>
            <?php else: ?>
                <p><?= count($inscrits) ?> inscrit(s)</p>
                <?php foreach ($inscrits as $inscrit): ?>
                    <p>
                        <?= htmlspecialchars($inscrit['prenom'], ENT_QUOTES, 'UTF-8') ?>
                        <?= htmlspecialchars($inscrit['nom'], ENT_QUOTES, 'UTF-8') ?>
                        · <?= htmlspecialchars($inscrit['email'], ENT_QUOTES, 'UTF-8') ?>
                        · inscrit le <?= date('d/m/Y à H\hi', strtotime($inscrit['date_inscription'])) ?>
                    </p>
                <?php endforeach; ?>
            <?php endif; ?>

        <?php endif; ?>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>