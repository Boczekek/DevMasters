<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=chat', true, 303);
	exit;
}

function conversation($other) {
	global $uid;

	$before = (int) ($_GET['before'] ?? 0);
	$history = rows(
		'SELECT *
			FROM messages
			WHERE ((sender = ? AND recipient = ?) OR (sender = ? AND recipient = ?))
			AND (? = 0 OR id < ?)
			ORDER BY id DESC
			LIMIT 51',
		$uid,
		$other,
		$other,
		$uid,
		$before,
		$before
	);

	if (!$history) {
		echo '<p>Brak wiadomości. Rozpocznij rozmowę.</p>';
	}

	if (count($history) > 50) {
		array_pop($history);
		echo '<a href="?p=chat&id='
			. $other
			. '&before='
			. end($history)['id']
			. '">'
			. icon('up')
			. ' Starsze wiadomości</a>';
	}

	$attachments = fileList($history, true);

	foreach (array_reverse($history) as $m):
		?>
		<div data-mid="<?= $m['id'] ?>" class="bubble <?= $m['sender'] == $uid ? 'own' : '' ?>">
			<?php showContent($m, $attachments[$m['id']] ?? []); ?>
			<small><?= h(substr($m['created'], 0, 16)) ?></small>
		</div>
	<?php
	endforeach;
}

function chat() {
	global $id, $uid, $role;

	$u = person($id);
	?>
	<div class="row">
		<h1>Wiadomości</h1>
		<a class="accent" href="?p=people">Nowa rozmowa</a>
	</div>
	<?php
	if ($u && $id !== $uid):
		$title = scalar(
			'SELECT tytul
				FROM zlecenia
				WHERE id = ? AND user_id = ? AND status = 0 AND ? > 1',
			(int) ($_GET['job'] ?? 0),
			$id,
			$role
		);
		?>
		<section>
			<?= userLink($u) ?>
			<div id="conversation" aria-live="polite">
				<?php conversation($id); ?>
			</div>
			<?php if (isset($_GET['before'])): ?>
				<a class="accent" href="?p=chat&id=<?= $id ?>">Najnowsze wiadomości <?= icon('down') ?></a>
			<?php else: ?>
				<form method="post" enctype="multipart/form-data" id="send">
					<?= token('send', $id) ?>
					<textarea
						name="body"
						rows="2"
						maxlength="2000"
						aria-label="Wiadomość"
						placeholder="Napisz wiadomość…"
					><?= h($_POST['body'] ?? ($title ? 'W sprawie „' . $title . '” — ' : '')) ?></textarea>
					<?php contentFields([], true); ?>
					<button class="primary">Wyślij</button>
				</form>
			<?php endif ?>
		</section>
	<?php
	endif;
	$threads = rows(
		'SELECT u.id, u.login, r.nazwa, t.pending, m.body, m.snippet IS NOT NULL has_code
			FROM (
				SELECT IF(sender = ?, recipient, sender) peer,
					MAX(id) latest,
					SUM(recipient = ? AND seen = 0) pending
				FROM messages
				WHERE sender = ? OR recipient = ?
				GROUP BY peer
			) t
			JOIN messages m ON m.id = t.latest
			JOIN users u ON u.id = t.peer
			JOIN rangi r ON r.id = u.ranga
			ORDER BY t.latest DESC',
		$uid,
		$uid,
		$uid,
		$uid
	);

	if (!$threads && !$id) {
		echo '<section>Wybierz osobę z zakładki „Społeczność” i kliknij „Napisz”.</section>';
	}

	foreach ($threads as $t):

		if ($t['id'] == $id) {
			continue;
		}
		?>
		<a class="preview" href="?p=chat&id=<?= $t['id'] ?>">
			<?= avatar($t) ?>
			<span>
				<?= h($t['login']) ?>
				<small><?= h($t['body'] !== '' ? $t['body'] : ($t['has_code'] ? 'Fragment kodu' : 'Załącznik')) ?></small>
			</span>
			<b><?= $t['pending'] ?: '' ?></b>
		</a>
	<?php
	endforeach;
}

if (isset($_GET['fragment'])) {
	conversation($id);
} else {
	chat();
}
