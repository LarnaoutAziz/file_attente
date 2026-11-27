<?php

class BaseDeDonnees
{
	private $hote = '127.0.0.1';
	private $base = 'systeme_file_attente';
	private $utilisateur = 'root';
	private $mot_de_passe = '';
	private $charset = 'utf8mb4';
	private $pdo;

	public function connecter()
	{
		if ($this->pdo) {
			return $this->pdo;
		}

		$dsn = "mysql:host={$this->hote};dbname={$this->base};charset={$this->charset}";
		$options = [
			PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		];

		try {
			$this->pdo = new PDO($dsn, $this->utilisateur, $this->mot_de_passe, $options);
			return $this->pdo;
		} catch (PDOException $e) {
			die("Erreur de connexion à la base de données.");
		}
	}
}