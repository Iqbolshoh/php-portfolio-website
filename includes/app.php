<?php

declare(strict_types=1);

/*
 * Shared bootstrap: configuration, escaping, JSON project storage,
 * session, CSRF protection and admin authentication.
 */

const APP_ROOT = __DIR__ . '/..';
const PROJECTS_FILE = APP_ROOT . '/data/projects.json';
const THROTTLE_FILE = APP_ROOT . '/data/login-throttle.json';
const LOGIN_MAX_FAILURES = 5;
const LOGIN_WINDOW_SECONDS = 900;

// Never print PHP errors to visitors unless PORTFOLIO_DEBUG=1.
ini_set('display_errors', getenv('PORTFOLIO_DEBUG') === '1' ? '1' : '0');

/** Public contact details shown in the header and footer. */
const CONTACTS = [
    'email'    => ['link' => 'mailto:iilhomjonov777@gmail.com', 'label' => 'iilhomjonov777@gmail.com'],
    'phone'    => ['link' => 'tel:+998997799333', 'label' => '+998 99 779 93 33'],
    'telegram' => ['link' => 'https://t.me/+998997799333', 'label' => 'Telegram'],
    'github'   => ['link' => 'https://github.com/iqbolshoh', 'label' => 'GitHub'],
    'linkedin' => ['link' => 'https://linkedin.com/in/iqbolshoh', 'label' => 'LinkedIn'],
    'youtube'  => ['link' => 'https://www.youtube.com/@iqbolshoh_dev', 'label' => 'YouTube'],
];

/** Escape a value for HTML text or a quoted attribute. */
function e(mixed $value): string
{
    if (!is_scalar($value) && $value !== null) {
        return '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Accept only absolute http(s) URLs (blocks javascript:, data: and friends). */
function is_safe_url(string $url): bool
{
    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true);
}

/** Return the URL if it is safe, otherwise an inert placeholder. */
function safe_url(?string $url): string
{
    return ($url !== null && is_safe_url($url)) ? $url : '#';
}

/**
 * Admin settings: environment variables win over config.php.
 *
 * @return array{admin_user: string, admin_password_hash: string}
 */
function app_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }
    $file = [];
    if (is_file(APP_ROOT . '/config.php')) {
        $loaded = require APP_ROOT . '/config.php';
        $file = is_array($loaded) ? $loaded : [];
    }
    $config = [
        'admin_user' => (string) (getenv('PORTFOLIO_ADMIN_USER') ?: ($file['admin_user'] ?? 'admin')),
        'admin_password_hash' => (string) (getenv('PORTFOLIO_ADMIN_PASSWORD_HASH') ?: ($file['admin_password_hash'] ?? '')),
    ];
    return $config;
}

/* ---------------------------------------------------------------------
 * Project storage (data/projects.json)
 * ------------------------------------------------------------------- */

