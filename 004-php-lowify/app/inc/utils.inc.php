<?php
/**
 * Summary of handleError
 * @param string $message
 * @return never
 */
function handleError(string $message): void
{
    echo $message;
    exit;
}

/**
 * Summary of validateIntInput
 * @param mixed $input
 * @return int|null
 */
function validateIntInput(mixed $input): null|int
{
    //on nettoie l'input 
    $sanitized = htmlspecialchars($input ?? "");

    //on valide que c'est bien un entier
    $validatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    //si la validation passe, on revoie l'entier, sinon null 
    return $validatedInt !== false ? (int) $validatedInt : null;
}