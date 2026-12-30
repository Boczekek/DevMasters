<?php
ob_start();
define('DEVMASTERS', true);
ini_set('display_errors', '0');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');

session_name('devmasters');
session_start([
	'cookie_httponly' => true,
	'cookie_samesite' => 'Lax',
	'use_strict_mode' => true,
	'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));

set_exception_handler(function (Throwable $e) {
	ob_clean();
	error_log('DevMasters: ' . get_class($e) . ' ' . $e->getCode() . ' ' . $e->getFile() . ':' . $e->getLine());
	http_response_code(500);
	exit('Nie udało się wyświetlić strony. Sprawdź połączenie z MariaDB i import DevM.sql.');
});

require __DIR__ . '/dbconfig.php';
require __DIR__ . '/actions.php';
require __DIR__ . '/views.php';
require __DIR__ . '/attachments.php';

$me = person((int) ($_SESSION['uid'] ?? 0));

if (isset($_SESSION['uid']) && (!$me || $me['blocked'] || (int) $me['session_version'] !== ($_SESSION['version'] ?? -1))) {
	session_regenerate_id(true);
	$_SESSION = ['token' => bin2hex(random_bytes(32))];
	$me = null;

	if (($_GET['p'] ?? '') !== 'file') {
		redirectTo('index.php?p=login', 'Sesja wygasła. Zaloguj się ponownie.');
	}
}

$uid = (int) ($me['id'] ?? 0);
$role = (int) ($me['ranga'] ?? 0);
$page = (string) ($_GET['p'] ?? 'feed');
$id = (int) ($_GET['id'] ?? 0);
$q = trim((string) ($_GET['q'] ?? ''));
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	try {
		check($_POST || $_FILES, 'Przekroczono limit rozmiaru żądania. Wybierz mniejsze pliki.');
		action();
	} catch (InputError | mysqli_sql_exception $e) {
		$conn->rollback();
		$error = $e instanceof InputError
			? $e->getMessage()
			: ($e->getCode() === 1062 ? 'Taki wpis już istnieje.' : 'Nie udało się zapisać danych.');
		http_response_code(422);
	}
}

if ($page === 'file') {
	serveFile($id, $uid);
}

$access = [
	'feed' => 0,
	'login' => 0,
	'register' => 0,
	'profile' => 0,
	'people' => 0,
	'following' => 1,
	'chat' => 1,
	'mine' => 1,
	'jobs' => 2,
	'applications' => 3,
	'users' => 3
];

if (!isset($access[$page]) || $role < $access[$page]) {
	if (!$uid) {
		redirectTo('index.php?p=login');
	}

	http_response_code(403);
	exit('Brak dostępu. <a href="index.php">Wróć na tablicę</a>');
}

if ($uid && in_array($page, ['login', 'register'])) {
	redirectTo('index.php');
}

$unread = $uid ? scalar('SELECT COUNT(*) FROM messages WHERE recipient = ? AND seen = 0', $uid) : 0;

if ($page === 'chat' && isset($_GET['fragment'])) {
	header("X-Unread: " . $unread);
	include __DIR__ . '/chat.php';
	exit;
}

$nav = [
	'feed' => 'Tablica',
	'following' => 'Obserwowani',
	'people' => 'Społeczność',
	'chat' => 'Wiadomości',
	'mine' => 'Moje prośby',
	'jobs' => 'Zlecenia',
	'applications' => 'Zgłoszenia',
	'users' => 'Użytkownicy'
];
?>
<!doctype html>
<html lang="pl">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?= h($nav[$page] ?? 'Portal programistów') ?> · DevMasters</title>
		<?php if (is_file(__DIR__ . '/images/icon.png')): ?>
			<link rel="icon" href="images/icon.png">
		<?php endif ?>
		<link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
		<?php if (in_array($page, ['login', 'register'], true)): ?>
			<link rel="stylesheet" href="css/login.css?v=<?= filemtime(__DIR__ . '/css/login.css') ?>">
		<?php endif ?>
		<script defer src="js/jquery.min.js"></script>
		<script defer src="js/app.js?v=<?= filemtime(__DIR__ . '/js/app.js') ?>"></script>
	</head>
	<?php $auth = in_array($page, ['login', 'register'], true); ?>
	<body<?= $auth ? ' class="auth"' : '' ?>>
		<svg class="palette" aria-hidden="true" width="0" height="0">
			<defs>
				<linearGradient id="tint" x2="100%" y2="45%">
					<stop stop-color="#e6afe1"/>
					<stop offset="52%" stop-color="#b6bcf7"/>
					<stop offset="100%" stop-color="#97dfbe"/>
				</linearGradient>
			</defs>
		</svg>
		<header id="header">
			<div class="top">
				<a class="brand" href="index.php">&lt;/Dev<b>Masters</b>&gt;</a>
				<?php if ($auth): ?>
					<a class="return" href="index.php"><?= icon('back') ?> Wróć na tablicę</a>
				<?php else: ?>
					<form class="search" method="get">
						<input
							type="hidden"
							name="p"
							value="<?= in_array($page, ['people', 'users', 'jobs', 'mine', 'following']) ? $page : 'feed' ?>"
						>
						<input
							type="search"
							name="q"
							value="<?= h($q) ?>"
							placeholder="<?= match ($page) {
								'people', 'users' => 'Szukaj osób',
								'mine', 'jobs' => 'Szukaj ogłoszeń',
								default => 'Szukaj postów, osób lub tagów'
							} ?>"
							aria-label="Szukaj"
						>
						<button aria-label="Szukaj"><?= icon('search') ?></button>
					</form>
					<?php if ($uid): ?>
						<a class="account" href="?p=profile&id=<?= $uid ?>">
							<?= avatar($me) ?> <b><?= h($me['login']) ?></b>
						</a>
						<?= button('logout', 0, 'Wyloguj', 'quiet') ?>
					<?php else: ?>
						<a href="?p=login">Zaloguj się</a>
						<a class="btn primary" href="?p=register">Załóż konto</a>
					<?php endif ?>
				<?php endif ?>
			</div>
		</header>

		<?php if ($auth): ?>
			<main id="main">
				<?php include __DIR__ . '/formularz.php'; ?>
			</main>
		<?php else: ?>
			<div class="layout">
				<nav id="nav" aria-label="Główne">
					<?php
					foreach ($nav as $key => $name):

						if ($role < $access[$key]) {
							continue;
						}
						?>
						<a class="link" href="?p=<?= $key ?>" <?= $key === $page ? 'aria-current="page"' : '' ?>>
							<?= icon($key) ?>
							<?= $name ?>
							<?php if ($key === 'chat'): ?>
								<span id="badge"><?= $unread ?: '' ?></span>
							<?php endif ?>
						</a>
					<?php endforeach ?>
				</nav>
				<main id="main">
					<?php if ($notice): ?>
						<p role="status"><?= h($notice) ?></p>
					<?php endif ?>
					<?php if ($error): ?>
						<p role="alert"><?= h($error) ?></p>
					<?php endif ?>
					<?php
					// Tylko nazwy plików z tej listy mogą zostać wczytane.
					$widoki = [
						'feed' => 'home',
						'following' => 'home',
						'login' => 'formularz',
						'register' => 'formularz',
						'people' => 'users',
						'users' => 'users',
						'chat' => 'chat',
						'profile' => 'profil',
						'mine' => 'prosby',
						'jobs' => 'prosby',
						'applications' => 'prosby'
					];
					include __DIR__ . '/' . $widoki[$page] . '.php';
					?>
				</main>
				<aside>
					<?php if (!$uid && !in_array($page, ['login', 'register'])): ?>
						<section class="welcome">
							<h2>Dołącz do DevMasters</h2>
							<p>Pokaż, nad czym pracujesz, zapytaj o kod lub znajdź kogoś do współpracy.</p>
							<a class="btn primary" href="?p=register">Utwórz profil</a>
						</section>
					<?php endif ?>
					<?php if ($page === 'feed' && $role === 1 && !$me['status_zgloszenia']): ?>
						<section class="welcome">
							<h2>Zostań developerem</h2>
							<p>Pomagaj innym w pisaniu kodu. Zyskaj dostęp do zleceń i rozmawiaj z autorami projektów.</p>
							<a class="btn primary" href="?p=mine&amp;apply=1#wniosek">Złóż wniosek</a>
						</section>
					<?php endif ?>
					<?php
					$members = rows(
						'SELECT u.id, u.login, r.nazwa FROM users u
							JOIN rangi r ON r.id = u.ranga
							WHERE u.id <> ?
							AND NOT EXISTS(SELECT 1 FROM follows
							WHERE follower = ? AND followed = u.id)
							ORDER BY u.id DESC
							LIMIT 5',
						$uid,
						$uid
					);

					if ($members):
						?>
						<section>
							<h2>Nowe osoby</h2>
							<?php
							foreach ($members as $m) {
								echo userLink($m);
							}
							?>
							<a class="accent" href="?p=people">Cała społeczność <?= icon('next') ?></a>
						</section>
					<?php endif ?>
					<section>
						<h2>Na portalu</h2>
						<?php foreach ([
							'users' => 'Osoby',
							'posts' => 'Posty',
							'comments' => 'Komentarze',
							'zlecenia WHERE status=0' => 'Otwarte prośby'
						] as $table => $label): ?>
							<div class="stat">
								<?= $label ?>
								<strong><?= scalar("SELECT COUNT(*) FROM $table") ?></strong>
							</div>
						<?php endforeach ?>
					</section>
					<footer id="footer">© DevMasters</footer>
				</aside>
			</div>
		<?php endif ?>
	</body>
</html>
