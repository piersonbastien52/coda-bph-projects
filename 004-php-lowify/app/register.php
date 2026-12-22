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
$email = "";
$password = "";
$passwordConfirmation = "";
$validEmail = "";

// Traitement des données uniquement sur le POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $passwordConfirmation = $_POST["confirmation-password"] ?? "";

    //Vérification de l'adresse e-mail
    if (!is_string($email)){
        $errorLogin[] = "L'E_mail est invalide";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || $email === "") {
        $errorLogin[] = "L'E-mail est invalide.";
    }
    
    //Vérification de la saisie des mots de passe 
    if (!is_string($password) || !is_string($passwordConfirmation)) {
    $password = "";
    $passwordConfirmation = "";
    $errorLogin[] = "Le mot de passe ou sa confirmation est invalide.";
    }

    //Vérification des champs mot de passe et confirmation
    if ($password === "" || $passwordConfirmation === "") {
        $errorLogin[] = "Le mot de passe et sa confirmation sont obligatoires.";
    }
    //Deux mots de passe différents ne sont pas valides
    if  ($password !== $passwordConfirmation) { 
        $errorLogin[] = "Les deux mots de passe doivent correspondre.";
    }
}

$validEmail = filter_var($email, FILTER_VALIDATE_EMAIL);
if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && is_string($password)
    && $password !== ""
) {
foreach (validatePassword($password) as $passwordError) {
        $errorLogin[] = $passwordError;
}
}

//verification de l'exitance d'un compte à partir de l'adresse email
if ($_SERVER["REQUEST_METHOD"] === "POST" && $validEmail) {
    try {
        $existingUsers = $db->executeQuery(<<<SQL
        SELECT id
        FROM user
        WHERE email = :email
        SQL, ["email" => $validEmail]);
    } catch (PDOException $e) {
        handleError("Impossible de vérifier l'existence du compte");
    }
    if (count($existingUsers) > 0) {
        $errorLogin[] = "Un compte utilise déjà cet e-mail.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && count($errorLogin) === 0) {
// Hashage et stockage du nouvel utilisateur
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    if ($hashedPassword === false) {
        $errorLogin[] = "Impossible de créer le compte.";
    }else {
    try {
            $inputDb = $db->executeUpdate(<<<SQL
            INSERT INTO user (email, password)
            VALUES (:email, :password)
            SQL, [
                "email" => $validEmail,
                "password" => $hashedPassword
            ]);
            
            if ($inputDb === 1) {
                header("Location: login.php?registered=1");
                exit();
            }
            $errorLogin[] = "Erreur lors de la création du compte.";
        } catch (PDOException $e) {
            $errorLogin[] = "Impossible de créer le compte.";
}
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


$emailStore = htmlspecialchars($email);
// formulaire d'inscription
$inscriptionForm = <<<HTML
<form action="register.php" method="POST">
    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" value="$emailStore" placeholder="Saisissez votre email">
    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" placeholder="Saisissez votre mot de passe">
    <label for="confirmation-password">Confirmer le mot de passe</label>
    <input type="password" id="confirmation-password" name="confirmation-password" placeholder="Confirmer le mot de passe">
    <button type="submit" class="btn btn-primary">S'inscrire</button>
</form>
HTML; 


$html = <<<HTML
    <h2>
        Inscription
    </h2>
    <strong> 
        $errors 
    </strong>
    <div>
    $inscriptionForm
    </div>
    <a href = "login.php">
        Vous avez déjà un compte ?
    </a>
HTML;

echo new HTMLPage("Lowify - Inscription")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();