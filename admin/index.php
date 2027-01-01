<?php
require __DIR__ . '/../includes/app.php';
require __DIR__ . '/_layout.php';

require_admin();
$projects = projects_sorted();

admin_header('Admin · Loyihalar');
?>
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Loyihalar</h1>
    <p class="text-gray-500 mt-1">Jami: <?= count($projects) ?> ta · data/projects.json</p>
  </div>
  <a href="edit.php" class="inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-500/25 transition">
    <i class="fas fa-plus mr-2 text-xs"></i> Yangi loyiha
  </a>
</div>

<?php if ($projects === []) : ?>
  <div class="bg-white rounded-2xl border border-dashed border-gray-200 p-12 text-center text-gray-400">
    Hozirça loyihalar yöq. Birinçisini qöşing.
  </div>
<?php else : ?>
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 divide-y divide-gray-100">
    <?php foreach ($projects as $p) : ?>
      <div class="flex items-center gap-4 p-4">
        <div class="relative w-16 h-12 shrink-0 rounded-lg overflow-hidden bg-gradient-to-br <?= e($p['gradient'] ?? 'from-indigo-400 to-purple-500') ?> flex items-center justify-center text-white">
          <i class="<?= e($p['icon'] ?? 'fas fa-code') ?>"></i>
          <?php if (!empty($p['image']) && is_safe_url((string) $p['image'])) : ?>
            <img src="<?= e($p['image']) ?>" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover" onerror="this.remove()">
          <?php endif ?>
        </div>
        <div class="min-w-0 flex-1">
          <div class="font-semibold text-gray-900 truncate"><?= e($p['title']) ?></div>
          <div class="text-xs text-gray-400 truncate">
            #<?= (int) $p['id'] ?> · <?= (int) ($p['year'] ?? 0) ?> · <?= e(implode(', ', $p['tags'] ?? [])) ?>
          </div>
        </div>
        <div class="flex items-center gap-1 shrink-0">
          <a href="../project-detail.php?id=<?= (int) $p['id'] ?>" target="_blank" rel="noopener" title="Köriş" aria-label="Köriş"
            class="w-9 h-9 inline-flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100"><i class="fas fa-eye"></i></a>
          <a href="edit.php?id=<?= (int) $p['id'] ?>" title="Tahrirlaş" aria-label="Tahrirlaş"
            class="w-9 h-9 inline-flex items-center justify-center rounded-lg text-indigo-600 hover:bg-indigo-50"><i class="fas fa-pen"></i></a>
          <form method="post" action="delete.php" onsubmit="return confirm('Bu loyihani öçirasizmi?');">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button type="submit" title="Öçiriş" aria-label="Öçiriş"
              class="w-9 h-9 inline-flex items-center justify-center rounded-lg text-red-500 hover:bg-red-50"><i class="fas fa-trash"></i></button>
          </form>
        </div>
      </div>
    <?php endforeach ?>
  </div>
<?php endif ?>
<?php admin_footer();
