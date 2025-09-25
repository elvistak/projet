<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'EpreuveHub' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="<?= base_url() ?>" class="text-xl font-semibold text-blue-600">
                        📚 EpreuveHub
                    </a>
                </div>
                
                <nav class="flex items-center space-x-4">
                    <?php if (session()->get('logged_in')): ?>
                        <a href="<?= base_url('dashboard') ?>" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                        <a href="<?= base_url('exams/upload') ?>" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-upload"></i> Uploader
                        </a>
                        <div class="relative" id="userMenuWrapper">
                            <button id="userMenuBtn" type="button" class="text-gray-700 hover:text-blue-600 flex items-center focus:outline-none">
                                <i class="fas fa-user"></i>
                                <span class="ml-1"><?= session()->get('name') ?></span>
                                <i class="fas fa-chevron-down ml-1"></i>
                            </button>
                            <div id="userMenuDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 hidden z-20">
                                <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                                </a>
                            </div>
                        </div>
                        <script>
                        // Menu déroulant au clic
                        document.addEventListener('DOMContentLoaded', function() {
                            var btn = document.getElementById('userMenuBtn');
                            var dropdown = document.getElementById('userMenuDropdown');
                            var wrapper = document.getElementById('userMenuWrapper');
                            btn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                dropdown.classList.toggle('hidden');
                            });
                            document.addEventListener('click', function(e) {
                                if (!wrapper.contains(e.target)) {
                                    dropdown.classList.add('hidden');
                                }
                            });
                        });
                        </script>
                    <?php else: ?>
                        <a href="<?= base_url('auth/login') ?>" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                        <a href="<?= base_url('auth/register') ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            <i class="fas fa-user-plus"></i> Inscription
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Messages Flash -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p>&copy; Tene EpreuveHub. Plateforme de partage d'épreuves universitaires.</p>
            </div>
        </div>
    </footer>
</body>
</html>
