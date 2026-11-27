<?php
require_once __DIR__ . '/BaseDeDonnees.php';

class Utilisateur {

    private $pdo;

    public function __construct() {
        $db = new BaseDeDonnees();
        $this->pdo = $db->connecter();
    }

    // ======================================================
    //  ACCÈS PDO (IMPORTANT POUR ADMIN)
    // ======================================================
    public function getPDO() {
        return $this->pdo;
    }

    // ======================================================
    //  INSCRIPTION UTILISATEUR
    // ======================================================
    public function inscrire($nom, $email, $mot_de_passe) {

        // Vérifier si email existe
        $requete = $this->pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $requete->execute([$email]);

        if ($requete->rowCount() > 0) {
            return "Cet email est déjà utilisé.";
        }

        // Hachage du mot de passe
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        // Insertion
        $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, id_role)
                VALUES (?, ?, ?, 2)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nom, $email, $mot_de_passe_hash]);
    }

    // ======================================================
    //  CONNEXION
    // ======================================================
    public function connecter($email, $mot_de_passe) {

        $sql = "SELECT * FROM utilisateurs WHERE email = ? AND actif = 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);

        $utilisateur = $stmt->fetch();

        if (!$utilisateur) {
            return "Email introuvable ou compte désactivé.";
        }

        if (!password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            return "Mot de passe incorrect.";
        }

        return $utilisateur;
    }

    // ======================================================
    //  RÉCUPÉRER UN UTILISATEUR PAR ID
    // ======================================================
    public function obtenirUtilisateur($id_utilisateur) {
        $sql = "SELECT * FROM utilisateurs WHERE id_utilisateur = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_utilisateur]);
        return $stmt->fetch();
    }

    // ======================================================
    //  DÉSACTIVER
    // ======================================================
    public function desactiver($id_utilisateur) {
        $sql = "UPDATE utilisateurs SET actif = 0 WHERE id_utilisateur = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id_utilisateur]);
    }

    // ======================================================
    //  ACTIVER (MANQUAIT DANS TON FICHIER)
    // ======================================================
    public function activer($id_utilisateur) {
        $sql = "UPDATE utilisateurs SET actif = 1 WHERE id_utilisateur = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id_utilisateur]);
    }

    // ======================================================
    //  PROMOUVOIR ADMIN (MANQUAIT AUSSI)
    // ======================================================
    public function promouvoir($id_utilisateur) {
        $sql = "UPDATE utilisateurs SET id_role = 1 WHERE id_utilisateur = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id_utilisateur]);
    }

    // ======================================================
    //  LISTE DES UTILISATEURS
    // ======================================================
    public function liste() {
        $sql = "SELECT * FROM utilisateurs ORDER BY date_creation DESC";
        return $this->pdo->query($sql)->fetchAll();
    }
}
