<?php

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
            <a href = "/artist.php?id=$id">
            $name
            </a>
            $bio
            $listeners
        </div> 
    </div>
    HTML;
}

function renderSongCard(array $songData): string
{
    $songName = htmlspecialchars($songData["name"]);
    $songDuration = htmlspecialchars(formaterDuree($songData["duration"]));
    $songNote = htmlspecialchars($songData["note"]);
    $cover = htmlspecialchars($songData["cover"]);
    return <<<HTML
    <div>
        <img src="$cover" alt="cover" />
        <div>
            $songName 
            $songDuration 
            $songNote
        </div>
    </div>
    HTML;
}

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

function renderAlbumList(array $albumData, array $artistData, array $songData): string
{
    $artistId = htmlspecialchars($artistData["id"]);
    $artistName = htmlspecialchars($artistData["name"]);
    $albumName = htmlspecialchars($albumData["name"]);
    $albumCover = htmlspecialchars($albumData["cover"]);
    $releaseDate = htmlspecialchars($albumData["release_date"]);
    $songList = "";
foreach ($songData as $songsData) {
    $songName = htmlspecialchars($songsData["name"]);
    $songDuration = htmlspecialchars(formaterDuree($songsData["duration"]));
    $songNote = htmlspecialchars($songsData["note"]);
    $songList .= <<<HTML
    <div>
        $songName
        $songDuration
        $songNote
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


function topTrending(array $artistData){

    $artistId = htmlspecialchars($artistData["id"]);
    $artistName = htmlspecialchars($artistData["name"]);
    $artistCover = htmlspecialchars($artistData["cover"]);
    $artistListeners = htmlspecialchars(formaterListeners($artistData["monthly_listeners"]));

    return <<<HTML
    <div> 
            <img src="$artistCover" alt="cover" />
        <div>
            <a href = "artist.php?id=$artistId">
                $artistName
            </a>
            $artistListeners
        </div>
            <a href = "artists.php">
                Tous les artistes
            </a>
    </div>
    HTML;
}

function topRelease(array $albumData){

    $albumId = htmlspecialchars($albumData["id"]);
    $albumName = htmlspecialchars($albumData["name"]);
    $albumCover = htmlspecialchars($albumData["cover"]);
    $albumRelease = htmlspecialchars($albumData["release_date"]);

    return <<<HTML
    <div> 
            <img src="$albumCover" alt="cover" />
        <div>
            <a href = "album.php?id=$albumId">
                $albumName
            </a>
            $albumRelease 
        </div>
    </div>
    HTML;
}


function topAlbums(array $albumData){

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