<?php
/**
 * fonction de vérification de session 
 * @return void
 */
function requireLogin(): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}