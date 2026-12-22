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


$artistId = validateIntInput($_GET["id"] ?? null);

if (true === is_null($artistId)) {
    handleError("Artiste introuvable");
}

//Récupération de l'artite
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    WHERE id = :Id
    SQL, ["Id" => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de récuperer les informations de l'artiste");
}

if (1 !== count($artists)) {
    handleError("Artiste introuvable");
}

//Récupérations des chansons
$song = [];
try {
    $song = $db->executeQuery(<<<SQL
    SELECT song.id, song.name, song.duration, song.note, album.cover
    FROM song
    INNER JOIN album ON album.id  = song.album_id
    WHERE song.artist_id = :Id
    ORDER BY song.note DESC
    LIMIT 5
    SQL, ["Id" => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les chansons de l'artiste");
}

//Récupération des albums 
$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
    SELECT album.id, album.name, album.cover, album.release_date
    FROM album
    WHERE album.artist_id = :Id
    ORDER BY release_date DESC
    SQL, ["Id" => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les albums de l'artiste");
}

$artist = $artists[0];

$artistList = "";
foreach ($artists as $artist) {
    $name = $artist["name"];
    $artistList .= renderArtistCard($artist);
}


$songList = "";
foreach ($song as $songs) {
    $name = $songs["name"];
    $note = $songs["note"];
    $songList .= renderSongCard($songs);
}

$albumList = "";
foreach ($albums as $album) {
    $albumList .= renderAlbumCard($album);
}

$artistName = $artist["name"];
$navbar = renderNavbar();


$html = <<<HTML
    $navbar
    <h2> 
        Artiste         
    </h2>
    $artistList
    $songList
    $albumList
HTML;

echo new HTMLPage("Lowify - Artiste")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();