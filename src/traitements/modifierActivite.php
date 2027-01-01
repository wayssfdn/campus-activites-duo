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
    if (isset($_POST["titre"]) &&
        isset($_POST["description"]) &&
        isset($_POST["date"]) &&
        isset($_POST["lieu"]) &&
        isset($_POST["capacite"]) &&
        isset($_POST["ref_categorie"])) {

        $titre = trim($_POST["titre"]);
        $description = trim($_POST["description"]);
        $date = trim($_POST["date"]);
        $lieu = trim($_POST["lieu"]);
        $capacite = (int) $_POST["capacite"];
        $ref_categorie = (int) $_POST["ref_categorie"];
        if (strtotime($date) <= time()) {
            header('Location: ../../public/activite_modifier.php?id=' . $id . '&erreur=date', true, 302);
            exit();
        }

        if ($id > 0 &&
            $titre != "" &&
            $description != "" &&
            $date != "" &&
            $lieu != "" &&
            $capacite > 0 &&
            $ref_categorie > 0 &&
            strtotime($date) > time()) {


            $req = $pdo->prepare('SELECT COUNT(*) FROM inscription WHERE ref_activite = :id');
            $req->execute(['id' => $id]);
            $nbInscrits = (int) $req->fetchColumn();

            if ($capacite < $nbInscrits) {
                header('Location: ../../public/activite_modifier.php?id=' . $id . '&erreur=capacite', true, 302);
                exit();
            }
            $sql = "UPDATE activite 
                    SET titre = :titre, description = :description, date_activite = :date_activite, lieu = :lieu, capacite = :capacite, ref_categorie = :ref_categorie  
                    WHERE ref_compte = :compte AND id = :id";
            $req = $pdo->prepare($sql);
            $req->execute([
                "titre" => $titre,
                "description" => $description,
                "date_activite" => $date,
                "lieu" => $lieu,
                "capacite" => $capacite,
                "ref_categorie" => $ref_categorie,
                "compte" => $_SESSION['compte_id'],
                "id" => $id
            ]);
            header('Location: ../../public/mes_activites.php', true, 302);
            exit();
        }
    }
}
header('Location: ../../public/activite_modifier.php?id='.$id, true, 302);
exit();