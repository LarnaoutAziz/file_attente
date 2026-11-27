📌 Système de File d’Attente — Projet Web

Site en ligne : https://file-attente.wuaze.com

📖 Description

Ce projet est une application web permettant la gestion d’une file d’attente numérique.
Il contient deux espaces :

Espace Utilisateur :

Créer un compte

Se connecter

Prendre un ticket

Voir son ticket et sa position dans la file

Espace Administrateur :

Tableau de bord en temps réel

Gestion des tickets

Gestion des utilisateurs (activer/désactiver/promouvoir admin)

Système de sessions + cookies (connexion persistante)

Le site dispose d’un design responsive, d’un logo personnalisé, et d’un mode sécurisé avec sessions + tokens.

🏗️ Technologies utilisées

PHP 8+

MySQL

HTML / CSS / Bootstrap 5

InfinityFree Hosting (production)

WAMP (développement local)

Sessions & Cookies

PDO pour la sécurité SQL

📂 Architecture du projet
/www
│── app/
│   └── classes/
│   │    ├── Authentification.php
│   │    ├── BaseDeDonnees.php
│   │    ├── Utilisateur.php
│   │    ├── Validateur.php
│   │    ├── Ticket.php
│   └── services/
│      ├── CookieService.php
│      ├── HorlogeService.php
│
│── public/
|   |── index.php
│   ├── connexion.php
│   ├── inscription.php
│   ├── prendre_ticket.php
│   ├── file_attente.php
│   ├── deconnexion.php
│   └── admin/
│   │    ├── tableau_de_bord.php
│   │    ├── gerer_utilisateurs.php
│   │    ├── gerer_tickets.php
│   │    └── heure.php
│   ├─── includes/
│       ├── footer.php
│
│── assets/
│   ├── css/
│       ├── style.css
│   └── images/
│       ├── logo.png
│       ├── favicon.png

Maquette Figma: https://www.figma.com/site/83AMFg6KLN5GUHUTWxGzIR/File-attente?node-id=0-1&t=skDhNw3PxzL6YZhl-1