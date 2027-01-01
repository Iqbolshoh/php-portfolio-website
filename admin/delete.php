<?php
require __DIR__ . '/../includes/app.php';

require_admin();
csrf_require();

$id = (int) filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
$projects = projects_load();
$kept = array_values(array_filter($projects, fn ($p) => (int) ($p['id'] ?? 0) !== $id));

if (count($kept) !== count($projects)) {
    projects_save($kept);
    flash("Loyiha öçirildi.");
}
header('Location: index.php');
exit;
