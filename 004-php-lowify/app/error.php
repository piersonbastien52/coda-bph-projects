<?php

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
        <a href ="artists.php"> 
            Retour à la liste des artistes
        </a>
    </div> 
HTML;



echo new HTMLPage("Lowify - Error")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($errorMessage)
    ->render();