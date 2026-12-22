<?php
/**
 * Fonction de gestion des erreurs

 * @param string $message
 * 
 */
function handleError(string $message): void
{
    $messageError =urlencode($message);
    header("Location: error.php?message=$messageError");
    exit;
}

/**
 * Fonction de vérification et nettoyage de l'input d'un ID
 * 
 * @param mixed $input
 * 
 * @return int|null
 */
function validateIntInput(mixed $input): null|int
{
    // on vérifie de l'input n'est pas un tableau


    if (!is_int($input) && !is_string($input)) {
        return null;
    }
    //on nettoie l'input 
    $sanitized = htmlspecialchars($input ?? "");

    //on valide que c'est bien un entier
    $validatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    //si la validation passe, on revoie l'entier, sinon null 
    return $validatedInt !== false ? (int) $validatedInt : null;
}

/**
 * Fonction de formatage des chiffre 1000 -> 1k et 1 000 000 -> 1M
 * 
 * @param int $listeners 
 * 
 * @return string
 * 
 */

function formaterListeners(int $listeners): string
{

    if ($listeners >= 1000000) {
        return round($listeners / 1000000, 1) . "M";
    }

    if ($listeners >= 1000) {
        $milliers = round($listeners / 1000, 1);

        if ($milliers >= 1000) {
            return round($listeners / 1000000, 1) . "M";
        }

        return $milliers . "k";
    }

    return (string) $listeners;
}


/**
 * Fonction de formatage de la durée de ss à mm:ss
 * 
 * @param mixed $duration
 * 
 * @return string
 */
function formaterDuree($duration): string
{
    $minutes = intdiv($duration, 60);
    $rest = $duration % 60;
    return sprintf('%02d:%02d', $minutes, $rest);
}


/**
 * Fonction de formatage d'une l'année de sortie -> YYYY-MM-dd 00:00:00 -> YYYY
 * 
 * @param string $release_date
 * 
 * @return string
 */
function formaterAnneeSortie(?string $release_date): string
{
    if ($release_date === '' || $release_date === null) {
        return "";

    }
    return substr($release_date, 0, 4);
}


/**
 * Function de vérification de la solidité du mot de passe 
 * 
 * @param string $password
 * 
 * @return array $errors
 */

function validatePassword(string $password): array{
    $errors = [];

    if (iconv_strlen($password) < 12) {
        $errors[] = "Le mot de passe doit faire au moins 12 caractères";
    }
    if (preg_match('/[a-z]/', $password) !== 1)  {
        $errors[] = "Le mot de passe doit contenir au moins une minuscule"; 
    }
    if (preg_match('/[A-Z]/', $password) !== 1) {
        $errors[] = "Le mot de passe doit contenir au moins une majuscule";
    }
    if (preg_match('/[0-9]/', $password) !== 1) {
        $errors[] = "Ler mot de passe doit contenir au moins un chiffre";
    }
    if (preg_match('/[^A-Za-z0-9]/', $password) !== 1) {
        $errors[] = "Le mot de passe doit contenir au moins un caractère spécial";
    }
    return $errors;
}

/**
 * Fonction de formatage de la durée d'une playlist
 * 
 * @param mixed $duration
 * 
 * @return string
 */
function formaterDureePlaylist($duration): string
{
    $seconds = max(0, (int) ($duration ?? 0));
    $hours = intdiv($seconds, 3600);
    $minutes = intdiv($seconds % 3600, 60);
    $remainingSeconds = $seconds % 60;

    return sprintf('%02d:%02d:%02d', $hours, $minutes, $remainingSeconds);
}

/**
 * Fonction de génération d'une token csrf
 * 
 * @return string
 */

function csrfToken(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

return $_SESSION["csrf_token"];
}

/**
 * Fonction de stockage du token dans la page html
 * 
 * @return string
 */
function csrfInput(): string {
    $token = htmlspecialchars(csrfToken(),);
    return '<input type="hidden" name="csrf_token" value = "' . $token .'">';
}

/** 
 * Fonction de verification du token
 * 
 */

function verifyCsrfToken(): void {

    $expectedToken = $_SESSION["csrf_token"] ?? "";
    $receivedToken = $_POST["csrf_token"] ??"";
    
    if (!is_string($expectedToken) ||
    "" === $expectedToken ||
    !is_string ($receivedToken) ||
    !hash_equals($expectedToken, $receivedToken)
    ) {
        handleError("Token CSRF invalid");
}
}