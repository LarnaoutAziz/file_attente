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

$ticketGenere = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_utilisateur = $_SESSION['utilisateur']['id_utilisateur'];

    $ticket = new Ticket();
    $ticketGenere = $ticket->creerTicket($id_utilisateur);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta charset="UTF-8">
    <title>Prendre un ticket</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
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
        <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
    </div>

    <h2 class="text-center mb-4">Prendre un ticket </h2>

    <div class="col-md-6 mx-auto">

        <?php
header('Content-Type: text/html; charset=utf-8'); if ($ticketGenere): ?>
            <div class="alert alert-success text-center">
                <h4>Votre ticket :</h4>
                <h1 class="display-4"><?= $ticketGenere ?></h1>
                <p>Veuillez patienter, votre numéro sera appelé.</p>

                <a href="file_attente.php" class="btn btn-primary w-100 mt-3">
                    Voir la file d’attente
                </a>
            </div>
        <?php
header('Content-Type: text/html; charset=utf-8'); else: ?>

            <div class="card shadow p-4">

                <form method="POST">
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        Générer mon ticket  <i class="bi bi-ticket-perforated"></i> 
                    </button>
                </form>

            </div>

        <?php
header('Content-Type: text/html; charset=utf-8'); endif; ?>

    </div>

</div>

</body>
</html>






