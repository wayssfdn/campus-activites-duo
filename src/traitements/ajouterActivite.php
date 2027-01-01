<?php
session_start();
if (!isset($_SESSION['compte_id'])) {
    header('Location: ../../public/connexion.php', true, 302);
    exit();
}

require __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();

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
            header('Location: ../../public/activite_creer.php?erreur=date', true, 302);
            exit();
        }
        if ($titre != "" &&
            $description != "" &&
            $date != "" &&
            $lieu != "" &&
            $capacite > 0 &&
            $ref_categorie > 0 &&
            strtotime($date) > time()) {

            $sql = "INSERT INTO activite (titre, description, date_activite, lieu, capacite, ref_categorie, ref_compte)
                    VALUES (:titre, :description, :date, :lieu, :capacite, :ref_categorie, :ref_compte)";
            $req = $pdo->prepare($sql);
            $req->execute([
                "titre" => $titre,
                "description" => $description,
                "date" => $date,
                "lieu" => $lieu,
                "capacite" => $capacite,
                "ref_categorie" => $ref_categorie,
                "ref_compte" => $_SESSION['compte_id']
            ]);
            header('Location: ../../public/activites.php', true, 302);
            exit();
        }
    }
}
header('Location: ../../public/activite_creer.php', true, 302);
exit();