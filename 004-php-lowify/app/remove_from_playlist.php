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
    exit();
}

verifyCsrfToken();

$playlistId = validateIntInput($_POST["playlist_id"] ?? null);
$songId = validateIntInput($_POST["song_id"] ?? null);

if ($playlistId === null || $playlistId <= 0) {
    handleError("Playlist introuvable");
}
if ($songId === null || $songId <= 0) {
    handleError("Chanson introuvable");
}

$userId =validateIntInput($_SESSION["user_id"]);
$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );

} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données.");
}

$playlists =[];
try {
    $playlists= $db->executeQuery(<<<SQL
        SELECT id
        FROM playlist
        WHERE id = :playlist_Id
        AND user_id = :user_Id
        SQL, ["playlist_Id" => $playlistId, "user_Id" => $userId]);
} catch (PDOException $e) {
    handleError("Playlist introuvable");
}

if (count($playlists) !== 1) {
    handleError("Playlist introuvable");
}

try {
    $db->executeUpdate(<<<SQL
        DELETE 
        FROM playlist_song
        WHERE id = :playlist_Id
        AND song_id = :song_Id
        SQL, ["playlist_Id" => $playlistId, "sond_Id" => $songId]);
} catch (PDOException $e) {
    handleError("Playlist introuvable");
}

header("Location: playlist.php?id=" . $playlistId);
exit;