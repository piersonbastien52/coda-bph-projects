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

$isConnected = isset($_SESSION["user_id"]);

// récupréation des paramètres query de recherche, gestion d'erreur
$search = "";
$search = $_GET["query"] ?? "";

if (!is_string ($search)) {
    header("Location: index.php");
    exit;
}
if (iconv_strlen($search,"") > 255) {
    handleError("La recherche est trop longue.");
}

if (preg_match('/^[\p{L}\p{N} ]+$/u', $search) !== 1) {
    handleError("La recherche ne doit contenir que des lettres, des chiffres et des espaces.");
}
$safeSearch = htmlspecialchars($search);

//préparation du motif LIKE
$likeSearch =  "%". $safeSearch ."%";


$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    WHERE MATCH(name) AGAINST(:search IN NATURAL LANGUAGE MODE)
    OR name LIKE :like
    SQL, ["search" => $safeSearch, "like" => $likeSearch]);
} catch (PDOException $e) {
    handleError("Impossible de rechercher les artistes");
}


$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
    SELECT album.id, album.name AS album_name, album.cover, album.release_date,
            artist.id AS artist_id, artist.name AS artist_name
    FROM album
    INNER JOIN artist 
    ON artist.id = album.artist_id
    WHERE MATCH(album.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
    OR album.name LIKE :like
    SQL, ["search" => $safeSearch, "like" => $likeSearch]);
} catch (PDOException $e) {
    handleError("Impossible de rechercher les albums");
}


$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT song.id, song.name AS song_name, song.duration, song.note,
            album.id AS album_id, album.name AS album_name, album.cover AS album_cover,
            artist.id AS artist_id, artist.name AS artist_name
    FROM song
    INNER JOIN album
    ON album.id = song.album_id
    INNER JOIN artist 
    ON artist.id = song.artist_id
    WHERE MATCH(song.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
    OR song.name LIKE :like
    SQL, ["search" => $safeSearch, "like" => $likeSearch]);
} catch (PDOException $e) {
    handleError("Impossible de rechercher les musiques");
}


$searchArtist = "";
if (0 === count($artists)) {
    $searchArtist = "<p>Aucun artiste trouvé.</p>";
} else {
foreach ($artists as $artist) {
    $searchArtist .= RenderSearchArtistCard($artist);
}
}

$searchAlbum = "";
if (0 === count($albums)) {
    $searchAlbum = "<p>Aucun album trouvé.</p>";
}else {
foreach ($albums as $album) {
    $searchAlbum .= RenderSearchAlbumCard($album);
}
}

$searchSong = "";
if (0 === count($songs)) {
    $searchSong = "<p>Aucune musique trouvée.</p>";
} else {
foreach ($songs as $song) {
    $searchSong .= RenderSearchSongCard($song, $isConnected);
}
}

$navbar = renderNavbar();


$html = <<<HTML
    $navbar
    <h2>Résultats pour « $safeSearch »</h2>
    <a href = "index.php">
        revenir à l'accueil
    </a>
    <h3>Artistes</h3>
    $searchArtist

    <h3>Albums</h3>
    $searchAlbum

    <h3>Chansons</h3>
    $searchSong
HTML;

echo new HTMLPage("Lowify - Recherche")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();