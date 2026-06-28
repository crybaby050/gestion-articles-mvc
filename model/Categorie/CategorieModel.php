<?php

function findAllCategories(): array {
    return executeSelect("SELECT * FROM categories ORDER BY libelle");
}

function findCategorieById(int $id): string {
    $row = executeSelect(
        "SELECT libelle FROM categories WHERE id = :id",
        [':id' => $id],
        true
    );
    return $row ? $row['libelle'] : '';
}

function addCategorie(string $libelle): void {
    executeUpdate(
        "INSERT INTO categories (libelle) VALUES (:libelle)",
        [':libelle' => $libelle]
    );
}

function updateCategorie(int $id, string $libelle): void {
    executeUpdate(
        "UPDATE categories SET libelle = :libelle WHERE id = :id",
        [':libelle' => $libelle, ':id' => $id]
    );
}

function supprimerCategorie(int $id): void {
    executeUpdate("DELETE FROM categories WHERE id = :id", [':id' => $id]);
}

function findOneCategorie(int $id): array {
    return executeSelect(
        "SELECT * FROM categories WHERE id = :id",
        [':id' => $id],
        true
    ) ?: [];
}
