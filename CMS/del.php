<?php
require_once("dbF.php");

function delete($actionID){
    $db = getdb();
    $stmt = $db->prepare("DELETE FROM studenci WHERE id = :id");
    $stmt->bindParam(':id', $actionID, PDO::PARAM_INT);
    $stmt->execute();
}
?>
