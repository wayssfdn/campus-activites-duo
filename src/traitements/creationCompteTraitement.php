<?php
require __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nom"]) &&
        isset($_POST["prenom"]) &&
        isset($_POST["email"]) &&
        isset($_POST["mot_de_passe"])) {

        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $email = trim($_POST["email"]);
        $mot_de_passe = $_POST["mot_de_passe"];


            if ($nom != "" &&
                $prenom != "" &&
                filter_var($email, FILTER_VALIDATE_EMAIL) &&
                $mot_de_passe != "") {


                $sql = "SELECT id_compte FROM compte WHERE email = :email";
                $req = $pdo->prepare($sql);
                $req->execute(["email" => $email]);
                $existe = $req->fetch();


                if (!$existe) {
                    $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe)
                        VALUES (:nom, :prenom, :email, :mot_de_passe)";
                    $req = $pdo->prepare($sql);
                    $req->execute([
                        "nom" => $nom,
                        "prenom" => $prenom,
                        "email" => $email,
                        "mot_de_passe" => password_hash($mot_de_passe, PASSWORD_DEFAULT)
                    ]);
                }
            }
    }
}

header('Location: ../../public/creer_un_compte.php', true, 302);
exit();