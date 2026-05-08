<?php
require_once("dbF.php");

function getId() {
    $db = getdb();
    $sql = "SELECT id FROM studenci ORDER BY id DESC LIMIT 1";
    $stmt = $db->query($sql);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['id'] : 0;
}

function formadd($currentId){
    ?>
    <form method='post' action='js.php'>
    <input type='hidden' name='action' value='ins'>
    <label>ID = <?php echo ($currentId + 1); ?></label><br>

    <input type='text' name='imieA' placeholder='Imie' required><br>
    <input type='text' name='nazwiskoA' placeholder='Nazwisko' required><br>

    <!-- PESEL: -->
    <input type='text' name='peselA' placeholder='PESEL' pattern="\d{11}" title="PESEL musi zawierac dokladnie 11 cyfr" required><br>

    <input type='date' name='dataA' required><br>
    <input type='text' name='ulicaA' placeholder='Ulica'><br>

    <!-- Kod Pocztowy: -->
    <input type='text' name='kodPoczA' placeholder='Kod' pattern="\d{2}-\d{3}" title="Kod pocztowy musi zawierac dokladnie 5 cyfr" required><br>

    <input type='text' name='miastoA' placeholder='Miasto'><br>

    <!-- Telefon:-->
    <input type='tel' name='telefonA' placeholder='+48-123-123-123'
           pattern="\+48-\d{3}-\d{3}-\d{3}"
           title="Numer telefonu musi byc w formacie +48-123-123-123"
           required><br>

    <input type='email' name='emailA' placeholder='Email' required><br>

    <input type='submit' value='Zapisz'>
    </form>
    <?php
}

function addvalue(){
    $id = getId();
    formadd($id);
}

function insert(){
    $db = getdb();

    $add = $db->prepare("INSERT INTO studenci (Imie, Nazwisko, PESEL, DataUrodzenia, Adres, KodPocztowy, Miejscowosc, Telefon, AdresEmail)
        VALUES (:Imie, :Nazwisko, :PESEL, :DataUrodzenia, :Adres, :KodPocztowy, :Miejscowosc, :Telefon, :AdresEmail)");

    $add->execute([
        ":Imie" => $_POST['imieA'],
        ":Nazwisko" => $_POST['nazwiskoA'],
        ":PESEL" => $_POST['peselA'],
        ":DataUrodzenia" => $_POST['dataA'],
        ":Adres" => $_POST['ulicaA'],
        ":KodPocztowy" => $_POST['kodPoczA'],
        ":Miejscowosc" => $_POST['miastoA'],
        ":Telefon" => $_POST['telefonA'],
        ":AdresEmail" => $_POST['emailA'],
    ]);
}
?>