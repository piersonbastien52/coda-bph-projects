<?php

session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";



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

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    ORDER BY monthly_listeners DESC
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les artistes");
}


//récupération des albums trié par ordre de sortie
$albumsRelease = [];
try {
    $albumsRelease = $db->executeQuery(<<<SQL
    SELECT *
    FROM album
    ORDER BY release_date DESC 
    LIMIT 5 
    SQL);
} catch (PDOException $e) {
    handleError("Impossible de récupérer l'album");
}


//récupération des albums trié par la moyenne des notes des musiques 
$albumsNote = [];
try {
    $albumsNote = $db->executeQuery(<<<SQL
    SELECT a.id, a.name, a.cover, round((SELECT AVG(note) FROM song WHERE album_id =a.id), 1) AS moyenne
    FROM album a 
    ORDER BY moyenne DESC 
    LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Impossible de récupérer l'album");
}


$displayTopArtist = "";
foreach ($artists as $artist) {
    $displayTopArtist .= topTrending($artist);
}


$displayReleaseAlbums = "";
foreach ($albumsRelease as $album){
    $displayReleaseAlbums .= topRelease($album);
}

$displayTopAlbums = "";
foreach ($albumsNote as $album){
    $displayTopAlbums .= topAlbums($album);
}


$html = <<<HTML
<header>
    <h1> 
        Lowify         
    </h1>
    <form action = "search.php" method = "get"> 
        <label for = "query">Rechercher</label>
        <input type = "search" id = "query" name = "query" placeholder = "Artiste, album ou musique" />
        <button type = "submit">Rechercher</button>
    </form>
</header> 
<main>
    
    <h2>
        Top trending
    </h2>
        <div>
            $displayTopArtist
        </div>
    <h2>
        Top sorties
    </h2>
        <div>
            $displayReleaseAlbums
        </div>
    <h2>
        Top albums
    </h2>
        <div>
            $displayTopAlbums
        </div>
</main>
HTML;

echo new HTMLPage("Lowify - Accueil")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();