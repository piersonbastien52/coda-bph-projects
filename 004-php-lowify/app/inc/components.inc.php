<?php

/**
 * Fonction de mise en page de la page d'un artiste
 * 
 * @param array $artistData
 * @return string
 */
function renderArtistCard(array $artistData): string
{
    $id = htmlspecialchars($artistData["id"]);
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);
    $bio = htmlspecialchars($artistData["biography"]);
    $listeners = htmlspecialchars(
        formaterListeners(($artistData["monthly_listeners"]))
    );

    return <<<HTML
    <div>
        <img src="$cover" alt="cover" />
        <div>
            <a href = "artist.php?id=$id">
            $name
            </a>
            $bio
            $listeners
        </div> 
    </div>
    HTML;
}

/**
 * Fonction de mise en page des musiques d'un artiste
 * 
 * @param array $songData
 * @param bool $isConnected
 * 
 * @return string
 */

function renderSongCard(array $songData, bool $isConnected = false): string
{
    $songId = htmlspecialchars($songData["id"]);
    $songName = htmlspecialchars($songData["name"]);
    $songDuration = htmlspecialchars(formaterDuree($songData["duration"]));
    $songNote = htmlspecialchars($songData["note"]);
    $cover = htmlspecialchars($songData["cover"]);

    $addToPlaylist = "";
    if ($isConnected) {
        $addToPlaylist = '<a href = "add_to_playlist.php?id=' . $songId . '">Ajouter à une playlist</a>';
    }
    return <<<HTML
    <div>
        <img src="$cover" alt="cover" />
        <div>
            $songName 
            $songDuration 
            $songNote
            $addToPlaylist
        </div>
    </div>
    HTML;
}

/**
 * Fonction de mise en page des albums d'un artiste
 * 
 * @param array $albumData
 * 
 * @return string  
 * 
 */

function renderAlbumCard(array $albumData): string
{
    $albumId = htmlspecialchars($albumData["id"]);
    $name = htmlspecialchars($albumData["name"]);
    $cover = htmlspecialchars($albumData["cover"]);
    $sortie = htmlspecialchars(formaterAnneeSortie($albumData["release_date"]));
    return <<<HTML
    <div>
        <img src="$cover" alt="cover" />
        <div>
            <a href = "album.php?id=$albumId">
            $name
            </a>
            $sortie
        </div> 
    </div>
    HTML;
}

/**
 *  Fonction de mise en page des albums
 * 
 * @param array $albumData
 * @param array $artistData
 * @param array $songData
 * @param bool $isConnected
 * @param array $likeSongIds 
 * 
 * @return string
 */
function renderAlbumList(array $albumData, array $artistData, array $songData, bool $isConnected = false, array $likedSongIds = []): string
{
    $artistId = htmlspecialchars($artistData["id"]);
    $artistName = htmlspecialchars($artistData["name"]);
    $albumName = htmlspecialchars($albumData["name"]);
    $albumCover = htmlspecialchars($albumData["cover"]);
    $releaseDate = htmlspecialchars($albumData["release_date"]);
    $songList = "";
foreach ($songData as $songsData) {
    $songId = (int) $songsData["id"];
    $songName = htmlspecialchars($songsData["name"]);
    $songDuration = htmlspecialchars(formaterDuree($songsData["duration"]));
    $songNote = htmlspecialchars($songsData["note"]);

    $likeButton = "";
    $addToPlaylist = "";

    if ($isConnected) {
        $addToPlaylist = '<a href = "add_to_playlist.php?id=' . $songId . '">Ajouter à une playlist</a>';
        $isLiked = in_array($songId, $likedSongIds, true);
        $label = $isLiked ? "Ne plus liker" : "Liker";

        $csrf = csrfInput();
    
        $likeButton = <<<HTML
        <form action="like_song.php" method="post">
            $csrf
            <input type="hidden" name="song_id" value="$songId">
            <button type="submit" class="btn btn-sm btn-outline-primary">
                $label
            </button>
        </form>
        HTML;
        
    }

    
    $songList .= <<<HTML
    <div>
        $songName
        $songDuration
        $songNote
        $likeButton
        $addToPlaylist
    </div>
    HTML; 
}
    return <<<HTML
    <div>
        $albumName
        <a href = "artist.php?id=$artistId">
            $artistName
        </a>
        <div> 
            <img src="$albumCover" alt="cover" />
        </div>
        $releaseDate
        $songList
</div>
HTML; 
}

/**
 * FOnction qui retourne les 5 artistes avec le plus d'auditeurs 
 * 
 * @param array $artistData
 * 
 * @return string 
 */

function topTrending(array $artistData): string{

    $artistId = htmlspecialchars($artistData["id"]);
    $artistName = htmlspecialchars($artistData["name"]);
    $artistCover = htmlspecialchars($artistData["cover"]);
    $artistListeners = htmlspecialchars(formaterListeners($artistData["monthly_listeners"]));

    return <<<HTML
    <div> 
            <img src="$artistCover" alt="cover"/>
        <div>
            <a href = "artist.php?id=$artistId">
                $artistName
            </a>
            $artistListeners
        </div>
    </div>
    HTML;
}

/**
 * Fonction qui retourne les sorties d'albums
 * 
 * @param array $albumData
 * 
 * @return string 
 */

