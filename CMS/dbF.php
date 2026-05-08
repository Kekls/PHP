<?php
function getdb(){
    try {
        $db = new PDO('sqlite:edu.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    } catch (PDOException $e) {
        echo 'Błąd połączenia: ' . $e->getMessage();
    }
}
?>