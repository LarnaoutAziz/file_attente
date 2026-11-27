<?php

class Validateur {

    public static function champObligatoire($champ) {
        return isset($champ) && trim($champ) !== "";
    }

    public static function emailValide($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function motDePasseValide($mot) {
        return strlen($mot) >= 6;
    }
}
