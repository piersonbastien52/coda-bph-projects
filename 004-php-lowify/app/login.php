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
$errorLogin = [];
$isCreated = "";
$isCreated = $_GET ["registered"] ?? "";
$user = null;
$loginTrue = "";

if ($isCreated === 1) {
    $loginTrue = "Votre compte a été créé, vous pouvez vous connecter";
}

$logEmail = "";
$logPassword = "";
$logEmail =$_POST[$email] ?? "";
$logPassword = $_POST[$password] ?? "";

if (!is_string($logEmail)) {
    $errorLogin[] = "l'email rentré est invalide";
} else {    
    $validEmail = htmlspecialchars($logEmail);
    }
if (!is_string($logPassword)) {
    $errorLogin[] = "le mot de passe rentré est inavlide";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
$users = [];
try {
    $users = $db->executeQuery(<<<SQL
        SELECT id, email, password
        FROM user
        WHERE email = :email
        LIMIT 1
        SQL, ["email" => $email]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les informations des comptes");
}


if (password_verify($password, $users["password"]) === false) {
    $errorLogin[] = "Erreur, mot de passe incorrect.";
}
}

if ($user === null || password_verify($password, $user["password"]) === false) {
    $errorLogin[] = "E-mail ou mot de passe incorrect.";
} 

// création d'une liste des erreurs  
$errors = "";
if (count($errorLogin) > 0) {
    $errors = "<ul>";
    foreach ($errorLogin as $error) {
        $errors .= "<li>" . htmlspecialchars($error) . "</li>";
    }
    $errors .= "</ul>";
}

$loginForm = <<<HTML
    <div>$loginTrue</div>
<form action="login.php" method="POST">
    <label for="email">E-mail :</label>
    <input type="email" id="email" name="email" placeholder="Saisissez votre email" value="$validEmail">
    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" placeholder="Saisissez votre mot de passe">
    <button type="submit" class="btn btn-primary">S'inscrire</button>
</form>
HTML; 

$html = <<<HTML
<div class="container mt-2">
    <h1>
        Connexion
    </h1>
    <strong> 
        $errors 
    </strong>
    $loginForm
</div>
HTML;

echo new HTMLPage("Lowify - Connexion")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();