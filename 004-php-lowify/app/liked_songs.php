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
    handleError("Impossible de se connecter à la base de données.");
}


$userId = (int) $_SESSION["user_id"];

//liste les titre likés apr l'utilisateur
$existingLikes = [];
try {
    $existingLikes = $db->executeQuery(<<<SQL
    SELECT s.name AS titre, a.name AS artist, alb.name AS album, s.duration, s.id
    FROM song_like sl
    INNER JOIN song s
    ON s.id = sl.song_id 
    INNER JOIN artist a
    ON s.artist_id = a.id
    INNER JOIN album alb
    ON alb.id = s.album_id
    WHERE sl.user_id = :user_Id
    ORDER BY liked_at DESC
    SQL, ["user_Id" => $userId]);
} catch (PDOException $e) {
    handleError("Impossible de récupérer les chansons likées");
}

$likedSongRows = "";

foreach ($existingLikes as $likes) {
    $songId = htmlspecialchars($likes["id"]);
    $titre = htmlspecialchars($likes["titre"]);
    $artist = htmlspecialchars($likes["artist"]);
    $album = htmlspecialchars($likes["album"]);
    $duree = htmlspecialchars(formaterDuree($likes["duration"]));


    $addToPlaylist = '<a href = "add_to_playlist.php?id=' . $songId . '">Ajouter à une playlist</a>';
    $csrf = csrfInput();

    $likedSongRows .= <<<HTML
    <tr>
        <td>$titre</td>
        <td>$artist</td>
        <td>$album</td>
        <td>$duree</td>
        <td>
            <form action="like_song.php" method="post">
                $csrf
                <input type="hidden" name="song_id" value="$songId">
                <button type="submit">
                    Ne plus liker
                </button>
            </form>
            $addToPlaylist
        </td>
    </tr>
    HTML;
}

if (count($existingLikes) === 0) {
    $likedSongsContent = "<p>Aucune chanson likée pour le moment.</p>";
} else {
    $likedSongsContent = <<<HTML
    <div>
        <table>
            <thead>
                <tr>
                    <th scope="col">Titre</th>
                    <th scope="col">Artiste</th>
                    <th scope="col">Album</th>
                    <th scope="col">Durée</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                $likedSongRows
            </tbody>
        </table>
    </div>
    HTML;
}

$navbar = renderNavbar();

$html = <<<HTML
$navbar
<div>
    <h2>Chansons likées</h2>
    $likedSongsContent
</div>
HTML;

echo new HTMLPage("Lowify - Chansons likées")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addContent($html)
    ->render();