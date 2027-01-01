<?php
session_start();
if (!isset($_SESSION['compte_id'])) {
    header('Location: ../../public/connexion.php', true, 302);
    exit();
}

require __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();
$id = (int) ($_POST["id"] ?? 0);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($id > 0 ){
        $sql = "UPDATE activite 
                SET etat = 'annulee'
                WHERE ref_compte = :compte AND id = :id  AND etat = 'ouverte' AND date_activite > NOW()";

        $req = $pdo->prepare($sql);
        $req->execute([
            "compte" => $_SESSION['compte_id'],
            "id" => $id

        ]);
        header('Location: ../../public/mes_activites.php', true, 302);
        exit();

    }
}
header('Location: ../../public/mes_activites.php', true, 302);
exit();