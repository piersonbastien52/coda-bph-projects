<?php

session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";
require_once "inc/auth.inc.php";

requireLogin();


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

$userId = (int) $_SESSION["user_id"];
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {

    verifyCsrfToken();

    //Récupération et validation des Ids 
    $songId = validateIntInput($_POST["song_id"] ?? null);
    $playlistId = validateIntInput($_POST["playlist_id"] ?? null);

    if ($songId === null || $songId <= 0 ) {
        handleError("Chanson non trouvée");
    }

    if ($playlistId === null || $playlistId <= 0 ) {
        handleError("Playlist non trouvée");
    }

    //Vérification de la chanson dans la base de données
    $songs = [];
    try {
        $songs = $db->executeQuery(<<<SQL
        SELECT id 
        FROM song
        WHERE id = :song_Id
        SQL, ["song_Id" => $songId]);
    } catch (PDOException $e) {
        handleError("Chanson non trouvée");
    }
    if (count($songs) !== 1) {
        handleError("Chanson non trouvée");
    }

    //Vérification de la playlist dans la base de données
    $playlists = [];
    try {
        $playlists = $db->executeQuery(<<<SQL
        SELECT id 
        FROM playlist
        WHERE id = :playlist_Id
        AND user_Id = :user_Id
        SQL, ["user_Id" => $userId, "playlist_Id" => $playlistId]);
    } catch (PDOException $e) {
        handleError("Playlist non trouvée");
    }
    if (count($playlists) !== 1) {
        handleError("Playlist non trouvée");
    }

    //Vérification que la chanson n'est pas dans la playlist
    $inPlaylist = [];
    try {
        $inPlaylist = $db->executeQuery(<<<SQL
        SELECT  1
        FROM playlist_song
        WHERE playlist_id = :playlist_Id
        AND song_id = :song_Id
        SQL, ["song_Id" => $songId, "playlist_Id" => $playlistId]);
    } catch (PDOException $e) {
        handleError("Impossible de Vérifier l'état de la playlist");
    }
    if (count($inPlaylist) > 0) {
        handleError("Cette chanson est déjà dans la playlist");
    }

    //insertion de la chanson dans la base de données 
    try {
        $db->executeUpdate(<<<SQL
        INSERT INTO playlist_song (playlist_id, song_id)
        VALUES (:playlist_Id, :song_Id)
        SQL, ["song_Id" => $songId, "playlist_Id" => $playlistId]);
    } catch (PDOException $e) {
        handleError("Impossible d'ajouter la chanson à la playlist");
    }

    header("Location: playlist.php?id=" . $playlistId);
    exit;
}

$songId = validateIntInput($_GET["id"] ?? null);

if ($songId === null || $songId <= 0) {
    handleError("Chanson non trouvée");
}

//Vérification de la chansons dans la base de données 
$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT id, name
    FROM song 
    WHERE id = :song_Id
    SQL, ["song_Id"=> $songId]);
} catch (PDOException $e) {
    handleError("Chanson non trouvée");
}

if (count($songs) !== 1) {
    handleError("Chanson non trouvée");
}

$song = $songs[0];

//Vérification des playlists de l'utilisateur dans la base de données 
$playlists = [];    
try {
    $playlists = $db->executeQuery(<<<SQL
    SELECT id, name
    FROM playlist
    WHERE user_id = :user_Id
    ORDER BY created_at DESC
    SQL, ["user_Id" => $userId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les playlists");
}

$songId = (int) $song["id"];
$songName = htmlspecialchars($song["name"]);

//Cas où l'utilisateur n'a pas de playlist 
if (count($playlists) === 0) {
$form = <<<HTML
<p>
    Vous n'avez pas encore de playlist
</p>
<a 
    href ="playlists.php">Créer une playlist ici
</a>
HTML;
} else {
    // Cas où l'utilisateur a plusieurs playlist
    $selectPlaylist = "";

    foreach ($playlists as $playlist) {
        $playlistId = validateIntInput($playlist["id"]);
        $playlistName = htmlspecialchars($playlist["name"]);

        $selectPlaylist .= <<<HTML
        <option value = "$playlistId">
            $playlistName
        </option>
        HTML;
    }

    $csrf = csrfInput();

    $form = <<<HTML
    <form action = "add_to_playlist.php" method = "POST">
        $csrf
        <input type = "hidden" name = "song_id"  value = "$songId">
        <label for = "playlist_id">
            Playlist : 
        </label>
        <select id = "playlist_id" name = "playlist_id" required>
            $selectPlaylist
        </select>
        <button type = "submit">
            Ajouter
        </button>
    </form>
    HTML;
}

$navbar = RenderNavBar();

$html = <<<HTML
$navbar

<h2>
    Ajouter $songName à une playlist
</h2>
<div>
    $form
</div>
HTML;

echo new HTMLPage("Lowify - Ajouter à une playlist")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();