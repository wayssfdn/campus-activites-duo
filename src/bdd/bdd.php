<?php

$serveur = "localhost";
$nomBDD = "wse_boite_a_idée";
$utilisateur = "ways";
$motDePasse = "admin";
$dsn = "mysql:host=" . $serveur
    . ";dbname=" . $nomBDD
    . ";charset=utf8mb4";

$pdo = new PDO($dsn, $utilisateur, $motDePasse);
$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

