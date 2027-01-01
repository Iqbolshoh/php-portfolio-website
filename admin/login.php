<?php
require __DIR__ . '/../includes/app.php';
require __DIR__ . '/_layout.php';

session_boot();
if (is_admin()) {
    header('Location: index.php');
    exit;
}

$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'cli');
$configured = app_config()['admin_password_hash'] !== '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    if (login_blocked($ip)) {
        http_response_code(429);
        $error = 'Juda köp urinish. 15 daqiqadan keyin qayta urinib köring.';
    } elseif (admin_check(is_string($_POST['username'] ?? null) ? $_POST['username'] : '', is_string($_POST['password'] ?? null) ? $_POST['password'] : '')) {
        login_clear($ip);
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        header('Location: index.php');
        exit;
    } else {
        login_record_failure($ip);
        usleep(300000);
        $error = "Login yoki parol notöğri.";
    }
}

admin_header('Admin kiriş');
?>
<div class="max-w-md mx-auto">
  <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-8">
    <div class="text-center mb-8">
      <div class="w-14 h-14 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20 mb-4">
        <i class="fas fa-lock text-white text-xl"></i>
      </div>
      <h1 class="text-2xl font-bold text-gray-900">Admin panel</h1>
      <p class="text-gray-500 text-sm mt-1">Loyihalarni boşqariş uçun kiring</p>
    </div>

    <?php if (!$configured) : ?>
      <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        Admin parol hali örnatilmagan. Serverda <code class="font-mono">php bin/hash-password.php --write</code> ni işga tuşiring.
      </div>
    <?php endif ?>

    <?php if ($error !== null) : ?>
      <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"><?= e($error) ?></div>
    <?php endif ?>

    <form method="post" class="space-y-5" autocomplete="on">
      <?= csrf_field() ?>
      <div>
        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Login</label>
        <input id="username" name="username" type="text" required autocomplete="username"
          value="<?= e($_POST['username'] ?? '') ?>"
          class="w-full rounded-xl border border-gray-200 px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
      </div>
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Parol</label>
        <input id="password" name="password" type="password" required autocomplete="current-password"
          class="w-full rounded-xl border border-gray-200 px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
      </div>
      <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl shadow-lg shadow-indigo-500/25 transition">
        Kiriş <i class="fas fa-arrow-right ml-2 text-xs"></i>
      </button>
    </form>
  </div>
</div>
<?php admin_footer();
