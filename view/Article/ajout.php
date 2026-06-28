<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-md">
                    <i class="fas fa-plus text-white text-lg"></i>
                </div>
                <p class="text-sm text-gray-500">Gestion des articles</p>
            </div>
            <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                Ajouter un article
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

        <!-- Formulaire -->
        <form method="POST" action="<?= path('article', 'ajout') ?>" class="space-y-6">

            <div>
                <label for="titre" class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                <input type="text" id="titre" name="titre" required
                    value="<?= htmlspecialchars($old['titre'] ?? '') ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Ex: Chaussure de sport">
            </div>

            <div>
                <label for="categorie" class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                <select name="categorie" id="categorie" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors <?= isset($errors['categorie_id']) ? 'border-red-400' : '' ?>">
                    <option value="">-- Choisir une catégorie --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($old['categorie_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['libelle']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div>
                <label for="contenue" class="block text-sm font-medium text-gray-700 mb-2">Contenu</label>
                <textarea id="contenue" name="contenue" rows="5" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-y"
                    placeholder="Décrivez l'article en détail..."><?= htmlspecialchars($old['contenue'] ?? '') ?></textarea>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" name="enregistrer"
                    class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>Enregistrer
                </button>
                <a href="<?= path('article', 'liste') ?>"
                    class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
            </div>
        </form>
    </div>
</div>
