<?php
// Admin page shell. Call admin_header($title) and admin_footer().

function admin_header(string $title): void
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store');
    $pageTitle = $title;
    $assetBase = '..';
    $notice = flash();
    ?>
<!doctype html>
<html lang="uz">

<head>
  <?php include __DIR__ . '/../components/head.php' ?>
  <meta name="robots" content="noindex, nofollow" />
</head>

<body class="antialiased text-gray-800">
  <div class="min-h-screen flex flex-col">
    <header class="relative bg-white/90 backdrop-blur-xl sticky top-0 z-40 border-b border-gray-100 shadow-sm">
      <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16 gap-3">
        <a href="index.php" class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
            <i class="fas fa-code text-white text-lg"></i>
          </div>
          <span class="text-xl font-bold text-gray-900">Iqbolshoh<span class="text-indigo-600">Dev</span>
            <span class="ml-1 text-xs font-semibold uppercase tracking-wide text-gray-400">admin</span></span>
        </a>
        <div class="flex items-center gap-2">
          <a href="../project.php" target="_blank" rel="noopener" class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-lg">
            <i class="fas fa-external-link-alt mr-2 text-xs"></i> Saytni köriş
          </a>
          <?php if (is_admin()) : ?>
            <form method="post" action="logout.php">
              <?= csrf_field() ?>
              <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg">
                <i class="fas fa-sign-out-alt mr-2 text-xs"></i> Çiqiş
              </button>
            </form>
          <?php endif ?>
        </div>
      </div>
    </header>

    <main class="flex-grow py-10">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if ($notice !== null) : ?>
          <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
            <i class="fas fa-check-circle mr-2"></i><?= e($notice) ?>
          </div>
        <?php endif ?>
    <?php
}

function admin_footer(): void
{
    ?>
      </div>
    </main>
  </div>
</body>

</html>
    <?php
}