/** @return list<array<string, mixed>> */
function projects_load(): array
{
    if (!is_file(PROJECTS_FILE)) {
        return [];
    }
    $handle = fopen(PROJECTS_FILE, 'rb');
    if ($handle === false) {
        return [];
    }
    flock($handle, LOCK_SH);
    $json = stream_get_contents($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    $data = json_decode((string) $json, true);
    if (!is_array($data)) {
        return [];
    }
    return array_values(array_filter($data, 'is_array'));
}

/** Write atomically: temp file in the same directory, then rename. */
function projects_save(array $projects): void
{
    $json = json_encode(array_values($projects), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('Could not encode projects.');
    }
    $tmp = PROJECTS_FILE . '.' . bin2hex(random_bytes(6)) . '.tmp';
    if (file_put_contents($tmp, $json . "\n", LOCK_EX) === false || !rename($tmp, PROJECTS_FILE)) {
        @unlink($tmp);
        throw new RuntimeException('Could not write data/projects.json (check permissions).');
    }
}

/** @return array<string, mixed>|null */
function project_find(int $id): ?array
{
    foreach (projects_load() as $project) {
        if ((int) ($project['id'] ?? 0) === $id) {
            return $project;
        }
    }
    return null;
}

/** Newest first, then by id. */
function projects_sorted(): array
{
    $projects = projects_load();
    usort($projects, fn ($a, $b) => [(int) ($b['year'] ?? 0), (int) ($b['id'] ?? 0)] <=> [(int) ($a['year'] ?? 0), (int) ($a['id'] ?? 0)]);
    return $projects;
}

/**
 * Validate admin form input.
 *
 * @return array{0: array<string, mixed>, 1: array<string, string>} [clean project, errors]
 */
function project_validate(array $input): array
{
    $errors = [];
    $str = fn (string $key): string => is_string($input[$key] ?? null) ? trim($input[$key]) : '';

    $project = [
        'title'       => $str('title'),
        'description' => $str('description'),
        'details'     => str_replace("\r\n", "\n", $str('details')),
        'icon'        => $str('icon') !== '' ? $str('icon') : 'fas fa-code',
        'gradient'    => $str('gradient') !== '' ? $str('gradient') : 'from-indigo-400 to-purple-500',
        'image'       => $str('image'),
        'tags'        => [],
        'year'        => (int) $str('year'),
        'link'        => $str('link'),
    ];

    if ($project['title'] === '' || mb_strlen($project['title']) > 120) {
        $errors['title'] = 'Nomi 1–120 belgi bölishi kerak.';
    }
    if ($project['description'] === '' || mb_strlen($project['description']) > 300) {
        $errors['description'] = 'Qisqa tavsif 1–300 belgi bölishi kerak.';
    }
    if (mb_strlen($project['details']) > 5000) {
        $errors['details'] = 'Batafsil matn 5000 belgidan oşmasin.';
    }
    if (!preg_match('/^fa[srb]? fa-[a-z0-9-]+$/', $project['icon'])) {
        $errors['icon'] = 'Masalan: fas fa-code';
    }
    if (!preg_match('/^from-[a-z]+-[1-9]00 to-[a-z]+-[1-9]00$/', $project['gradient'])) {
        $errors['gradient'] = 'Masalan: from-indigo-400 to-purple-500';
    }
    if ($project['image'] !== '' && !is_safe_url($project['image'])) {
        $errors['image'] = 'Faqat http(s) havola.';
    }
    if ($project['link'] !== '' && !is_safe_url($project['link'])) {
        $errors['link'] = 'Faqat http(s) havola.';
    }
    $year = (int) date('Y');
    if ($project['year'] < 2000 || $project['year'] > $year + 1) {
        $errors['year'] = "Yil 2000–" . ($year + 1) . " oraliğida bölsin.";
    }

    $tags = array_filter(array_map('trim', explode(',', $str('tags'))), fn ($t) => $t !== '');
    $tags = array_values(array_unique($tags));
    if (count($tags) > 10 || array_filter($tags, fn ($t) => mb_strlen($t) > 30)) {
        $errors['tags'] = 'Köpi bilan 10 ta teg, har biri 30 belgigaça.';
    }
    $project['tags'] = $tags;

    return [$project, $errors];
}

/* ---------------------------------------------------------------------
 * Session, CSRF, authentication
 * ------------------------------------------------------------------- */

function session_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('portfolio_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

function csrf_token(): string
{
    session_boot();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/** Stop the request unless it is a POST with a valid CSRF token. */
function csrf_require(): void
{
    session_boot();
    $sent = is_string($_POST['_token'] ?? null) ? $_POST['_token'] : '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(419);
        exit('Sessiya eskirgan. Sahifani yangilab, qayta urinib köring.');
    }
}

function is_admin(): bool
{
    session_boot();
    return !empty($_SESSION['admin']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function flash(?string $message = null): ?string
{
    session_boot();
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $stored = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $stored;
}

/* Login throttling: at most LOGIN_MAX_FAILURES failures per IP per window. */

function throttle_read(): array
{
    $data = is_file(THROTTLE_FILE) ? json_decode((string) file_get_contents(THROTTLE_FILE), true) : [];
    $now = time();
    return array_filter(is_array($data) ? $data : [], fn ($row) => is_array($row) && ($row['until'] ?? 0) > $now);
}

function login_blocked(string $ip): bool
{
    $row = throttle_read()[hash('sha256', $ip)] ?? null;
    return $row !== null && $row['count'] >= LOGIN_MAX_FAILURES;
}

function login_record_failure(string $ip): void
{
    $data = throttle_read();
    $key = hash('sha256', $ip);
    $row = $data[$key] ?? ['count' => 0, 'until' => time() + LOGIN_WINDOW_SECONDS];
    $row['count']++;
    $data[$key] = $row;
    @file_put_contents(THROTTLE_FILE, json_encode($data), LOCK_EX);
}

function login_clear(string $ip): void
{
    $data = throttle_read();
    unset($data[hash('sha256', $ip)]);
    @file_put_contents(THROTTLE_FILE, json_encode($data), LOCK_EX);
}

/** Check credentials in constant-ish time; false if no hash is configured. */
function admin_check(string $user, string $password): bool
{
    $config = app_config();
    if ($config['admin_password_hash'] === '') {
        return false;
    }
    $userOk = hash_equals($config['admin_user'], $user);
    $passOk = password_verify($password, $config['admin_password_hash']);
    return $userOk && $passOk;
}