function topRelease(array $albumData):string {

    $albumId = htmlspecialchars($albumData["id"]);
    $albumName = htmlspecialchars($albumData["name"]);
    $albumCover = htmlspecialchars($albumData["cover"]);
    $albumRelease = htmlspecialchars($albumData["release_date"]);

    return <<<HTML
    <div> 
            <img src="$albumCover" alt="cover" />
        <div>
            <a href = "album.php?id=$albumId">
                $albumName musiques 
            </a>
            $albumRelease 
        </div>
    </div>
    HTML;
}

/**
 * Fonction qui retourne les albums avec le plus d'auditeurs 
 * 
 * @param array $albumData
 * 
 * @return string 
 */

function topAlbums(array $albumData):string {

    $albumId = htmlspecialchars($albumData["id"]);
    $albumName = htmlspecialchars($albumData["name"]);
    $albumCover = htmlspecialchars($albumData["cover"]);
    $albumMoyenne = htmlspecialchars($albumData["moyenne"]);

    return <<<HTML
    <div> 
            <img src="$albumCover" alt="cover" />
        <div>
            <a href = "album.php?id=$albumId">
                $albumName
            </a>
            $albumMoyenne
        </div>
    </div>
    HTML;
}

/**
 * Fonction de mise en page de recherche d'artistes
 * 
 * @param array $artistData
 * 
 * @return string
 */
function RenderSearchArtistCard(array $artistData):string{
    $artistId = htmlspecialchars($artistData["id"]);
    $artistName = htmlspecialchars($artistData["name"]);
    $artistCover = htmlspecialchars($artistData["cover"]);

    return <<<HTML
    <div> 
        <img src = "$artistCover" alt = "cover"/>
        <div> 
            <a href = "artist.php?id=$artistId">
                $artistName
            </a>
        </div>
    </div>
    HTML;
}

/**
 * Fonction de mise en page de recherche d'albums
 * 
 * @param array $albumData
 * 
 * @return string
 */
function RenderSearchAlbumCard (array $albumData):string{

$albumId = htmlspecialchars($albumData["id"]);
$albumName = htmlspecialchars($albumData["album_name"]);
$albumCover = htmlspecialchars($albumData["cover"]);
$albumRelease = htmlspecialchars(formaterAnneeSortie($albumData["release_date"]));
$artistId = htmlspecialchars($albumData["artist_id"]);
$artistName = htmlspecialchars($albumData["artist_name"]);

return <<<HTML
    <div>
        <img src="$albumCover" alt="cover" />
        <div>
            <a href="album.php?id=$albumId">$albumName</a>
            <span>$albumRelease</span>
            <a href="artist.php?id=$artistId">$artistName</a>
        </div>
    </div>
    HTML;
}

/**
 * Fonction de mise en page de recherche musiques
 * 
 * @param array $songData
 * 
 * @return string
 */
function renderSearchSongCard(array $songData, bool $isConnected = false): string
{
    $songId = htmlspecialchars($songData["id"]);
    $songName = htmlspecialchars($songData["song_name"]);
    $songDuration = htmlspecialchars(formaterDuree($songData["duration"]));
    $songNote = htmlspecialchars($songData["note"]);
    $albumId = htmlspecialchars($songData["album_id"]);
    $albumName = htmlspecialchars($songData["album_name"]);
    $artistId = htmlspecialchars($songData["artist_id"]);
    $artistName = htmlspecialchars($songData["artist_name"]);
    $addToPlaylist= "";

    if ($isConnected) {
        $addToPlaylist = '<a href = "add_to_playlist.php?id=' . $songId . '">Ajouter à une playlist</a>';
    }

    return <<<HTML
    <div>
        <div>$songName</div>
        <div>$songDuration</div>
        <div>$songNote</div>
        <div>
            Album : <a href="album.php?id=$albumId">
                $albumName
            </a>
        </div>
        <div>
            Artiste : <a href="artist.php?id=$artistId">
                $artistName
            </a>
        </div>
        $addToPlaylist
    </div>
    HTML;
}

/**
 * Fonction de mise en page de la barre de navigation
 * 
 * @return string
 */

function RenderNavBar() : string {

    if (isset($_SESSION["user_id"])){
    $email = htmlspecialchars($_SESSION["user_email"] ?? "");
    
        $account = <<<HTML
        <span>$email</span>
        <a href="logout.php">Déconnexion</a>
HTML;
    } else {
        $account = <<<HTML
        <a href="login.php">Connexion</a>
        <a href="register.php">Inscription</a>
HTML;
    }

    return <<<HTML
    <nav aria-label="Navigation principale">
        <div>
            <a href="index.php">Lowify</a>

            <div>
                <a href="index.php">Accueil</a>
                <a href="artists.php">Artistes</a>

                <form action="search.php" method="get">
                    <input
                        type="search" name="query" placeholder="Rechercher"
                        aria-label="Rechercher">
                    <button type="submit">
                        Rechercher
                    </button>
                </form>
                <div> 
                    <a href = "liked_songs.php">
                        Mes chansons
                    </a>
                    <a href = "playlists.php">
                        Mes Playlists
                    </a>
                </div>
            <div>
                $account
            </div>
            </div>
        </div>
    </nav>
    HTML;
}