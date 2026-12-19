<?php

require_once "inc/page.inc.php";


$errorArtistId = htmlspecialchars($_GET["message"]);
$errorMessage = <<<HTML
    <div>
        <strong>
            $errorArtistId
        </strong>
        <a href ="/artists.php"> 
            retour à la page d'accueil
        </a>
    </div> 
HTML;


echo new HTMLPage("Lowify - Error")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($errorMessage)
    ->render();