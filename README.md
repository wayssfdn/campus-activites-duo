Projet : Portail des activités du campus <br>
Auteur :  Mattias SAINVE--MORALES et Ways SAIFOUDINE <br>
Besoin : Permettre aux etudiants de consulter les ateliers et evenements du campus. Le site permettra de s'inscrire aux ateliers. Lancer le serveur : php -S localhost:8000 -t public Bienvenue sur le campus. Inscrivez-vous bientot. <br>
Installation : <br> 
copier config/connexion.exemple.php en config/connexion.local.php <br>
<br>
Avant de commencer : Toujours faire 'git pull --no-rebase --no-edit origin main' <br>
Apres : Une fois la séance terminé faire 'push origin main '<br>
Phrase de présentation : Participez aux ateliers du campus.<br>
<br>
Installation de la base de donnée : <br>
1. Importer sql/01_activite.sql (crée la base et les 4 activités)<br>
2. Importer sql/02_evolution.sql (ajoute les catégories, les comptes et les inscriptions)<br>
3. Les 4 activités de départ sont rattachées à la catégorie Général et au compte de démonstration (id 1)<br>
4. Copier config/connexion.exemple.php en config/connexion.local.php et y mettre ses identifiants<br>
<br>
