<?php
session_start();
require_once("add.php");
require_once("del.php");
require_once("edit.php");

// Admin rezerwacja
$adminActions = ['add', 'edit', 'del'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $actionID = $_POST['actionID'] ?? null;

    // admin ?
    if (in_array($action, $adminActions) && !isAdmin()) {
        header("Location: admin_login.php");
        exit;
    }

    switch ($action) {
        case 'add':
            addvalue();
            break;

        case 'edit':
            if ($actionID !== null) {
                editform($actionID);
            } else {
                echo "No specified ID provided for edit.";
            }
            break;

        case 'update':
            if ($actionID !== null) {
                change($actionID);
                header("Location: main.php");
                exit;
            } else {
                echo "No specified ID provided for update.";
            }
            break;

        case 'del':
            if ($actionID !== null) {
                delete($actionID);
                header("Location: main.php");
                exit;
            } else {
                echo "No specified ID provided for delete.";
            }
            break;

        case 'ins':
            insert();
            header("Location: main.php");
            exit;
            break;

        case 'logof':
            session_unset();
            session_destroy();
            header("Location: index.php");
            exit;
            break;

        default:
            echo "Unknown action.";
    }
}

function isAdmin() {
    return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
}
?>