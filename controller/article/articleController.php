<?php
require_once ROOT . "model/Article/ArticleModel.php";
require_once ROOT . "model/Categorie/CategorieModel.php";

/* ── LISTE ── */
$liste = function () {
    $articles   = getAllArticles();
    $categories = findAllCategories();
    $pageTitle  = 'Liste des articles';
    $success    = $_GET['success'] ?? null;
    $error      = $_GET['error']   ?? null;

    loadView('Article/liste', compact('articles', 'categories', 'pageTitle', 'success', 'error'));
};

/* ── AJOUT ── */
$ajout = function () {
    $categories = findAllCategories();
    $pageTitle  = 'Ajouter un article';
    $errors     = [];
    $old        = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = [
            'titre'        => trim($_POST['titre']     ?? ''),
            'categorie_id' => (int)($_POST['categorie'] ?? 0),
            'contenue'     => trim($_POST['contenue']   ?? ''),
        ];

        $errors = validate($old, [
            'titre'    => ['required', 'min:3', 'max:255'],
            'contenue' => ['required', 'min:10'],
        ]);

        if ($old['categorie_id'] < 1) {
            $errors['categorie_id'] = 'La catégorie est obligatoire.';
        }

        if (empty($errors)) {
            addArticle($old['titre'], $old['categorie_id'], $old['contenue']);
            header('Location: ' . path('article', 'liste') . '?success=ajoute');
            exit();
        }
    }

    loadView('Article/ajout', compact('categories', 'pageTitle', 'errors', 'old'));
};

/* ── DETAIL ── */
$detail = function () {
    $id      = (int)($_REQUEST['id'] ?? 0);
    $article = findOneArticle($id);

    if (empty($article)) {
        header('Location: ' . path('article', 'liste') . '?error=introuvable');
        exit();
    }

    $pageTitle = 'Détail — ' . htmlspecialchars($article['titre']);
    loadView('Article/detail', compact('article', 'pageTitle'));
};

/* ── MODIFIER ── */
$modifier = function () {
    $id      = (int)($_REQUEST['id'] ?? 0);
    $article = findOneArticle($id);

    if (empty($article)) {
        header('Location: ' . path('article', 'liste') . '?error=introuvable');
        exit();
    }

    $categories = findAllCategories();
    $pageTitle  = 'Modifier l\'article';
    $errors     = [];
    $old        = $article;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = [
            'titre'        => trim($_POST['titre']     ?? ''),
            'categorie_id' => (int)($_POST['categorie'] ?? 0),
            'contenue'     => trim($_POST['contenue']   ?? ''),
        ];

        $errors = validate($old, [
            'titre'    => ['required', 'min:3', 'max:255'],
            'contenue' => ['required', 'min:10'],
        ]);

        if ($old['categorie_id'] < 1) {
            $errors['categorie_id'] = 'La catégorie est obligatoire.';
        }

        if (empty($errors)) {
            updateArticle($id, $old['titre'], $old['categorie_id'], $old['contenue']);
            header('Location: ' . path('article', 'liste') . '?success=modifie');
            exit();
        }
    }

    loadView('Article/modifier', compact('article', 'categories', 'pageTitle', 'errors', 'old'));
};

/* ── SUPPRIMER ── */
$supprimer = function () {
    $id = (int)($_REQUEST['id'] ?? 0);

    if ($id > 0) {
        $article = findOneArticle($id);
        if (!empty($article)) {
            supprimerArticle($id);
            header('Location: ' . path('article', 'liste') . '?success=supprime');
            exit();
        }
    }

    header('Location: ' . path('article', 'liste') . '?error=introuvable');
    exit();
};

/* ── DISPATCH ── */
$actions = [
    'liste'     => $liste,
    'ajout'     => $ajout,
    'detail'    => $detail,
    'modifier'  => $modifier,
    'supprimer' => $supprimer,
];

$action = $_REQUEST['action'] ?? 'liste';
$GLOBALS['currentAction'] = $action;

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    http_response_code(404);
    echo "Page introuvable";
    exit();
}