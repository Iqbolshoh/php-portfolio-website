<?php
require __DIR__ . '/includes/app.php';

$projects = projects_sorted();
$pageTitle = 'Loyihalar';
$active = 'projects';
?>
<!doctype html>
<html lang="uz">

<head>
  <?php include __DIR__ . '/components/head.php' ?>
</head>

<body class="antialiased text-gray-800">
  <div class="min-h-screen flex flex-col">
    <!-- Header -->
    <?php include __DIR__ . '/components/header.php' ?>

    <!-- Main Content -->
    <main class="flex-grow">
      <section class="py-16 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h1 class="text-3xl md:text-4xl font-bold text-gray-900">
            Loyihalar
          </h1>
          <p class="mt-3 text-gray-500 max-w-xl mx-auto">
            Mening söngi işlarim. Har bir loyiha puxta öylangan va
            zamonaviy texnologiyalar asosida yaratilgan.
          </p>
        </div>

        <?php if ($projects === []) : ?>
          <p class="text-center text-gray-400">Hozirça loyihalar yöq.</p>
        <?php else : ?>
          <!-- Projects Grid -->
          <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($projects as $p) : ?>
              <?php include __DIR__ . '/components/project-card.php' ?>
            <?php endforeach ?>
          </div>
        <?php endif ?>
      </section>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/components/footer.php' ?>

  </div>
</body>

</html>
