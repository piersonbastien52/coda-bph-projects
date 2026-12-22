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

$playlistId = validateIntInput($_GET["id"] ?? null);

$csrf = csrfInput();

if ($playlistId == null || $playlistId <= 0) {
    handleError("Playlist introuvable");
}

$userId = (int) $_SESSION["user_id"];

$playlists= [];
try {
    $playlists = $db->executeQuery(<<<SQL
    SELECT p.id, p.name, COUNT(ps.song_id) AS song_count, COALESCE(SUM(s.duration), 0) AS total_duration 
    FROM playlist p
    LEFT JOIN playlist_song ps 
    ON ps.playlist_id = p.id
    LEFT JOIN song s
    ON s.id = ps.song_id
    WHERE p.id = :playlist_Id
    AND p.user_id = :user_Id
    GROUP BY p.id, p.name
    SQL, ["playlist_Id" => $playlistId, "user_Id" => $userId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer la playlist");
}
if (count($playlists) !== 1) {
    handleError("Playlist introuvable");
}
$playlist = $playlists[0];

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
    SELECT s.id, s.name, a.name AS artist, s.duration, s.note
    FROM playlist_song ps 
    INNER JOIN song s
    ON s.id = ps.song_id 
    INNER JOIN artist a
    ON a.id = s.artist_id
    WHERE ps.playlist_id = :playlist_Id 
    ORDER BY ps.added_at ASC, s.id ASC
    SQL, ["playlist_Id" => $playlistId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les chansons de la playlist");
}

$songRows = "";

foreach ($songs as $song) {
    $songId = htmlspecialchars($song["id"]);
    $songName = htmlspecialchars($song["name"]);
    $artistName = htmlspecialchars($song["artist"]);
    $songDuree = htmlspecialchars(formaterDuree($song["duration"]));
    $songNote = htmlspecialchars((string) $song["note"]);

    $songRows .= <<<HTML
    <tr>
        <td>
            $songName
        </td>
        <td>
            $artistName
        </td>
        <td>
            $songDuree
        </td>
        <td>
            $songNote
        </td>
        <td> 
            <form action = "remove_from_playlist.php" method = "POST">
                $csrf
                <input type = "hidden" name = "playlist_id" value = "$playlistId">
                <input type = "hidden" name = "song_id" value = "$songId">
                <button type = "submit">
                    Retirer
                </button>
            </form>
        </td>
    </tr>
    HTML;
} 

if (count($songs) === 0) {
    $songList  = "<p>Aucune chanson dans cette playlist</p>";
} else {
$songList  = <<<HTML
<div> 
    <table>
        <thead>
            <tr>
                <th scope="col">
                    Action
                </th>
                <th scope="col">
                    Titre
                </th>
                <th scope="col">
                    Artiste
                </th>
                <th scope="col">
                    Durée
                </th>
                <th scope="col">
                    Note
                </th>
            </tr>
        </thead>
        <tbody>
            $songRows
        </tbody>
    </table>
</div>
HTML;
}

$playlistName = htmlspecialchars($playlist["name"]);
$songCount = (int) $playlist["song_count"];
$totalDuration =htmlspecialchars(formaterDureePlaylist($playlist["total_duration"]));

$navbar = renderNavbar();
$html = <<<HTML
$navbar
<div>
    <h1>
        $playlistName
    </h1>
    <p>
        Nombre de chanson : $songCount
    </p>
    <p>
        Durée totale : $totalDuration
    </p>
    $songList
    <form action = "delete_playlist.php" method = "POST">
                $csrf
                <input type = "hidden" name = "playlist_id" value = "$playlistId">
                <button type = "submit">
                    Supprimer de la playlist
                </button>
            </form>
    <a href = "playlists.php">
        Retour aux playlists
    </a>
</div>
HTML;

echo new HTMLPage("Lowify - Playlist")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();