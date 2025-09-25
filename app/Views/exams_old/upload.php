<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow-sm border">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">
            📤 Uploader une épreuve
        </h2>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('exams/upload') ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>
            
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                    Titre de l'épreuve *
                </label>
                <input type="text" id="title" name="title" required
                       value="<?= old('title') ?>"
                       placeholder="Ex: Examen Final - Mathématiques Appliquées"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">
                        Matière *
                    </label>
                    <input type="text" id="subject" name="subject" required
                           value="<?= old('subject') ?>"
                           placeholder="Ex: Mathématiques"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="level" class="block text-sm font-medium text-gray-700 mb-1">
                        Niveau *
                    </label>
                    <select id="level" name="level" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner un niveau</option>
                        <option value="Licence 1" <?= old('level') === 'Licence 1' ? 'selected' : '' ?>>Licence 1</option>
                        <option value="Licence 2" <?= old('level') === 'Licence 2' ? 'selected' : '' ?>>Licence 2</option>
                        <option value="Licence 3" <?= old('level') === 'Licence 3' ? 'selected' : '' ?>>Licence 3</option>
                        <option value="Master 1" <?= old('level') === 'Master 1' ? 'selected' : '' ?>>Master 1</option>
                        <option value="Master 2" <?= old('level') === 'Master 2' ? 'selected' : '' ?>>Master 2</option>
                        <option value="Doctorat" <?= old('level') === 'Doctorat' ? 'selected' : '' ?>>Doctorat</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-1">
                        Année *
                    </label>
                    <input type="number" id="year" name="year" required
                           value="<?= old('year', date('Y')) ?>"
                           min="2000" max="2030"
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="session" class="block text-sm font-medium text-gray-700 mb-1">
                        Session *
                    </label>
                    <select id="session" name="session" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner une session</option>
                        <option value="Normale" <?= old('session') === 'Normale' ? 'selected' : '' ?>>Session Normale</option>
                        <option value="Rattrapage" <?= old('session') === 'Rattrapage' ? 'selected' : '' ?>>Session de Rattrapage</option>
                        <option value="Contrôle Continu" <?= old('session') === 'Contrôle Continu' ? 'selected' : '' ?>>Contrôle Continu</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="university" class="block text-sm font-medium text-gray-700 mb-1">
                    Université *
                </label>
                <input type="text" id="university" name="university" required
                       value="<?= old('university') ?>"
                       placeholder="Ex: Université de Paris"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                    Description (optionnel)
                </label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Informations supplémentaires sur cette épreuve..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= old('description') ?></textarea>
            </div>

            <div>
                <label for="exam_file" class="block text-sm font-medium text-gray-700 mb-1">
                    Fichier de l'épreuve *
                </label>
                <input type="file" id="exam_file" name="exam_file" required
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">
                    Formats acceptés: PDF, DOC, DOCX, JPG, PNG (max 10MB)
                </p>
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-upload mr-2"></i>
                    Uploader l'épreuve
                </button>
                
                <a href="<?= base_url('dashboard') ?>" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
