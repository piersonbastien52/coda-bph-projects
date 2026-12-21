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

$navbar = renderNavbar();


$html = <<<HTML
    $navbar
    <h2> 
        Artistes         
    </h2>
    $artistList
HTML;

echo new HTMLPage("Lowify - Artistes")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();