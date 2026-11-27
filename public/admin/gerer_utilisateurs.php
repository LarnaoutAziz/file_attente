<?php
require_once __DIR__ . '/../../app/classes/Authentification.php';
require_once __DIR__ . '/../../app/classes/Utilisateur.php';

header('Content-Type: text/html; charset=utf-8');

// Démarrer la session
Authentification::demarrerSession();

// Vérifier si administrateur
if (!Authentification::estAdmin()) {
    header("Location: ../connexion.php");
    exit;
}

$utilisateur = new Utilisateur();
$message = "";

/* ======================================================
    ACTIONS ADMIN
====================================================== */
if (isset($_GET['action'], $_GET['id'])) {

    $id = intval($_GET['id']);

    // Désactiver un utilisateur
    if ($_GET['action'] === 'desactiver') {
        if ($utilisateur->desactiver($id)) {
            $message = "L'utilisateur a été désactivé.";
        }
    }

    // Activer un utilisateur
    if ($_GET['action'] === 'activer') {

        $sql = "UPDATE utilisateurs SET actif = 1 WHERE id_utilisateur = ?";
        $stmt = $utilisateur->getPDO()->prepare($sql);

        if ($stmt->execute([$id])) {
            $message = "L'utilisateur a été réactivé.";
        }
    }

    // Promouvoir administrateur
    if ($_GET['action'] === 'promouvoir') {

        $sql = "UPDATE utilisateurs SET id_role = 1 WHERE id_utilisateur = ?";
        $stmt = $utilisateur->getPDO()->prepare($sql);

        if ($stmt->execute([$id])) {
            $message = "Cet utilisateur est maintenant administrateur.";
        }
    }
}

/* ======================================================
    LISTE DES UTILISATEURS
====================================================== */
$liste = $utilisateur->liste();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les utilisateurs</title>

    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="../../assets/images/favicon.png">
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
        <a href="tableau_de_bord.php" class="btn btn-secondary">Tableau de bord</a>
        <a href="../deconnexion.php" class="btn btn-danger">Déconnexion</a>
    </div>

    <h2 class="text-center mb-4">Gestion des utilisateurs</h2>

    <?php if ($message): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php endif; ?>

    <?php if (count($liste) == 0): ?>

        <div class="alert alert-warning text-center">Aucun utilisateur trouvé.</div>

    <?php else: ?>

        <?php foreach ($liste as $u): ?>
            <div class="user-box mb-3 p-3 border rounded">

                <strong>Nom :</strong> <?= htmlspecialchars($u['nom']) ?><br>
                <strong>Email :</strong> <?= htmlspecialchars($u['email']) ?><br>

                <strong>Rôle :</strong>
                <?= $u['id_role'] == 1 ? "Administrateur" : "Utilisateur" ?><br>

                <strong>Statut :</strong>
                <?= $u['actif'] == 1 ? "Compte actif" : "Compte désactivé" ?><br>

                <small>Créé le : <?= $u['date_creation'] ?></small>

                <div class="mt-3">

                    <!-- Désactiver -->
                    <?php if ($u['actif'] == 1): ?>
                        <a href="?action=desactiver&id=<?= $u['id_utilisateur'] ?>"
                           class="btn btn-warning btn-sm">
                           <i class="bi bi-slash-circle"></i> Désactiver
                        </a>

                    <!-- Activer -->
                    <?php else: ?>
                        <a href="?action=activer&id=<?= $u['id_utilisateur'] ?>"
                           class="btn btn-success btn-sm">
                           <i class="bi bi-check-circle-fill"></i> Activer
                        </a>
                    <?php endif; ?>

                    <!-- Promouvoir -->
                    <?php if ($u['id_role'] != 1): ?>
                        <a href="?action=promouvoir&id=<?= $u['id_utilisateur'] ?>"
                           class="btn btn-primary btn-sm">
                           <i class="bi bi-person-check-fill"></i> Promouvoir admin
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
