<?php
require_once("dbF.php");

function editform($actionID){
    ?>
        <form method='post' action='js.php'>
    <input type='hidden' name='action' value='update'>
    <input type='hidden' name='actionID' value='<?= htmlspecialchars($actionID) ?>'>
    <label>ID = <?php echo $actionID; ?></label><br>

    <input type='text' name='imieE' placeholder='Imie' required><br>
    <input type='text' name='nazwiskoE' placeholder='Nazwisko' required><br>

    <!-- PESEL: -->
    <input type='text' name='peselE' placeholder='PESEL' pattern="\d{11}" title="PESEL musi zawierac dokladnie 11 cyfr" required><br>

    <input type='date' name='dataE' required><br>
    <input type='text' name='ulicaE' placeholder='Ulica'><br>

    <!-- Kod Pocztowy: -->
    <input type='text' name='kodPoczE' placeholder='Kod' pattern="\d{2}-\d{3}" title="Kod pocztowy musi zawierac dokladnie 5 cyfr" required><br>

    <input type='text' name='miastoE' placeholder='Miasto'><br>

    <!-- Telefon:-->
    <input type='tel' name='telefonE' placeholder='+48-123-123-123'
           pattern="\+48-\d{3}-\d{3}-\d{3}"
           title="Numer telefonu musi byc w formacie +48-123-123-123"
           required><br>

    <input type='email' name='emailE' placeholder='Email' required><br>

    <input type='submit' value='Zapisz'>
    </form>
    <?php
}

function change($actionID){
    $db = getdb();

    $edit = $db->prepare("UPDATE studenci SET 
        Imie = :Imie, 
        Nazwisko = :Nazwisko, 
        PESEL = :PESEL, 
        DataUrodzenia = :DataUrodzenia, 
        Adres = :Adres, 
        KodPocztowy = :KodPocztowy, 
        Miejscowosc = :Miejscowosc, 
        Telefon = :Telefon, 
        AdresEmail = :AdresEmail 
        WHERE id = :id");

    $edit->execute([
        ":id" => $actionID,
        ":Imie" => $_POST['imieE'],
        ":Nazwisko" => $_POST['nazwiskoE'],
        ":PESEL" => $_POST['peselE'],
        ":DataUrodzenia" => $_POST['dataE'],
        ":Adres" => $_POST['ulicaE'],
        ":KodPocztowy" => $_POST['kodPoczE'],
        ":Miejscowosc" => $_POST['miastoE'],
        ":Telefon" => $_POST['telefonE'],
        ":AdresEmail" => $_POST['emailE'],
    ]);
}
?>