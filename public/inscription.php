<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../app/classes/Utilisateur.php';
require_once __DIR__ . '/../app/classes/Validateur.php';
require_once __DIR__ . '/../app/classes/Authentification.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    if (!Validateur::champObligatoire($nom)) {
        $message = "Le nom est obligatoire.";
    } elseif (!Validateur::emailValide($email)) {
        $message = "L'adresse email n'est pas valide.";
    } elseif (!Validateur::motDePasseValide($mot_de_passe)) {
        $message = "Le mot de passe doit contenir au minimum 6 caractères.";
    } else {
        // Inscription
        $utilisateur = new Utilisateur();
        $resultat = $utilisateur->inscrire($nom, $email, $mot_de_passe);

        if ($resultat === true) {
            header("Location: connexion.php?inscription=ok");
            exit;
        } else {
            $message = $resultat;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta charset="UTF-8">
    <title>Inscription</title>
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

<div class="container mt-5">
    <div class="col-md-5 mx-auto">
        <div class="card shadow p-4">
            <h3 class="text-center mb-4">Créer un compte </h3>

            <?php
header('Content-Type: text/html; charset=utf-8'); if ($message): ?>
                <div class="alert alert-danger"><?= $message ?></div>
            <?php
header('Content-Type: text/html; charset=utf-8'); endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nom complet :</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Adresse email :</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe :</label>
                    <input type="password" name="mot_de_passe" class="form-control" required>
                </div>

                <button req type="submit" class="btn btn-primary w-100"><i class="bi bi-person-check"></i> Créer un compte </button>
            </form>

            <p class="mt-3 text-center">
                Déjà inscrit ?
                <a href="connexion.php">Connexion</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>






