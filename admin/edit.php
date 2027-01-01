<?php
require __DIR__ . '/../includes/app.php';
require __DIR__ . '/_layout.php';

require_admin();

$id = (int) filter_var($_GET['id'] ?? $_POST['id'] ?? 0, FILTER_VALIDATE_INT);
$existing = $id > 0 ? project_find($id) : null;
if ($id > 0 && $existing === null) {
    http_response_code(404);
    exit('Loyiha topilmadi.');
}

$errors = [];
$values = $existing ?? ['year' => (int) date('Y'), 'icon' => 'fas fa-code', 'gradient' => 'from-indigo-400 to-purple-500', 'tags' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    [$clean, $errors] = project_validate($_POST);
    $values = $clean;

    if ($errors === []) {
        $projects = projects_load();
        if ($existing !== null) {
            foreach ($projects as &$p) {
                if ((int) $p['id'] === $id) {
                    $p = ['id' => $id] + $clean;
                }
            }
            unset($p);
            flash('Saqlandi.');
        } else {
            $nextId = array_reduce($projects, fn ($max, $p) => max($max, (int) ($p['id'] ?? 0)), 0) + 1;
            $projects[] = ['id' => $nextId] + $clean;
            flash('Yangi loyiha qöşildi.');
        }
        projects_save($projects);
        header('Location: index.php');
        exit;
    }
}

$field = function (string $name, string $label, string $type = 'text', string $hint = '') use ($values, $errors): void {
    $value = $values[$name] ?? '';
    if (is_array($value)) {
        $value = implode(', ', $value);
    }
    $error = $errors[$name] ?? null;
    $border = $error ? 'border-red-300' : 'border-gray-200';
    echo '<div>';
    echo '<label for="' . e($name) . '" class="block text-sm font-medium text-gray-700 mb-1">' . e($label) . '</label>';
    if ($type === 'textarea') {
        echo '<textarea id="' . e($name) . '" name="' . e($name) . '" rows="' . ($name === 'details' ? 7 : 3) . '" class="w-full rounded-xl border ' . $border . ' px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">' . e($value) . '</textarea>';
    } else {
        echo '<input id="' . e($name) . '" name="' . e($name) . '" type="' . e($type) . '" value="' . e($value) . '" class="w-full rounded-xl border ' . $border . ' px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">';
    }
    if ($error) {
        echo '<p class="mt-1 text-xs text-red-600">' . e($error) . '</p>';
    } elseif ($hint !== '') {
        echo '<p class="mt-1 text-xs text-gray-400">' . e($hint) . '</p>';
    }
    echo '</div>';
};

admin_header($existing ? 'Admin · Tahrirlaş' : 'Admin · Yangi loyiha');
?>
<a href="index.php" class="text-sm text-gray-500 hover:text-indigo-600"><i class="fas fa-arrow-left mr-1 text-xs"></i> Loyihalar</a>
<h1 class="text-3xl font-bold text-gray-900 mt-3 mb-8"><?= $existing ? 'Tahrirlaş: ' . e($existing['title']) : 'Yangi loyiha' ?></h1>

<?php if ($errors !== []) : ?>
  <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
    Formada <?= count($errors) ?> ta xato bor.
  </div>
<?php endif ?>

<form method="post" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 grid gap-6 md:grid-cols-2" novalidate>
  <?= csrf_field() ?>
  <?php if ($existing) : ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif ?>
  <div class="md:col-span-2"><?php $field('title', 'Nomi') ?></div>
  <div class="md:col-span-2"><?php $field('description', 'Qisqa tavsif (kartoçkada)', 'textarea') ?></div>
  <div class="md:col-span-2"><?php $field('details', 'Batafsil matn (loyiha sahifasida, ixtiyoriy)', 'textarea', 'Böş qator = yangi xatboşi.') ?></div>
  <?php $field('link', 'Sayt havolasi', 'url', 'https://...') ?>
  <?php $field('image', 'Rasm havolasi', 'url', 'Böş bölsa, ikonka va gradient körinadi.') ?>
  <?php $field('tags', 'Teglar', 'text', 'Vergul bilan: React, Tailwind') ?>
  <?php $field('year', 'Yil', 'number') ?>
  <?php $field('icon', 'Ikonka (Font Awesome)', 'text', 'fas fa-code') ?>
  <?php $field('gradient', 'Gradient (Tailwind)', 'text', 'from-indigo-400 to-purple-500') ?>
  <div class="md:col-span-2 flex flex-wrap gap-3 pt-2">
    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-xl shadow-lg shadow-indigo-500/25 transition">
      <i class="fas fa-save mr-2 text-sm"></i> Saqlaş
    </button>
    <a href="index.php" class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-800 rounded-xl font-medium hover:bg-gray-100 transition">Bekor qiliş</a>
  </div>
</form>
<?php admin_footer();
