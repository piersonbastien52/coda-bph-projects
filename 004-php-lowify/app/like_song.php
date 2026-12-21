<?php

session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";
require_once "inc/auth.inc.php";

requireLogin();


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Location: index.php');
    exit();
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

// récupération et validation de l'id de la chanson
$songId  = validateIntInput($_POST["song_id"] ?? null);
if ($songId === null) {
    handleError("Chanson non trouvée");
}

// verification de la chanson existe dans la base de donnée
$songs =[];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT *
    FROM song
    WHERE id = :song_Id 
    SQL, ["song_Id" => $songId]);
} catch (PDOException $e) {
    handleError("Chanson non trouvée");
}
if (count($songs) !== 1) {
    handleError("Chanson non trouvée");
}

$userId = (int) $_SESSION["user_id"];


//verification que le like existe dans la table
$existingLikes = [];
try {
    $existingLikes = $db->executeQuery(<<<SQL
    SELECT song_id
    FROM song_like
    WHERE user_id = :user_Id
    AND song_id = :song_Id  
    SQL, ["user_Id" => $userId, "song_Id" => $songId]);
} catch (PDOException $e) {
    handleError("Vous n'avez pas liké de chanson");
}
try {
if (count($existingLikes) > 0) {

// retirer un like de la base de données 
try {
    $db->executeUpdate(<<<SQL
    DELETE FROM song_like
    WHERE user_id = :user_Id
    AND song_id = :song_Id
    SQL, ["user_Id" => $userId, "song_Id" => $songId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la suppression du like");
}
} else {
//ajouter un like à la base de données
try {
    $db->executeUpdate(<<<SQL
    INSERT INTO song_like (user_id, song_id)
    VALUES (:user_Id, :song_Id)
    SQL, ["user_Id" => $userId, "song_Id" => $songId]);
} catch (PDOException $e) {
    handleError("Erreur lors du like");
}
}
} catch (PDOException $e) {
    handleError("Impossible de modifier le like");
}

$redirect = $_SERVER["HTTP_REFERER"] ?? "index.php";
header("Location: " . $redirect);
exit;