<?php
/**
 * Summary of handleError
 * @param string $message
 * @return never
 */
function handleError(string $message): void
{
    $messageError =urlencode($message);
    header("Location: error.php?message=$messageError");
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

function formaterListeners($listeners): string
{

    if ($listeners >= 1000 && $listeners < 1000000) {
        $listeners = $listeners / 1000;
        $listeners = round($listeners, 1);

        $listeners .= "k";
        return $listeners;
    }
    if ($listeners >= 1000000) {
        $listeners = $listeners / 1000000;
        $listeners = round($listeners, 1);
        $listeners .= "M";
        return $listeners;
    }
    return (string) $listeners;
}



function formaterDuree($duration): string
{
    $minutes = intdiv($duration, 60);
    $rest = $duration % 60;
    return sprintf('%02d:%02d', $minutes, $rest);
}



function formaterAnneeSortie(string $release_date): string
{
    if ($release_date === '' || $release_date === null) {
        return "";

    }
    return substr($release_date, 0, 4);
}