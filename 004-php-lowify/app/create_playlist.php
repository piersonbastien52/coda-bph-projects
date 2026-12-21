<?php

session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";
require_once "inc/auth.inc.php";

requireLogin();

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
    header("Location: index.php");
    exit;
}

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );

} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données");
}

$name = $_POST["name"] ?? "";
if (preg_match('/[^A-Za-z0-9]/', $name) !== o) {
        handleError("Le nom de la playlist ne peux pas contenir de caractère spécial");
}
if (!is_string($name)){
    handleError("Nom de la playlist invalide");
}
if (iconv_strlen($name, "") > 255) {
    handleError("Nom de la playlist trop long");
}

$validName = htmlspecialchars($name);
$userId = (int) $_SESSION["user_id"];

try {
    $playlists = $db->executeQuery(<<<SQL
    INSERT INTO playlist (user_id, name)
    VALUES(:user_Id, :name)
    SQL, ["user_Id" => $userId, "name" => $validName]);
} catch (PDOException $e) {
    handleError("Impossible de créer la playlist");
}
header('Location: playlists.php');
exit;