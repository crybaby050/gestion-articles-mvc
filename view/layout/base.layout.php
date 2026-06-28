<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= $pageTitle ?? 'Gestion Articles' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
</head>
<body class="bg-gray-100 min-h-screen font-sans flex flex-col">

<!-- ════════ NAV ════════ -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="<?= path('article', 'liste') ?>" class="flex items-center gap-2 text-xl font-bold">
            <i class="fas fa-boxes text-blue-600 text-2xl"></i>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                GestionArticles
            </span>
        </a>

        <!-- Menu -->
        <div class="flex items-center gap-6">
            <a href="<?= path('article', 'liste') ?>"
               class="text-sm font-medium <?= ($currentAction ?? '') === 'liste' ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' ?> transition-colors">
                <i class="fas fa-list mr-1"></i> Articles
            </a>
            <a href="<?= path('categorie', 'liste') ?>"
               class="text-sm font-medium <?= ($currentAction ?? '') === 'categorieListe' ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' ?> transition-colors">
                <i class="fas fa-folder mr-1"></i> Catégories
            </a>
            <a href="<?= path('article', 'ajout') ?>"
               class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-medium py-2 px-4 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                <i class="fas fa-plus-circle"></i>
                Ajouter
            </a>
        </div>
    </div>
</nav>

<!-- ════════ CONTENU INJECTÉ ════════ -->
<main class="flex-1 p-6">
    <?= $content ?>
</main>

<!-- ════════ FOOTER ════════ -->
<footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-6xl mx-auto px-6 py-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <i class="fas fa-boxes text-blue-600"></i>
            <span class="font-semibold text-gray-700">GestionArticles</span>
        </div>
        <p class="text-sm text-gray-400">© <?= date('Y') ?> GestionArticles. Tous droits réservés.</p>
        <div class="flex items-center gap-4 text-sm text-gray-500">
            <a href="<?= path('article', 'liste') ?>" class="hover:text-blue-600 transition-colors">Articles</a>
            <a href="<?= path('categorie', 'liste') ?>" class="hover:text-blue-600 transition-colors">Catégories</a>
        </div>
    </div>
</footer>

</body>
</html>
