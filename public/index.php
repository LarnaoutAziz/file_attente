<?php header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../app/classes/Authentification.php';
Authentification::demarrerSession();

if (Authentification::estConnecte()) {

    if ($_SESSION['utilisateur']['id_role'] == 1) {
        header("Location: admin/tableau_de_bord.php");
        exit;
    } else {
        header("Location: prendre_ticket.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil — Système e File d’Attente</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>
<header style="width: 100%; padding: 10px 20px; background: #fff; position: fixed; top: 0; left: 0; z-index: 1000;">
    <a href="/index.php">
        <img src="../assets/images/logo.png" 
             alt="Logo File d'Attente"
             style="height: 50px; width: auto;">
    </a>
</header>

<!-- Pour que le contenu ne passe pas derrière le header -->
<div style="height: 80px;"></div>

<div class="container page-container text-center">

    <h1 class="mb-3">Système de File d’Attente</h1>
    <p class="mb-4">Plateforme de gestion professionnelle des files</p>

    <div class="card p-4 col-md-6 mx-auto">
        <a href="connexion.php" class="btn btn-primary btn-lg w-100 mb-3"><i class="bi bi-box-arrow-in-right"></i> Se connecter</a>
        <a href="inscription.php" class="btn btn-outline-primary btn-lg w-100"><i class="bi bi-person-plus"></i> Créer un compte</a>
    </div>

</div>


</body>
</html>






