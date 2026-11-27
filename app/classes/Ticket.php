<?php
require_once __DIR__ . '/BaseDeDonnees.php';

class Ticket {

    private $pdo;

    public function __construct() {
        $db = new BaseDeDonnees();
        $this->pdo = $db->connecter();
    }

    // Permet d'accéder proprement au PDO depuis l'admin
    public function getPDO() {
        return $this->pdo;
    }

    /* ======================================================
        1) CRÉATION D’UN TICKET
    ====================================================== */
    public function creerTicket($id_utilisateur = null) {

        // Récupérer les paramètres
        $param = $this->pdo->query(
            "SELECT dernier_numero, prefixe FROM parametres WHERE id_parametre = 1"
        )->fetch();

        // Si aucun paramètre → on initialise automatiquement
        if (!$param) {
            $this->pdo->query("
                INSERT INTO parametres (id_parametre, prefixe, dernier_numero)
                VALUES (1, 'T', 0)
            ");

            $param = [
                'prefixe' => 'T',
                'dernier_numero' => 0
            ];
        }

        // Nouveau numéro
        $nouveau_numero = $param['dernier_numero'] + 1;

        // Exemple : T-001
        $code_ticket = $param['prefixe'] . "-" . str_pad($nouveau_numero, 3, "0", STR_PAD_LEFT);

        // Insérer ticket
        $sql = "INSERT INTO tickets (code_ticket, id_utilisateur) VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$code_ticket, $id_utilisateur]);

        // Mise à jour du paramètre
        $sql2 = "UPDATE parametres SET dernier_numero = ? WHERE id_parametre = 1";
        $stmt2 = $this->pdo->prepare($sql2);
        $stmt2->execute([$nouveau_numero]);

        return $code_ticket;
    }

    /* ======================================================
        2) FILE D’ATTENTE
    ====================================================== */
    public function fileAttente() {
        return $this->pdo
            ->query("SELECT * FROM tickets WHERE statut='en_attente' ORDER BY date_creation ASC")
            ->fetchAll();
    }

    /* ======================================================
        3) APPELER LE PROCHAIN TICKET
    ====================================================== */
    public function appelerProchain() {

        // Récupérer premier ticket en attente
        $ticket = $this->pdo
            ->query("SELECT * FROM tickets WHERE statut='en_attente' ORDER BY date_creation ASC LIMIT 1")
            ->fetch();

        if (!$ticket) return false;

        // Le marquer comme appelé
        $sql2 = "UPDATE tickets 
                 SET statut='appele', date_appel = NOW() 
                 WHERE id_ticket = ?";
        $stmt = $this->pdo->prepare($sql2);
        $stmt->execute([$ticket['id_ticket']]);

        return $ticket;
    }

    /* ======================================================
        4) MARQUER COMME TRAITÉ
    ====================================================== */
    public function traiter($id_ticket) {
        $sql = "UPDATE tickets 
                SET statut='traite', date_traitement = NOW() 
                WHERE id_ticket = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id_ticket]);
    }

    /* ======================================================
        5) FILTRAGE POUR PAGE ADMIN
    ====================================================== */
    public function filtrerTickets($filtre) {

        switch ($filtre) {

            case 'attente':
                $sql = "SELECT * FROM tickets 
                        WHERE statut='en_attente' 
                        ORDER BY date_creation ASC";
                break;

            case 'appele':
                $sql = "SELECT * FROM tickets 
                        WHERE statut='appele' 
                        ORDER BY date_appel DESC";
                break;

            case 'traite':
                $sql = "SELECT * FROM tickets 
                        WHERE statut='traite' 
                        ORDER BY date_traitement DESC";
                break;

            case 'annule':
                $sql = "SELECT * FROM tickets 
                        WHERE statut='annule' 
                        ORDER BY date_creation DESC";
                break;

            default:
                $sql = "SELECT * FROM tickets 
                        ORDER BY date_creation DESC";
        }

        return $this->pdo->query($sql)->fetchAll();
    }

}
