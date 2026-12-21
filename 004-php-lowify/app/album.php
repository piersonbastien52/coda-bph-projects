<?php

session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";
require_once "inc/auth.inc.php";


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
// récupération de l'id et validation
$albumId = validateIntInput($_GET["id"] ?? null);
if (true === is_null($albumId)) {
    handleError("Album introuvable");
}


//récupération des albums
$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    WHERE id = :Id
    SQL, ["Id" => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer l'album");
}

if (1 !== count($albums)) {
    handleError("Album introuvable");
}
$album = $albums[0];


// récupération de l'artiste associé 
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    WHERE id = :Id
    SQL, ["Id" => $album["artist_id"]]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer l'artiste");
}
if (1 !== count($artists)) {
    handleError("Artiste introuvable");
}
$artist = $artists[0];


//récupération des musiques de l'album
$song = [];
try {
    $song = $db->executeQuery(<<<SQL
    SELECT song.id, song.name, song.duration, song.note
    FROM song
    WHERE album_id = :Id
    ORDER BY id ASC
    SQL, ["Id" => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les titres de l'album");
}


$isConnected = isset($_SESSION["user_id"]);
$likedSongIds = [];

if ($isConnected) {
    try {
        $likedRows = $db->executeQuery(<<<SQL
        SELECT song_id
        FROM song_like
        WHERE user_id = :user_id
        SQL, [
            "user_id" => (int) $_SESSION["user_id"]
        ]);

        $likedSongIds = array_map(
            "intval",
            array_column($likedRows, "song_id")
        );
    } catch (PDOException $e) {
        handleError("Impossible de récupérer les chansons likées");
    }
}
$albumList = "";

$albumList = renderAlbumList($album, $artist, $song, $isConnected, $likedSongIds);
$navbar = renderNavbar();


$html = <<<HTML
    $navbar
    <h2> 
        Album
    </h2>
    $albumList
HTML;

echo new HTMLPage("Lowify - Album")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();