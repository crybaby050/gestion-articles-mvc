<?php
require_once ROOT . "model/Categorie/CategorieModel.php";

/* ── LISTE ── */
$liste = function () {
    $categories = findAllCategories();
    $pageTitle  = 'Liste des catégories';
    $success    = $_GET['success'] ?? null;
    $error      = $_GET['error']   ?? null;

    loadView('Categorie/liste', compact('categories', 'pageTitle', 'success', 'error'));
};

/* ── AJOUT ── */
$ajout = function () {
    $pageTitle = 'Ajouter une catégorie';
    $errors    = [];
    $old       = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = ['libelle' => trim($_POST['libelle'] ?? '')];

        $errors = validate($old, [
            'libelle' => ['required', 'min:2', 'max:100'],
        ]);

        if (empty($errors)) {
            addCategorie($old['libelle']);
            header('Location: ' . path('categorie', 'liste') . '?success=ajoute');
            exit();
        }
    }

    loadView('Categorie/ajout', compact('pageTitle', 'errors', 'old'));
};

/* ── MODIFIER ── */
$modifier = function () {
    $id        = (int)($_REQUEST['id'] ?? 0);
    $categorie = findOneCategorie($id);

    if (empty($categorie)) {
        header('Location: ' . path('categorie', 'liste') . '?error=introuvable');
        exit();
    }

    $pageTitle = 'Modifier la catégorie';
    $errors    = [];
    $old       = $categorie;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = ['libelle' => trim($_POST['libelle'] ?? '')];

        $errors = validate($old, [
            'libelle' => ['required', 'min:2', 'max:100'],
        ]);

        if (empty($errors)) {
            updateCategorie($id, $old['libelle']);
            header('Location: ' . path('categorie', 'liste') . '?success=modifie');
            exit();
        }
    }

    loadView('Categorie/modifier', compact('categorie', 'pageTitle', 'errors', 'old'));
};

/* ── SUPPRIMER ── */
$supprimer = function () {
    $id = (int)($_REQUEST['id'] ?? 0);

    if ($id > 0) {
        $categorie = findOneCategorie($id);
        if (!empty($categorie)) {
            supprimerCategorie($id);
            header('Location: ' . path('categorie', 'liste') . '?success=supprime');
            exit();
        }
    }

    header('Location: ' . path('categorie', 'liste') . '?error=introuvable');
    exit();
};

/* ── DISPATCH ── */
$actions = [
    'liste'     => $liste,
    'ajout'     => $ajout,
    'modifier'  => $modifier,
    'supprimer' => $supprimer,
];

$action = $_REQUEST['action'] ?? 'liste';
$GLOBALS['currentAction'] = 'categorieListe';

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    http_response_code(404);
    echo "Page introuvable";
    exit();
}