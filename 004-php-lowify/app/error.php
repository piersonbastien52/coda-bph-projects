<?php

session_start(); 

require_once "inc/page.inc.php";


$message= htmlspecialchars($_GET["message"] ?? "");
if ($message === ''){
$message = 'Une erreur est survenue';
}
$errorMessage = <<<HTML
    <div>
        <strong>
            $message 
        </strong>
        <a href ="index.php"> 
            Retour à l'accueil
        </a>
    </div> 
HTML;



echo new HTMLPage("Lowify - Error")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($errorMessage)
    ->render();