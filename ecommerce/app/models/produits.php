<?php
function fiche_produit($id) {
    $db = Flight::db();

    $sql = "SELECT * FROM produit WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}