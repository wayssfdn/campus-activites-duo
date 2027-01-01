<?php
session_start();
if (!isset($_SESSION['compte_id'])) {
    header('Location: connexion.php', true, 302);
    exit();
}

require __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$req = $pdo->prepare('SELECT id, titre, description, date_activite, lieu, capacite, etat
                      FROM activite
                      WHERE ref_compte = :compte');
$req->execute(['compte' => $_SESSION['compte_id']]);
$activites = $req->fetchAll();

$titrePage = 'Mes activités';
require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <h1>Mes activités</h1>
        <div class="catalogue row g-3">
            <?php foreach ($activites as $activite): ?>
                <article class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                            <p class="mb-0"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                            <p class="mb-0">État : <?= htmlspecialchars($activite['etat'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a class="btn btn-sm btn-outline-light mt-2" href="activite_modifier.php?id=<?= (int) $activite['id'] ?>">Modifier</a>
                            <a class="btn btn-sm btn-outline-light mt-2" href="activite_inscrits.php?id=<?= (int) $activite['id'] ?>">voir les inscrits</a>


                            <form method="post" action="../src/traitements/annulerActivite.php">
                                <input type="hidden" name="id" value="<?= (int) $activite['id'] ?>">
                                <button type="submit">Annuler</button>
                            </form>
                            
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>