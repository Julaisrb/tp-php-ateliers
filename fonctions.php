<?php
function calculerPlacesRestantes(int $capacite, int $inscrits): int
{
    return $capacite - $inscrits;
}

function obtenirStatut(int $placesRestantes): string
{
    if ($placesRestantes === 0) {
        return 'Complet';
    } elseif ($placesRestantes <= 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }
}

function trouverAtelierParId(array $ateliers, string $id): ?array
{
    foreach ($ateliers as $atelier) {
        if ($atelier['id'] === $id) {
            return $atelier;
        }
    }
    return null;
}