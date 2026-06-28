<div class="max-w-4xl mx-auto">

    <?php if ($success): ?>
        <div class="mb-4 px-4 py-3 rounded-xl bg-green-100 text-green-800 border border-green-200 text-sm">
            <i class="fas fa-check-circle mr-2"></i>
            <?php
                $msgs = [
                    'ajoute'   => 'Catégorie ajoutée avec succès.',
                    'modifie'  => 'Catégorie modifiée avec succès.',
                    'supprime' => 'Catégorie supprimée avec succès.',
                ];
                echo htmlspecialchars($msgs[$success] ?? 'Opération réussie.');
            ?>
        </div>
    <?php endif ?>

    <?php if ($error): ?>
        <div class="mb-4 px-4 py-3 rounded-xl bg-red-100 text-red-800 border border-red-200 text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i>Catégorie introuvable.
        </div>
    <?php endif ?>

    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-folder text-white text-lg"></i>
                </div>
                <p class="text-sm text-gray-500">Gestion des catégories</p>
            </div>
            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-indigo-600">
                Liste des catégories
            </h1>
        </div>

        <!-- Bouton ajout -->
        <div class="mb-6">
            <a href="<?= path('categorie', 'ajout') ?>"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-medium py-2.5 px-5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fas fa-plus-circle"></i>
                <span>Ajouter une catégorie</span>
            </a>
        </div>

        <!-- Tableau -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-50 text-gray-700 text-xs uppercase tracking-wider font-semibold">
                    <tr>
                        <th class="px-6 py-4 text-left">#</th>
                        <th class="px-6 py-4 text-left">Libellé</th>
                        <th class="px-6 py-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php foreach ($categories as $cat): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-400"><?= $cat['id'] ?></td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            <i class="fas fa-folder text-purple-400 mr-2"></i>
                            <?= htmlspecialchars($cat['libelle']) ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="<?= path('categorie', 'modifier', ['id' => $cat['id']]) ?>"
                                   class="inline-flex items-center gap-1 text-yellow-600 hover:text-yellow-800 bg-yellow-100 hover:bg-yellow-200 px-3 py-1 rounded-full transition-all">
                                    <i class="fas fa-edit"></i>
                                    <span class="text-xs font-medium">Modifier</span>
                                </a>
                                <a href="<?= path('categorie', 'supprimer', ['id' => $cat['id']]) ?>"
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
