# URL Shortener - Projet NoSQL PHP

Application web de raccourcissement d’URL développée en PHP dans le cadre d’un projet universitaire NoSQL.

## Technologies utilisées

- PHP 8
- Couchbase Server
- Redis
- Composer
- XAMPP

## Fonctionnalités

- Création d’URL courte
- Redirection automatique
- Statistiques des liens
- Gestion utilisateurs
- Sessions avec Redis
- Dashboard utilisateur
- Suppression des liens
- Gestion des liens anonymes expirables

## Architecture

Le projet utilise une architecture MVC simple :

- controllers
- models
- services
- views

## Base de données

### Couchbase
Utilisé pour stocker :
- liens
- utilisateurs
- statistiques

### Redis
Utilisé pour :
- sessions utilisateurs PHP

## Lancement du projet

1. Démarrer Apache
2. Démarrer Couchbase Server
3. Démarrer Redis Server
4. Ouvrir :

```text
http://localhost/url-shortener/public# URL Shortener - Projet NoSQL

## Description

Application web de raccourcissement d'URL développée en PHP dans le cadre du module NoSQL.

L'application permet de :

- Créer des liens courts à partir d'URL longues
- Gérer les utilisateurs (inscription et connexion)
- Suivre le nombre de clics
- Générer des QR Codes
- Définir une date d'expiration pour les liens
- Consulter un tableau de bord statistique
- Mettre en cache les redirections avec Redis
- Stocker les données dans Couchbase

---

## Technologies utilisées

- PHP 8
- HTML5
- CSS3
- JavaScript
- Couchbase
- Redis
- Composer

---

## Architecture du projet

```text
url-shortener/
│
├── app/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── services/
│   └── views/
│
├── public/
│   ├── assets/
│   └── index.php
│
├── vendor/
├── composer.json
└── README.md
```

---

## Fonctionnalités

### Gestion des utilisateurs

- Inscription
- Connexion
- Déconnexion
- Gestion de session

### Gestion des liens

- Création de liens courts
- Personnalisation du code court
- Modification des liens
- Suppression des liens
- Copie rapide du lien

### Expiration des liens

- Utilisateur anonyme :
  - Expiration automatique après 30 jours

- Utilisateur connecté :
  - Jamais
  - 7 jours
  - 30 jours
  - 90 jours

### Statistiques

- Nombre total de liens
- Nombre total de clics
- Historique des liens créés

### QR Code

- Génération automatique d'un QR Code pour chaque lien

### Redis

- Mise en cache des redirections
- Amélioration des performances

### Couchbase

- Stockage des utilisateurs
- Stockage des liens
- Requêtes N1QL

---

## Installation

### 1. Cloner le projet

```bash
git clone https://github.com/VOTRE_USERNAME/url-shortener.git
```

### 2. Accéder au dossier

```bash
cd url-shortener
```

### 3. Installer les dépendances

```bash
composer install
```

### 4. Démarrer Couchbase

Créer le bucket :

```text
url_shortener
```

### 5. Démarrer Redis

Vérifier que Redis est actif :

```bash
redis-cli ping
```

Résultat attendu :

```text
PONG
```

### 6. Configurer l'application

Modifier :

```text
app/config/config.php
```

Exemple :

```php
'base_url' => 'http://localhost/url-shortener/public'
```

### 7. Lancer l'application

Ouvrir :

```text
http://localhost/url-shortener/public
```

---

## Base de données Couchbase

### Documents utilisateur

```json
{
  "type": "user",
  "username": "admin",
  "email": "admin@example.com"
}
```

### Documents lien

```json
{
  "type": "link",
  "original_url": "https://example.com",
  "short_code": "abc123",
  "clicks": 0
}
```

---

## Auteur

Projet réalisé par Wissal El Ziani dans le cadre du module NoSQL.