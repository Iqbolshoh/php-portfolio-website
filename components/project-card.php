<?php
/** @var array<string, mixed> $p one project from data/projects.json */
$detailUrl = 'project-detail.php?id=' . (int) $p['id'];
?>
<article class="project-card bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden flex flex-col">
  <a href="<?= e($detailUrl) ?>" class="relative h-48 bg-gradient-to-br <?= e($p['gradient'] ?? 'from-indigo-400 to-purple-500') ?> flex items-center justify-center text-white text-5xl overflow-hidden">
    <i class="<?= e($p['icon'] ?? 'fas fa-code') ?>"></i>
    <?php if (!empty($p['image']) && is_safe_url((string) $p['image'])) : ?>
      <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover" onerror="this.remove()">
    <?php endif ?>
  </a>
  <div class="p-5 flex flex-col flex-grow">
    <h3 class="text-xl font-bold text-gray-900">
      <a href="<?= e($detailUrl) ?>" class="hover:text-indigo-600 transition-colors"><?= e($p['title']) ?></a>
    </h3>
    <p class="text-gray-500 text-sm mt-1"><?= e($p['description']) ?></p>

    <div class="mt-4 flex flex-wrap gap-2">
      <?php foreach (($p['tags'] ?? []) as $tag) : ?>
        <span class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full"><?= e($tag) ?></span>
      <?php endforeach ?>
    </div>

    <div class="mt-auto pt-4 flex items-center justify-between">
      <a href="<?= e($detailUrl) ?>" class="text-indigo-600 font-medium text-sm hover:underline flex items-center gap-1">
        Batafsil <i class="fas fa-arrow-right text-xs"></i>
      </a>
      <span class="text-gray-400 text-xs"><?= (int) ($p['year'] ?? 0) ?></span>
    </div>
  </div>
</article>
