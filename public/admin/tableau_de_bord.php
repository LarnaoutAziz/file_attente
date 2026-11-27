<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../../app/classes/Authentification.php';
require_once __DIR__ . '/../../app/classes/Ticket.php';
require_once __DIR__ . '/../../app/services/HorlogeService.php';
$horloge = new HorlogeService();
$heure = $horloge->obtenirHeure();


Authentification::demarrerSession();

// Vérifier que c’est un admin
if (!Authentification::estAdmin()) {
    header("Location: ../connexion.php");
    exit;
}

$ticket = new Ticket();
$prochain = null;
$message = "";

// Si admin clique sur "Appeler le prochain ticket"
if (isset($_POST['appeler'])) {
    $prochain = $ticket->appelerProchain();

    if ($prochain) {
        $message = "Prochain ticket appelé : " . $prochain['code_ticket'];
    } else {
        $message = "Aucun ticket en attente.";
    }
}

// Récupérer file d’attente actuelle
$fileAttente = $ticket->fileAttente();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Administrateur</title>
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="../../assets/images/favicon.png">
    <style>
        .server-clock-badge {
            position: fixed;
            top: 12px;
            right: 12px;
            z-index: 2000;
            font-size: 1.6rem;
            font-weight: 700;
            padding: 0.5rem 0.75rem;
            border-radius: 0.35rem;
        }

        @media (max-width: 576px) {
            .server-clock-badge {
                top: 8px;
                right: 8px;
                font-size: 1.05rem;
                font-weight: 700;
            }
        }
    </style>
</head>

<body class="bg-light">
<body class="bg-light">
<header style="width: 100%; padding: 10px 20px; background: #fff; position: fixed; top: 0; left: 0; z-index: 1000;">
    <a href="/index.php">
        <img src="../../assets/images/logo.png" 
             alt="Logo File d'Attente"
             style="height: 50px; width: auto;">
    </a>
</header>

<!-- Pour que le contenu ne passe pas derrière le header -->
<div style="height: 80px;"></div>
    

<div class="container mt-4">

    <div class="text-end mb-3">
        <a href="gerer_utilisateurs.php" class="btn btn-info">Gérer utilisateurs</a>
        <a href="gerer_tickets.php" class="btn btn-info">Gérer tickets</a>
        <a href="../file_attente.php" class="btn btn-secondary">Vue utilisateur</a>
        <a href="../deconnexion.php" class="btn btn-danger">Déconnexion</a>
    </div>

    <h2 class="mb-4 text-center">Tableau de bord – Administrateur</h2>

    <div class="text-center mb-3">
        <span class="badge bg-secondary p-2 server-clock-badge"><span id="server-clock"><?= htmlspecialchars($heure) ?></span></span>
    </div>

    <?php
header('Content-Type: text/html; charset=utf-8'); if ($message): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php
header('Content-Type: text/html; charset=utf-8'); endif; ?>

    <div class="card p-4 shadow">

        <h4 class="mb-3"> Appeler le prochain ticket</h4>

        <form method="POST">
            <button type="submit" name="appeler" class="btn btn-primary btn-lg w-100">
                📢 Appeler le prochain numéro
            </button>
        </form>

        <hr class="my-4">

        <h4 class="mb-3">Tickets en attente :</h4>

        <?php
header('Content-Type: text/html; charset=utf-8'); if (count($fileAttente) == 0): ?>
            <div class="alert alert-info">Aucun ticket dans la file d’attente.</div>

        <?php
header('Content-Type: text/html; charset=utf-8'); else: ?>

            <?php
header('Content-Type: text/html; charset=utf-8'); foreach ($fileAttente as $t): ?>
                <div class="ticket-box">
                    <strong>Ticket :</strong> <?= $t['code_ticket'] ?><br>
                    <strong>Statut :</strong>
                    <?php
header('Content-Type: text/html; charset=utf-8');
                    if ($t['statut'] == 'en_attente') echo "En attente";
                    if ($t['statut'] == 'appele') echo "Appelé";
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

<?php
header('Content-Type: text/html; charset=utf-8'); include __DIR__ . '/../includes/footer.php'; ?>

<script>
    (function(){
        function fetchTime(){
            var xhr = new XMLHttpRequest();
            xhr.open('GET','heure.php',true);
            xhr.onreadystatechange = function(){
                if(xhr.readyState===4 && xhr.status===200){
                    var el = document.getElementById('server-clock');
                    if(el) el.textContent = xhr.responseText;
                }
            };
            xhr.send();
        }
        fetchTime();
        setInterval(fetchTime, 10000);
    })();
</script>

</body>
</html>




