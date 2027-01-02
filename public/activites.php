<?php
$titrePage = 'Catalogue';
require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();
$requete = $pdo->query("SELECT id, titre, description, date_activite, lieu, capacite FROM activite
                        WHERE etat = 'ouverte' AND date_activite > NOW()
                        ORDER BY date_activite");
$activites = $requete->fetchAll();
$categories = $pdo->query('SELECT id_categorie, nom FROM categorie')->fetchAll();


require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <h1>Catalogue des activités</h1>
        <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

        <form method="get">
            <select name="categorie">
                <?php foreach ($categories as $categorie): ?>
                    <option>
                        <p>activites.php?categorie=2</p>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if (empty($activites)): ?>
            <p class="lead">Aucune activité à venir pour le moment.</p>
        <?php else: ?>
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
        <?php endif; ?>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>