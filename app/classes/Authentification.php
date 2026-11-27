<?php
require_once __DIR__ . '/../services/CookieService.php';
require_once __DIR__ . '/BaseDeDonnees.php';

class Authentification {

    /* ============================================================
        1) Démarrer la session (+ auto connexion via cookie)
    ============================================================ */
    public static function demarrerSession() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Sécuriser la session
        if (!isset($_SESSION['initié'])) {
            session_regenerate_id(true);
            $_SESSION['initié'] = true;
        }

        // Si l'utilisateur n'est pas connecté, essayer via cookie
        if (!isset($_SESSION['utilisateur']) && isset($_COOKIE['remember_user'])) {

            $user = CookieService::autoConnexion();

            if ($user) {
                $_SESSION['utilisateur'] = $user;
            }
        }
    }

    /* ============================================================
        2) Sauvegarder l’utilisateur dans la session
    ============================================================ */
    public static function connecterUtilisateur($utilisateur) {
        self::demarrerSession();

        // Sécurité : régénérer l'ID
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = $utilisateur;
    }

    /* ============================================================
        3) Déconnexion complète (session + cookie)
    ============================================================ */
    public static function deconnecter() {
        self::demarrerSession();

        // Supprimer cookie remember
        if (isset($_COOKIE['remember_user'])) {
            setcookie("remember_user", "", time() - 3600, "/");
        }

        session_destroy();
    }

    /* ============================================================
        4) Vérifier si utilisateur est connecté
    ============================================================ */
    public static function estConnecte() {
        self::demarrerSession();
        return isset($_SESSION['utilisateur']);
    }

    /* ============================================================
        5) Vérifier si admin
    ============================================================ */
    public static function estAdmin() {
        self::demarrerSession();
        return (
            isset($_SESSION['utilisateur']) &&
            $_SESSION['utilisateur']['id_role'] == 1
        );
    }

    /* ============================================================
        6) Récupérer ID utilisateur connecté
    ============================================================ */
    public static function idUtilisateur() {
        self::demarrerSession();
        return $_SESSION['utilisateur']['id_utilisateur'] ?? null;
    }

    /* ============================================================
        7) Récupérer rôle utilisateur
    ============================================================ */
    public static function role() {
        self::demarrerSession();
        return $_SESSION['utilisateur']['id_role'] ?? null;
    }
}
