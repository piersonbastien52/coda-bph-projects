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
$playlists = [];

try{
    $playlists = $db->executeQuery(<<<SQL
    SELECT p.id, p.name, COUNT(ps.song_id) AS song_count, COALESCE(SUM(s.duration), 0) AS total_duration
    FROM playlist p
    LEFT JOIN playlist_song ps 
    ON ps.playlist_id = p.id
    LEFT JOIN song s
    ON s.id = ps.song_id
    WHERE p.user_id = :user_Id
    GROUP BY p.id, p.name
    ORDER BY p.created_at DESC
    SQL, ["user_Id" => $userId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les playlists");
}

if (iconv_strlen($playlists["name"] > 255)){
    handleError("Le nom de la playlist est trop long.");
}
$playlistRows = "";

foreach ($playlists as $playlist) {
    $playlistId = (int) $playlist["id"];
    $playlistName = htmlspecialchars($playlist["name"]);
    $songCount = (int) $playlist["song_count"];
    $totalDuration = htmlspecialchars(formaterDureePlaylist($playlist["total_duration"]));

    $playlistRows .= <<<HTML
    <tr>
        <td>
            <a href = "playlist.php?id=$playlistId">
                $playlistName
            </a>
        </td>
        <td>$songCount</td>
        <td>$totalDuration</td>
    </tr>
    HTML;
}

if (count($playlists) === 0) {
    $playlistsContent = "<p>Aucune playlist pour le moment</p>";
} else {
    $playlistsContent = <<<HTML
    <div>
        <table>
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Chansons</th>
                    <th scope="col">Durée totale</th>
                </tr>
            </thead>
            <tbody>
                $playlistRows
            </tbody>
        </table>
    </div>
    HTML;
}


$navbar = renderNavbar();
$csrf = csrfInput();

$html = <<<HTML
$navbar
<h1> 
    Mes playlists
</h1>
$playlistsContent
<h2>
    Créer une playlist
</h2>
<form action = "create_playlist.php" method = "POST">
    $csrf
    <div>
        <label for ="playlist-name">
            Nom de la playlist
        </label>
        <input type = "text" id = "playlist-name" name = "name" required>
    </div>
    <button type = "submit"> 
        Créer la playlist
    </button>
</form>

HTML;

echo new HTMLPage("Lowify - Playlists")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();