<footer class="relative bg-white border-t border-gray-100 mt-auto">
    <!-- Gradient top line -->
    <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand -->
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <i class="fas fa-code text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-900">Iqbolshoh<span class="text-indigo-600">Dev</span></span>
                </div>
                <p class="text-gray-500 text-sm leading-relaxed max-w-md mb-6">
                    Zamonaviy veb-interfeyslar va mobil ilovalar yaratiş böyiça 4+ yillik tajribaga ega professional dasturçi.
                </p>
                <div class="flex items-center gap-3">
                    <a href="<?= e(CONTACTS['github']['link']) ?>" target="_blank" rel="noopener" aria-label="GitHub" class="w-10 h-10 bg-gray-100 hover:bg-gray-900 hover:text-white rounded-xl flex items-center justify-center text-gray-600 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fab fa-github text-lg"></i>
                    </a>
                    <a href="<?= e(CONTACTS['telegram']['link']) ?>" target="_blank" rel="noopener" aria-label="Telegram" class="w-10 h-10 bg-gray-100 hover:bg-indigo-500 hover:text-white rounded-xl flex items-center justify-center text-gray-600 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fab fa-telegram text-lg"></i>
                    </a>
                    <a href="<?= e(CONTACTS['linkedin']['link']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn" class="w-10 h-10 bg-gray-100 hover:bg-blue-600 hover:text-white rounded-xl flex items-center justify-center text-gray-600 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fab fa-linkedin-in text-lg"></i>
                    </a>
                    <a href="<?= e(CONTACTS['youtube']['link']) ?>" target="_blank" rel="noopener" aria-label="YouTube" class="w-10 h-10 bg-gray-100 hover:bg-gray-900 hover:text-white rounded-xl flex items-center justify-center text-gray-600 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fab fa-youtube text-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Tezkor havolalar</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="index.php" class="text-gray-500 hover:text-indigo-600 text-sm transition-colors duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 group-hover:text-indigo-600 transition-colors duration-300"></i>
                            Boş sahifa
                        </a>
                    </li>
                    <li>
                        <a href="project.php" class="text-gray-500 hover:text-indigo-600 text-sm transition-colors duration-300 flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 group-hover:text-indigo-600 transition-colors duration-300"></i>
                            Loyihalar
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Boğlaniş</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="<?= e(CONTACTS['email']['link']) ?>" class="text-gray-500 hover:text-indigo-600 text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fas fa-envelope text-gray-400 text-xs"></i>
                            <?= e(CONTACTS['email']['label']) ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e(CONTACTS['phone']['link']) ?>" class="text-gray-500 hover:text-indigo-600 text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fas fa-phone text-gray-400 text-xs"></i>
                            <?= e(CONTACTS['phone']['label']) ?>
                        </a>
                    </li>
                    <li class="text-gray-500 text-sm flex items-start gap-2">
                        <i class="fas fa-map-marker-alt text-gray-400 text-xs mt-1"></i>
                        <span>Toşkent, Özbekiston</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="mt-12 pt-8 border-t border-gray-100">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-gray-400 text-sm">
                    &copy; <?= date('Y') ?> IqbolshohDev. Barça huquqlar himoyalangan.
                </p>
                <div class="flex items-center gap-6">
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-medium">
                        <i class="fas fa-circle text-green-500 text-xs mr-1"></i>Online
                    </span>
                </div>
            </div>
        </div>
    </div>
</footer>