<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-plus text-white text-lg"></i>
                </div>
                <p class="text-sm text-gray-500">Gestion des catégories</p>
            </div>
            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-indigo-600">
                Ajouter une catégorie
            </h1>
        </div>

        <!-- Erreurs -->
        <?php if (!empty($errors)): ?>
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-100 text-red-800 border border-red-200 text-sm space-y-1">
                <?php foreach ($errors as $err): ?>
                    <p><i class="fas fa-exclamation-circle mr-1"></i><?= htmlspecialchars($err) ?></p>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <form method="POST" action="<?= path('categorie', 'ajout') ?>" class="space-y-6">

            <div>
                <label for="libelle" class="block text-sm font-medium text-gray-700 mb-2">Libellé</label>
                <input type="text" id="libelle" name="libelle" required
                    value="<?= htmlspecialchars($old['libelle'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                    placeholder="Ex: Électronique">
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit"
                    class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>Enregistrer
                </button>
                <a href="<?= path('categorie', 'liste') ?>"
                    class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
            </div>
        </form>
    </div>
</div>
