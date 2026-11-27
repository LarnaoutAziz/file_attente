<?php

class CookieService {

    // Créer un token sécurisé et l'enregistrer dans la base
    public static function genererTokenConnexion($id_utilisateur) {
        $pdo = (new BaseDeDonnees())->connecter();

        $token = bin2hex(random_bytes(32));

        $sql = "UPDATE utilisateurs SET remember_token = ? WHERE id_utilisateur = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$token, $id_utilisateur]);

        return $token;
    }

    // Créer le cookie remember
    public static function creerCookieRemember($token) {
        setcookie(
            "remember_user",
            $token,
            time() + (86400 * 30), // 30 jours
            "/",
            "",
            false,
            true // HttpOnly
        );
    }

    // Lire cookie et reconnecter automatiquement
    public static function autoConnexion() {
        if (!isset($_COOKIE['remember_user'])) {
            return null;
        }

        $token = $_COOKIE['remember_user'];

        $pdo = (new BaseDeDonnees())->connecter();

        $sql = "SELECT * FROM utilisateurs WHERE remember_token = ? AND actif = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$token]);

        return $stmt->fetch();
    }
}
