<?php
session_start();
checklogged();

function checklogged(){
    if(isset($_SESSION['logged']) && $_SESSION['logged'] === true){
        header("Location: main.php");
        exit;
    } else {
        start();
    }
}


function start(){
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(($_POST['login'] == 'Admin123') && ($_POST['haslo'] == 'HasloMaslo')){
            $_SESSION['admin'] = true;
            $_SESSION['logged'] = true;
             header("Location: main.php");
             exit;
        } 
        else if(($_POST['login'] == 'Login123') && ($_POST['haslo'] == 'Maslo')){
            $_SESSION['admin'] = false;
            $_SESSION['logged'] = true;
             header("Location: main.php");
             exit;
        } else {
            $error = "Błędny login lub hasło.";
        }
    }
    ?>
    <h2> Prosze sie zalogowac do bazy danych </h2>
    <?php
    if(isset($error))  echo "<p style='color:red;'>$error</p>";
    ?>
    <form method='post'>
        <label> Login: </label><br>
        <input type='text' name='login' placeholder='login' required><br>
        <label> Haslo: </label><br>
        <input type='password' name='haslo' placeholder='haslo' required><br>
        <input type='submit' value='zaloguj'>
    </form>
    <?php   
}