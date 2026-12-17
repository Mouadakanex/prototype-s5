<?php

function lire_ficher($chemin){
 
    if(!file_exists($chemin)){
        return [];
    }

    $contenu = file_get_contents($chemin);

    $donnes = json_decode($contenu, true);

    return is_array($donnes) ? $donnes : [];
}

function get_projects(){

    $chemin = __DIR__ . "/data/projects.json";

    return lire_ficher($chemin);
}

?>