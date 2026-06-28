<?php

function getAllArticles(): array {
    return executeSelect("SELECT * FROM articles ORDER BY id DESC");
}

function findOneArticle(int $id): array {
    return executeSelect(
        "SELECT * FROM articles WHERE id = :id",
        [':id' => $id],
        true
    ) ?: [];
}

function addArticle(string $titre, int $categorieId, string $contenue): void {
    executeUpdate(
        "INSERT INTO articles (titre, contenue, categorie_id) VALUES (:titre, :contenue, :categorie_id)",
        [':titre' => $titre, ':contenue' => $contenue, ':categorie_id' => $categorieId]
    );
}

function updateArticle(int $id, string $titre, int $categorieId, string $contenue): void {
    executeUpdate(
        "UPDATE articles SET titre = :titre, contenue = :contenue, categorie_id = :categorie_id WHERE id = :id",
        [':titre' => $titre, ':contenue' => $contenue, ':categorie_id' => $categorieId, ':id' => $id]
    );
}

function supprimerArticle(int $id): void {
    executeUpdate("DELETE FROM articles WHERE id = :id", [':id' => $id]);
}
