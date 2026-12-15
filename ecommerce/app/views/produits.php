<?php

function tous_les_produits(): array
{
    $sql = 'SELECT p.id, p.nom, p.prix, p.photo, c.nom AS categorie_nom
            FROM produit p
            JOIN categorie c ON p.categorie_id = c.id
            ORDER BY p.id DESC';
    return Flight::db()->query($sql)->fetchAll();
}

function ajouter_produit(string $nom, float $prix, string $description, int $note, string $photo, int $categorieId): void
{
    $stmt = Flight::db()->prepare(
        'INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
         VALUES (:nom, :prix, :description, :note, :photo, :categorie_id)'
    );
    $stmt->execute([
        ':nom' => $nom,
        ':prix' => $prix,
        ':description' => $description,
        ':note' => $note,
        ':photo' => $photo,
        ':categorie_id' => $categorieId,
    ]);
}