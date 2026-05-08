<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['login'] === 'Admin123' && $_POST['haslo'] === 'HasloMaslo') {
        $_SESSION['admin'] = true;
        header("Location: main.php"); //wszytsko jest ok wraca do stanu spoczynku na main
        exit;
    } else {
        $error = "Błędny login lub hasło.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>
    <h2>Logowanie administratora</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        <label>Login:</label><br>
        <input type="text" name="login" required><br>
        <label>Hasło:</label><br>
        <input type="password" name="haslo" required><br><br>
        <input type="submit" value="Zaloguj">
    </form>
</body>
</html>