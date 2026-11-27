<?php
require_once __DIR__ . '/../app/classes/Authentification.php';

Authentification::demarrerSession();
Authentification::deconnecter();

// Redirection vers la page de connexion
header("Location: connexion.php");
exit;





