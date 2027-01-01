<?php
session_start();
require __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["email"]) &&
        isset($_POST["mot_de_passe"])) {

        $email = trim($_POST["email"]);
        $mot_de_passe = $_POST["mot_de_passe"];


        $sql = "SELECT id_compte, nom, prenom, mot_de_passe FROM compte WHERE email = :email";
        $req = $pdo->prepare($sql);
        $req->execute(["email" => $email]);
        $compte = $req->fetch();


        if ($compte && password_verify($mot_de_passe, $compte["mot_de_passe"])) {
            session_regenerate_id(true);
            $_SESSION["compte_id"] = $compte["id_compte"];
            $_SESSION["nom"] = $compte["nom"];
            $_SESSION["prenom"] = $compte["prenom"];

            header('Location: ../../public/index.php', true, 302);
            exit();
        }
    }
}


header('Location: ../../public/connexion.php?erreur=1', true, 302);
exit();