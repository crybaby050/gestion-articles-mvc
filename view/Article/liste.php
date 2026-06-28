<div class="max-w-6xl mx-auto">

    <?php if ($success): ?>
        <div class="mb-4 px-4 py-3 rounded-xl bg-green-100 text-green-800 border border-green-200 text-sm">
            <i class="fas fa-check-circle mr-2"></i>
            <?php
                $msgs = [
                    'ajoute'   => 'Article ajouté avec succès.',
                    'modifie'  => 'Article modifié avec succès.',
                    'supprime' => 'Article supprimé avec succès.',
                ];
                echo htmlspecialchars($msgs[$success] ?? 'Opération réussie.');
            ?>
        </div>
    <?php endif ?>

    <?php if ($error): ?>
        <div class="mb-4 px-4 py-3 rounded-xl bg-red-100 text-red-800 border border-red-200 text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i>Article introuvable.
        </div>
    <?php endif ?>

    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-newspaper text-white text-lg"></i>
                </div>
                <p class="text-sm text-gray-500">Gestion des articles</p>
            </div>
            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                Liste des articles
            </h1>
        </div>

        <!-- Bouton ajout -->
        <div class="mb-6">
            <a href="<?= path('article', 'ajout') ?>"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fas fa-plus-circle"></i>
                <span>Ajouter un article</span>
            </a>
        </div>

        <!-- Tableau -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-50 text-gray-700 text-xs uppercase tracking-wider font-semibold">
                    <tr>
                        <th class="px-6 py-4 text-left">Titre</th>
                        <th class="px-6 py-4 text-left">Catégorie</th>
                        <th class="px-6 py-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php foreach ($articles as $article): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800">
                            <?= htmlspecialchars($article['titre']) ?>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <?= htmlspecialchars(findCategorieById((int)$article['categorie_id'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="<?= path('article', 'detail', ['id' => $article['id']]) ?>"
                                   class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 bg-blue-100 hover:bg-blue-200 px-3 py-1 rounded-full transition-all">
                                    <i class="fas fa-info-circle"></i>
                                    <span class="text-xs font-medium">Détail</span>
                                </a>
                                <a href="<?= path('article', 'modifier', ['id' => $article['id']]) ?>"
                                   class="inline-flex items-center gap-1 text-yellow-600 hover:text-yellow-800 bg-yellow-100 hover:bg-yellow-200 px-3 py-1 rounded-full transition-all">
                                    <i class="fas fa-edit"></i>
                                    <span class="text-xs font-medium">Modifier</span>
                                </a>
                                <a href="<?= path('article', 'supprimer', ['id' => $article['id']]) ?>"
                                   class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-1 rounded-full transition-all">
                                    <i class="fas fa-trash-alt"></i>
                                    <span class="text-xs font-medium">Supprimer</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
