<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">

        <!-- En-tête -->
        <div class="flex flex-wrap items-center justify-between gap-4 p-8 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-file-alt text-white text-lg"></i>
                </div>
                <p class="text-sm text-gray-500">Gestion des articles</p>
            </div>
            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                Détails de l'article #<?= $article['id'] ?>
            </h1>
        </div>

        <!-- Contenu -->
        <div class="p-8">
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl border border-gray-200 p-6 shadow-sm">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Titre</p>
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-tag text-blue-500 mr-2"></i>
                            <?= htmlspecialchars($article['titre']) ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Catégorie</p>
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-folder text-blue-500 mr-2"></i>
                            <?= htmlspecialchars(findCategorieById((int)$article['categorie_id'])) ?>
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-2">Contenu</p>
                    <p class="text-gray-800 leading-relaxed bg-white p-4 rounded-lg border border-gray-100">
                        <i class="fas fa-align-left text-blue-500 mr-2 float-left mt-1"></i>
                        <?= nl2br(htmlspecialchars($article['contenue'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-wrap items-center gap-4 p-8 pt-0">
            <a href="<?= path('article', 'modifier', ['id' => $article['id']]) ?>"
                class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>
            <a href="<?= path('article', 'supprimer', ['id' => $article['id']]) ?>"
                onclick="return confirm('Supprimer cet article ?')"
                class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                <i class="fas fa-trash-alt mr-2"></i>Supprimer
            </a>
            <a href="<?= path('article', 'liste') ?>"
                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>
</div>
