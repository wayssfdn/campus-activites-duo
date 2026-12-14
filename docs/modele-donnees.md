# Modèle de données - Portail des activités du campus

Schéma validé par le professeur le 14/12/2026. Le MCD est dans `docs/mcd.png`.

## Modèle relationnel

```
categorie   (id_categorie, nom)
compte      (id_compte, nom, prenom, email, mot_de_passe)
activite    (id_activite, titre, description, date_activite, lieu, capacite, etat, #ref_categorie, #ref_compte)
inscription (id_inscription, date_inscription, #ref_compte, #ref_activite)
```

- Clés primaires : `id_categorie`, `id_compte`, `id_activite`, `id_inscription`
- Clés étrangères (#) : `activite.ref_categorie` → `categorie`, `activite.ref_compte` → `compte`, `inscription.ref_compte` → `compte`, `inscription.ref_activite` → `activite`
- Contraintes d'unicité : `compte.email`, `categorie.nom`, et le couple `(inscription.ref_compte, inscription.ref_activite)`

## Dictionnaire des données

### Table categorie

| Champ | Signification | Type | Contraintes |
|---|---|---|---|
| id_categorie | Identifiant de la catégorie | INT | Clé primaire, auto-incrément |
| nom | Nom de la catégorie | VARCHAR(50) | Obligatoire, unique |

### Table compte

| Champ | Signification | Type | Contraintes |
|---|---|---|---|
| id_compte | Identifiant du compte | INT | Clé primaire, auto-incrément |
| nom | Nom du membre | VARCHAR(50) | Obligatoire |
| prenom | Prénom du membre | VARCHAR(50) | Obligatoire |
| email | Adresse e-mail du membre | VARCHAR(255) | Obligatoire, unique |
| mot_de_passe | Mot de passe haché (password_hash) | VARCHAR(255) | Obligatoire |

### Table activite

| Champ | Signification | Type | Contraintes |
|---|---|---|---|
| id_activite | Identifiant de l'activité | INT | Clé primaire, auto-incrément |
| titre | Nom public de l'activité | VARCHAR(120) | Obligatoire |
| description | Présentation de l'activité | TEXT | Obligatoire |
| date_activite | Date et heure du rendez-vous | DATETIME | Obligatoire, dans le futur à la création |
| lieu | Lieu du rendez-vous | VARCHAR(120) | Obligatoire |
| capacite | Nombre maximal de participants | INT | Obligatoire, > 0 |
| etat | État de l'activité | VARCHAR(20) | Obligatoire, `ouverte` ou `annulee`, par défaut `ouverte` |
| ref_categorie | Catégorie de l'activité | INT | Clé étrangère → categorie, obligatoire |
| ref_compte | Organisateur (compte créateur) | INT | Clé étrangère → compte, obligatoire |

### Table inscription

| Champ | Signification | Type | Contraintes |
|---|---|---|---|
| id_inscription | Identifiant de l'inscription | INT | Clé primaire, auto-incrément |
| date_inscription | Date et heure de l'inscription | DATETIME | Obligatoire, par défaut la date du jour |
| ref_compte | Membre inscrit | INT | Clé étrangère → compte, obligatoire |
| ref_activite | Activité concernée | INT | Clé étrangère → activite, obligatoire |
| (ref_compte, ref_activite) | Le couple compte / activité | | Unique : pas de double inscription |

## Choix de conception

- **Annulation** : une activité annulée n'est pas supprimée, son `etat` passe à `annulee`. Elle reste visible pour les inscrits et n'accepte plus d'inscription.
- **Places restantes** : elles ne sont pas stockées, on les calcule : `capacite` - nombre d'inscriptions de l'activité.
- **Retrouver les participants d'une activité** : on cherche dans `inscription` les lignes avec son `ref_activite`, puis on fait une jointure avec `compte`.
- **Empêcher la double inscription** : le couple `(ref_compte, ref_activite)` est unique dans `inscription`. La base refuse une 2e ligne identique.
