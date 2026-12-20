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
    SQL);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les artistes");
}

$artistList = "";
foreach ($artists as $artist) {
    $name = $artist["name"];
    $artistList .= renderArtistCard($artist);
}

$html = <<<HTML
<div class="container mt-2">
    <h1> 
        Artistes         
    </h1>
    $artistList
</div>
HTML;

echo new HTMLPage("Lowify - Artistes")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();