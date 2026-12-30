<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=mine', true, 303);
	exit;
}

include __DIR__ . '/prosba_edit.php';

function jobs($page) {
	global $me, $uid, $role, $q, $offset, $nav;

	$mine = $page === 'mine';
	$review = $page === 'applications';
	echo '<h1>' . $nav[$page] . '</h1>';

	if ($mine):
		?>
		<section>
			<details <?= ($_POST['op'] ?? '') === 'job' && empty($_POST['id']) ? 'open' : '' ?>>
				<summary>Dodaj prośbę</summary>
				<?php jobForm('job'); ?>
			</details>
			<?php if ($role === 1): ?>
				<?php if ($me['status_zgloszenia'] == 1): ?>
					<p>Twój wniosek o rangę dewelopera czeka na decyzję.</p>
				<?php else: ?>
					<details id="wniosek" <?= isset($_GET['apply']) || ($_POST['op'] ?? '') === 'apply' ? 'open' : '' ?>>
						<summary>Złóż wniosek o rangę dewelopera</summary>
						<?php jobForm('apply'); ?>
					</details>
				<?php endif; ?>
			<?php endif ?>
		</section>
	<?php
	endif;

	if ($review) {
		include __DIR__ . '/aplikacje.php';
	} elseif (!$mine) {
		include __DIR__ . '/zlecenia.php';
	} else {
		$table = 'zlecenia';
		$filter = 'j.user_id=?';
	}

	$list = rows(
		"SELECT j.*, u.login, r.nazwa
			FROM $table j
			JOIN users u ON u.id = j.user_id
			JOIN rangi r ON r.id = u.ranga
			WHERE $filter AND LOCATE(?, CONCAT_WS(' ', j.tytul, j.opis, j.tagi, u.login)) > 0
			ORDER BY j.id DESC
			LIMIT 13 OFFSET $offset",
		$uid,
		$q
	);

	if (!$list) {
		echo '<section>Brak wpisów do wyświetlenia.</section>';
	}

	foreach (array_slice($list, 0, 12) as $j):
		$jid = $j['id'];
		?>
		<article>
			<?php
			if (!$mine) {
				echo userLink(['id' => $j['user_id']] + $j);
			}
			?>
			<h2><?= h($j['tytul']) ?></h2>
			<p class="body"><?= h($j['opis']) ?></p>
			<small><?= h($j['tagi']) ?></small>
			<div class="row">
				<?php if ($review): ?>
					<?= button('approve', $jid, 'Przyznaj rangę', 'primary') ?>
					<?= button('reject', $jid, 'Odrzuć') ?>
				<?php elseif ($mine): ?>
					<small><?= $j['status'] ? 'Zamknięta' : 'Otwarta' ?></small>
					<?= button('close', $jid, $j['status'] ? 'Otwórz ponownie' : 'Zamknij') ?>
					<?= button('deletejob', $jid, 'Usuń', 'danger') ?>
				<?php else: ?>
					<a class="btn primary" href="?p=chat&id=<?= $j['user_id'] ?>&job=<?= $jid ?>">Napisz do autora</a>
				<?php endif ?>
			</div>
			<?php if ($mine): ?>
				<details <?= ($_POST['id'] ?? 0) == $jid ? 'open' : '' ?>>
					<summary>Edytuj prośbę</summary>
					<?php jobForm('job', $j); ?>
				</details>
			<?php endif ?>
		</article>
	<?php
	endforeach;
	pager($list);
}

jobs($page);
