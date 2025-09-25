<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-sm border p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            📚 EpreuveHub - Bibliothèque d'épreuves
        </h1>
        <p class="text-gray-600">
            Découvrez et téléchargez des épreuves d'examens universitaires
        </p>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-600 text-white p-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-file-alt text-3xl mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold"><?= count($exams) ?></h3>
                    <p class="text-blue-100">Épreuves disponibles</p>
                </div>
            </div>
        </div>

        <div class="bg-green-600 text-white p-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-university text-3xl mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold"><?= count($universities) ?></h3>
                    <p class="text-green-100">Universités</p>
                </div>
            </div>
        </div>

        <div class="bg-purple-600 text-white p-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-book text-3xl mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold"><?= count($subjects) ?></h3>
                    <p class="text-purple-100">Matières</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres de recherche -->
    <div class="bg-white p-6 rounded-lg shadow-sm border">
        <h2 class="text-lg font-semibold mb-4">🔍 Rechercher des épreuves</h2>

        <form method="GET" action="<?= base_url('exams') ?>" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="text" name="search"
                       placeholder="Rechercher par titre..."
                       value="<?= $filters['search'] ?? '' ?>"
                       class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">

                <select name="subject"
                        class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Toutes les matières</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject ?>" <?= ($filters['subject'] ?? '') === $subject ? 'selected' : '' ?>>
                            <?= $subject ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="level"
                        class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous les niveaux</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= $level ?>" <?= ($filters['level'] ?? '') === $level ? 'selected' : '' ?>>
                            <?= $level ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="university"
                        class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Toutes les universités</option>
                    <?php foreach ($universities as $university): ?>
                        <option value="<?= $university ?>" <?= ($filters['university'] ?? '') === $university ? 'selected' : '' ?>>
                            <?= $university ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search"></i> Rechercher
                </button>

                <?php if (array_filter($filters)): ?>
                    <a href="<?= base_url('exams') ?>"
                       class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors">
                        <i class="fas fa-times"></i> Effacer
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Liste des épreuves -->
    <div class="space-y-4">
        <h2 class="text-lg font-semibold">
            📋 Épreuves disponibles (<?= count($exams) ?>)
        </h2>

        <?php if (empty($exams)): ?>
            <div class="text-center py-12 bg-white rounded-lg border">
                <i class="fas fa-file-alt text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Aucune épreuve trouvée</p>
                <?php if (!session()->get('logged_in')): ?>
                    <p class="text-sm text-gray-400 mt-2">
                        <a href="<?= base_url('auth/login') ?>" class="text-blue-600 hover:underline">
                            Connectez-vous
                        </a> pour uploader la première épreuve !
                    </p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="grid gap-4">
                <?php foreach ($exams as $exam): ?>
                    <div class="bg-white p-6 rounded-lg border shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <?= esc($exam['title']) ?>
                                </h3>

                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm rounded">
                                        <?= esc($exam['subject']) ?>
                                    </span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-sm rounded">
                                        <?= esc($exam['level']) ?>
                                    </span>
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 text-sm rounded">
                                        <?= esc($exam['year']) ?>
                                    </span>
                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 text-sm rounded">
                                        <?= esc($exam['session']) ?>
                                    </span>
                                </div>

                                <p class="text-gray-600 text-sm mb-2">
                                    🏫 <?= esc($exam['university']) ?>
                                </p>

                                <?php if (!empty($exam['description'])): ?>
                                    <p class="text-gray-600 text-sm mb-3">
                                        <?= esc($exam['description']) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <span>
                                        <i class="fas fa-user"></i>
                                        Par <?= esc($exam['uploader_name'] ?? $exam['uploader_username']) ?>
                                    </span>
                                    <span>
                                        <i class="fas fa-download"></i>
                                        <?= $exam['downloads'] ?> téléchargements
                                    </span>
                                    <span>
                                        <i class="fas fa-file"></i>
                                        <?= number_format($exam['file_size'] / 1024 / 1024, 1) ?> MB
                                    </span>
                                    <span>
                                        <i class="fas fa-calendar"></i>
                                        <?= date('d/m/Y', strtotime($exam['created_at'])) ?>
                                    </span>
                                </div>
                            </div>

                            <a href="<?= base_url('exams/download/' . $exam['id']) ?>"
                            class="ml-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-download"></i> Télécharger
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
