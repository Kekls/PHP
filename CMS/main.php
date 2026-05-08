<?php
require_once("add.php");
require_once("del.php");
require_once("dbF.php");

    ?>
    <head><style>
    td, table {
        border:1px solid black;
        border-collapse:collapse;
    }

    tr:nth-child(2n+1){
        background-color:rgb(157, 203, 255);
    }
    
    tr:nth-child(1){
        background-color:rgb(227, 228, 229);
        font-weight: bold;
        text-align: center;
        font-size: 15px;
    }
</style></head>
    <?php

main(); //---------------------------start------------------

function main(){
    $db = getdb();
    $sql = "SELECT * FROM studenci ORDER BY id ASC";
    $result = $db->query($sql);
    $i = 1;

    echo '<table border="1">';

    echo '<tr>
        <th>ID</th>

        <th>SQLID</th>

        <th>Imie</th>
        <th>Nazwisko</th>
        <th>PESEL</th>
        <th>Data urodzenia</th>
        <th>Ulica</th>
        <th>Kod pocztowy</th>
        <th>Miasto</th>
        <th>Telefon</th>
        <th>Email</th>
        <th>Delete</th>
        <th>Modify</th>
      </tr>';


    foreach ($result as $r) {
        echo '<tr>';
        echo '<td>' . $i++ . '</td>'; // fake id
        foreach ($r as $k) {
            echo '<td>' . htmlspecialchars($k) . '</td>';
        }
        echo '<td>' 
        ?> 
        <form method='post' action='js.php'>
        <input type='hidden' name='action' value='del'>
        <input type='hidden' name='actionID' value='<?= htmlspecialchars($r["id"]) ?>'>
        <input type='submit' value='Usun'>
        </form> <?php "</td>";

        echo '<td>' ?>
        <form method='post' action='js.php'>
        <input type='hidden' name='action' value='edit'>
        <input type='hidden' name='actionID' value='<?= htmlspecialchars($r["id"]) ?>'>
        <input type='submit' value='zmodyfikuj'>
        </form> <?php "</td>";

        echo '</tr>';
    }
    echo "</table>";
    ?>

    <form method='post' action='js.php'>
        <input type='hidden' name='action' value='add'>
        <input type='submit' value='Dodaj'>
    </form>

    <form method='post' action='js.php'>
        <input type='hidden' name='action' value='logof'>
        <input type='submit' value='wyloguj'>
    </form>

    <?php
}
?>