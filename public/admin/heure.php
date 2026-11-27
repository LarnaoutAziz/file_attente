<?php
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/../../app/services/HorlogeService.php';

$horloge = new HorlogeService();
echo $horloge->obtenirHeure();

?>
