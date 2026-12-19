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
    $title = htmlspecialchars($songData["name"]);
    $durée = htmlspecialchars(formaterDuree($songData["duration"]));
    $note = htmlspecialchars($songData["note"]);
    $cover = htmlspecialchars($songData["cover"]);
    return <<<HTML
    <div>
        <img src="$cover" alt="cover" />
        <div>
            $title 
            $durée 
            $note
        </div> 
    </div>
    HTML;
}

function renderAlbumCard(array $albumData): string
{
    $name = htmlspecialchars($albumData["name"]);
    $cover = htmlspecialchars($albumData["cover"]);
    $sortie = htmlspecialchars(formaterAnneeSortie($albumData["release_date"]));
    return <<<HTML
    <div>
        <img src="$cover" alt="cover" />
        <div>
            $name
            $sortie
        </div> 
    </div>
    HTML;
}
