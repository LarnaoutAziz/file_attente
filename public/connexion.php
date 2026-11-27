<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/../app/classes/Utilisateur.php';
require_once __DIR__ . '/../app/classes/Validateur.php';
require_once __DIR__ . '/../app/classes/Authentification.php';
require_once __DIR__ . '/../app/services/CookieService.php';

// Démarrer session + auto-login via cookie
Authentification::demarrerSession();

$message = "";

// Message après inscription réussie
if (isset($_GET['inscription']) && $_GET['inscription'] === 'ok') {
    $message = "Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.";
}

// si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $remember = isset($_POST['remember']);

    if (!Validateur::emailValide($email)) {
        $message = "Adresse email non valide.";
    } elseif (!Validateur::champObligatoire($mot_de_passe)) {
        $message = "Le mot de passe est obligatoire.";
    } else {

        $utilisateur = new Utilisateur();
        $resultat = $utilisateur->connecter($email, $mot_de_passe);

        if (is_array($resultat)) {

            // Connexion classique (session)
            Authentification::connecterUtilisateur($resultat);

            // Gestion du cookie "se souvenir de moi"
            if ($remember) {
                $token = CookieService::genererTokenConnexion($resultat['id_utilisateur']);
                CookieService::creerCookieRemember($token);
            }

            // Redirection selon rôle
            if ($resultat['id_role'] == 1) {
                header("Location: admin/tableau_de_bord.php");
                exit;
            } else {
                header("Location: prendre_ticket.php");
                exit;
            }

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
    <title>Connexion</title>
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
            <h3 class="text-center mb-4"> Connexion </h3>

            <?php if ($message): ?>
                <div class="alert alert-info"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Adresse email :</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe :</label>
                    <input type="password" name="mot_de_passe" class="form-control" required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-door-open"></i> Se connecter
                </button>
            </form>

            <p class="mt-3 text-center">
                Pas de compte ?
                <a href="inscription.php">Créez un compte</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
