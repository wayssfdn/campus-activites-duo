<?php
$titrePage = 'Catalogue';
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();
$requete = $pdo->query("SELECT id, titre, description, date_activite, lieu, capacite FROM activite
                                WHERE etat = 'ouverte' AND date_activite > NOW() 
                                ORDER BY date_activite");

$activites = $requete->fetchAll();// Étape 1 : remplacer ce tableau de démonstration par les résultats d’une requête PDO.
require __DIR__ . '/../src/inclusions/entete.php';
?>



<?php if (!$activites): ?>
    <p class="lead">Activité introuvable...</p>
<?php else: ?>
    <main class="container py-5">
        <h1>Catalogue des activités</h1>
        <a href="index.php" class="btn btn-secondary mb-3">Retour</a>
        <div class="catalogue row g-3">
            <?php foreach ($activites as $activite): ?>
                <article class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                            <p class="mb-0"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                            <a class="btn btn-sm btn-outline-light mt-2" href="activite_detail.php?id=<?= (int) $activite['id'] ?>">Voir la fiche</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
<?php endif; ?>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
