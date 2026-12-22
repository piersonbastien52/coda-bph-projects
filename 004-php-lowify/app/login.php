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

$errorLogin = [];

$user = null;
$loginTrue = "";

if (($_GET["registered"] ?? "") === "1") {
    $loginTrue = "Votre compte a été créé, vous pouvez vous connecter";
}

$email = "";
$password = "";

// création d'une liste des erreurs  
$errors = "";
$email =$_POST["email"] ?? "";
$password = $_POST["password"] ?? "";
$validEmail = "";

if (!is_string($email)) {
    $errorLogin[] = "l'email rentré est invalide";
} else {    
    $validEmail = htmlspecialchars($email);
    }
if (!is_string($password)) {
    $errorLogin[] = "le mot de passe rentré est inavlide";
    $password = "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && count($errorLogin) === 0) {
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

$user = $users[0] ?? null;

if ($user === null || password_verify($password, $user["password"]) === false) {
    $errorLogin[] = "E-mail ou mot de passe incorrect";
} else {

    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $user["id"];
    $_SESSION["user_email"] = $user["email"];
    
    session_regenerate_id(true);
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    header("Location: index.php");
    exit();
    }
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
    <button type="submit" class="btn btn-primary">Se connecter</button>
</form>
HTML; 

$html = <<<HTML
    <h2>
        Connexion
    </h2>
    <strong> 
        $errors 
    </strong>
    <div>
        $loginForm
    </div>
    <a href = "register.php">
        Vous n'avez pas de compte ?
    </a>
HTML;

echo new HTMLPage("Lowify - Connexion")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();