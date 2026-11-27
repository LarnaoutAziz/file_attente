<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../app/classes/Authentification.php';
require_once __DIR__ . '/../app/classes/Ticket.php';

Authentification::demarrerSession();

// Vérifier si connecté
if (!Authentification::estConnecte()) {
    header("Location: connexion.php");
    exit;
}

$ticket = new Ticket();
$file = $ticket->fileAttente();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta charset="UTF-8">
    <title>File d’attente</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">

    <!-- Rafraîchissement automatique : toutes les 5 secondes -->
    <meta http-equiv="refresh" content="5">

    <style>
        .ticket-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-left: 5px solid #0d6efd;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<header style="width: 100%; padding: 10px 20px; background: #fff; position: fixed; top: 0; left: 0; z-index: 1000;">
    <a href="/index.php">
        <img src="../assets/images/logo.png" 
             alt="Logo File d'Attente"
             style="height: 50px; width: auto;">
    </a>
</header>

<!-- Pour que le contenu ne passe pas derrière le header -->
<div style="height: 80px;"></div>

<div class="container mt-4">

    <div class="text-end">
        <a href="prendre_ticket.php" class="btn btn-primary">Prendre un ticket </a>
        <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
    </div>

    <h2 class="text-center my-4">File d’attente <i class="bi bi-hourglass-split"></i></h2>

    <div class="col-md-8 mx-auto">

        <?php
header('Content-Type: text/html; charset=utf-8'); if (count($file) === 0): ?>
            <div class="alert alert-info text-center">
                Aucun ticket en attente.
            </div>

        <?php
header('Content-Type: text/html; charset=utf-8'); else: ?>

            <?php
header('Content-Type: text/html; charset=utf-8');
            // Premier ticket (prochain appelé)
            $prochain = $file[0];
            ?>

            <div class="alert alert-success text-center p-4">
                <h4>Prochain ticket appelé :</h4>
                <h1 class="display-5"><?= $prochain['code_ticket'] ?></h1>
            </div>

            <h4 class="mt-4 mb-3">Liste des tickets en attente :</h4>

            <?php
header('Content-Type: text/html; charset=utf-8'); foreach ($file as $t): ?>
                <div class="ticket-box">
                    <strong>Ticket :</strong> <?= $t['code_ticket'] ?><br>
                    <strong>État :</strong>
                    <?php
header('Content-Type: text/html; charset=utf-8');
                    if ($t['statut'] == 'en_attente') echo "En attente";
                    if ($t['statut'] == 'appele') echo "Appelé";
                    if ($t['statut'] == 'traite') echo "Traité";
                    if ($t['statut'] == 'annule') echo "Annulé";
                    ?>
                    <br>
                    <small>Créé le : <?= $t['date_creation'] ?></small>
                </div>
            <?php
header('Content-Type: text/html; charset=utf-8'); endforeach; ?>

        <?php
header('Content-Type: text/html; charset=utf-8'); endif; ?>

    </div>

</div>

</body>
</html>






