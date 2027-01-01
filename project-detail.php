<?php
require __DIR__ . '/includes/app.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$project = project_find((int) $id);

if ($project === null) {
    http_response_code(404);
}

$pageTitle = $project['title'] ?? 'Topilmadi';
$pageDescription = $project['description'] ?? null;
$active = 'projects';
$link = safe_url($project['link'] ?? null);
$others = $project === null ? [] : array_slice(
    array_values(array_filter(projects_sorted(), fn ($p) => (int) $p['id'] !== (int) $project['id'])),
    0,
    3
);
?>
<!doctype html>
<html lang="uz">

<head>
  <?php include __DIR__ . '/components/head.php' ?>
</head>

<body class="antialiased text-gray-800">
  <div class="min-h-screen flex flex-col">
    <?php include __DIR__ . '/components/header.php' ?>

    <main class="flex-grow">
      <?php if ($project === null) : ?>
        <section class="py-24 max-w-xl mx-auto px-4 text-center">
          <div class="text-6xl text-indigo-200 mb-6"><i class="fas fa-folder-open"></i></div>
          <h1 class="text-3xl font-bold text-gray-900">Loyiha topilmadi</h1>
          <p class="mt-3 text-gray-500">Bu havola eskirgan yoki loyiha öçirilgan.</p>
          <a href="project.php" class="mt-8 inline-flex items-center bg-gray-900 text-white px-6 py-3 rounded-full font-medium hover:bg-gray-800 transition shadow-md">
            <i class="fas fa-arrow-left mr-2 text-sm"></i> Barça loyihalar
          </a>
        </section>
      <?php else : ?>
        <section class="relative overflow-hidden bg-gradient-to-br from-white via-indigo-50/40 to-white py-12 md:py-16">
          <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-gray-400 mb-6" aria-label="Breadcrumb">
              <a href="index.php" class="hover:text-indigo-600">Boş sahifa</a>
              <span class="mx-2">/</span>
              <a href="project.php" class="hover:text-indigo-600">Loyihalar</a>
              <span class="mx-2">/</span>
              <span class="text-gray-600"><?= e($project['title']) ?></span>
            </nav>

            <div class="grid gap-10 md:grid-cols-2 items-center">
              <div class="relative aspect-[3/2] rounded-2xl overflow-hidden shadow-xl bg-gradient-to-br <?= e($project['gradient'] ?? 'from-indigo-400 to-purple-500') ?> flex items-center justify-center text-white text-7xl">
                <i class="<?= e($project['icon'] ?? 'fas fa-code') ?>"></i>
                <?php if (!empty($project['image']) && is_safe_url((string) $project['image'])) : ?>
                  <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" class="absolute inset-0 w-full h-full object-cover" onerror="this.remove()">
                <?php endif ?>
              </div>

              <div>
                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wide mb-4">
                  <?= (int) $project['year'] ?>
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight"><?= e($project['title']) ?></h1>
                <p class="mt-4 text-lg text-gray-600"><?= e($project['description']) ?></p>

                <div class="mt-6 flex flex-wrap gap-2">
                  <?php foreach (($project['tags'] ?? []) as $tag) : ?>
                    <span class="bg-white border border-gray-200 text-gray-700 text-xs px-3 py-1 rounded-full"><?= e($tag) ?></span>
                  <?php endforeach ?>
                </div>

                <div class="mt-8 flex flex-wrap gap-4">
                  <?php if ($link !== '#') : ?>
                    <a href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center bg-gray-900 text-white px-6 py-3 rounded-full font-medium hover:bg-gray-800 transition shadow-md">
                      <i class="fas fa-external-link-alt mr-2 text-sm"></i> Saytni köriş
                    </a>
                  <?php endif ?>
                  <a href="project.php" class="inline-flex items-center border border-gray-300 text-gray-800 px-6 py-3 rounded-full font-medium hover:bg-gray-100 transition">
                    <i class="fas fa-arrow-left mr-2 text-sm"></i> Barça loyihalar
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>

        <?php if (!empty($project['details'])) : ?>
          <section class="py-12 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Loyiha haqida</h2>
            <div class="text-gray-600 leading-relaxed space-y-4">
              <?php foreach (preg_split('/\n{2,}/', (string) $project['details']) as $paragraph) : ?>
                <p><?= nl2br(e($paragraph)) ?></p>
              <?php endforeach ?>
            </div>
          </section>
        <?php endif ?>

        <?php if ($others !== []) : ?>
          <section class="py-12 border-t border-gray-100 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
              <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Boşqa loyihalar</h2>
              <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($others as $p) : ?>
                  <?php include __DIR__ . '/components/project-card.php' ?>
                <?php endforeach ?>
              </div>
            </div>
          </section>
        <?php endif ?>
      <?php endif ?>
    </main>

    <?php include __DIR__ . '/components/footer.php' ?>
  </div>
</body>

</html>
