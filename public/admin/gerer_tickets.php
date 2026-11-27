<?php
require_once __DIR__ . '/../../app/classes/Authentification.php';
require_once __DIR__ . '/../../app/classes/Ticket.php';

Authentification::demarrerSession();

// Vérifier si admin
if (!Authentification::estAdmin()) {
    header("Location: ../connexion.php");
    exit;
}

$ticket = new Ticket();
$message = "";

/*-----------------------------
    ACTIONS ADMIN
------------------------------*/
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id_ticket = intval($_GET['id']);

    // Traiter ticket
    if ($_GET['action'] === 'traiter') {
        if ($ticket->traiter($id_ticket)) {
            $message = "Le ticket a été marqué comme traité.";
        }
    }

    // Annuler ticket
    if ($_GET['action'] === 'annuler') {
        $sql = "UPDATE tickets SET statut = 'annule' WHERE id_ticket = ?";
        $stmt = $ticket->getPDO()->prepare($sql);
        $stmt->execute([$id_ticket]);
        $message = "Le ticket a été annulé.";
    }
}

/*-----------------------------
    FILTRAGE
------------------------------*/

// Méthode propre et POO
$tickets = $ticket->filtrerTickets($_GET['filtre'] ?? 'tous');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les tickets</title>

    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="../../assets/images/favicon.png">
</head>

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
        <a href="tableau_de_bord.php" class="btn btn-secondary"><i class="bi bi-speedometer"></i> Tableau de bord</a>
        <a href="../deconnexion.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>

    <h2 class="text-center mb-4">Gestion des tickets</h2>

    <?php if ($message): ?>
        <div class="alert alert-success text-center"><?= $message ?></div>
    <?php endif; ?>

    <!-- Filtrage -->
    <form method="GET" class="mb-4">
        <div class="row gx-2">
            <div class="col-md-4">
                <select name="filtre" class="form-control">
                    <option value="tous">Tous les tickets</option>
                    <option value="attente">En attente</option>
                    <option value="appele">Appelés</option>
                    <option value="traite">Traités</option>
                    <option value="annule">Annulés</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button>
            </div>
        </div>
    </form>

    <!-- Liste tickets -->
    <?php if (count($tickets) == 0): ?>
        <div class="alert alert-info">Aucun ticket trouvé.</div>

    <?php else: ?>
        <?php foreach ($tickets as $t): ?>
            <div class="ticket-box">

                <strong>Code ticket :</strong> <?= $t['code_ticket'] ?><br>
                <strong>Statut : </strong>
                <?= 
                    $t['statut']=='en_attente' ? "En attente" :
                    ($t['statut']=='appele' ? "Appelé" :
                    ($t['statut']=='traite' ? "Traité" : "Annulé"))
                ?>
                <br>

                <small>Créé le : <?= $t['date_creation'] ?></small><br>

                <?php if ($t['date_appel']): ?>
                    <small>Appelé le : <?= $t['date_appel'] ?></small><br>
                <?php endif; ?>

                <?php if ($t['date_traitement']): ?>
                    <small>Traité le : <?= $t['date_traitement'] ?></small><br>
                <?php endif; ?>

                <div class="mt-2">
                    <?php if ($t['statut'] == 'en_attente'): ?>
                        <a href="?action=traiter&id=<?= $t['id_ticket'] ?>" class="btn btn-success btn-sm">
                            <i class="bi bi-check-circle"></i> Traiter
                        </a>

                        <a href="?action=annuler&id=<?= $t['id_ticket'] ?>" class="btn btn-danger btn-sm">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
