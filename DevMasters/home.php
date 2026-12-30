<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=feed', true, 303);
	exit;
}

function composer($post = null, $files = []) {
	global $me;

	$editing = $post !== null;
	$old = ($_POST['op'] ?? '') === ($editing ? 'edit' : 'post') && ($_POST['id'] ?? 0) == ($post['id'] ?? 0);
	?>
	<form method="post" enctype="multipart/form-data" class="composer">
		<?= token($editing ? 'edit' : 'post', $post['id'] ?? 0) ?>
		<div class="compose">
			<?= avatar($me) ?>
			<textarea
				name="body"
				aria-label="Treść posta"
				placeholder="Nad czym dziś pracujesz?"
				maxlength="4000"
			><?= h($old ? ($_POST['body'] ?? '') : ($post['body'] ?? '')) ?></textarea>
		</div>
		<?php contentFields($post ?? [], $old, $files); ?>
		<div class="row">
			<input
				aria-label="Tagi"
				name="tags"
				maxlength="120"
				placeholder="# Dodaj tagi, np. PHP, SQL"
				value="<?= h($old ? ($_POST['tags'] ?? '') : ($post['tags'] ?? '')) ?>"
			>
			<button class="primary"><?= $editing ? 'Zapisz' : 'Opublikuj' ?></button>
		</div>
	</form>
<?php }

function feed($author = 0) {
	global $uid, $role, $page, $q, $offset;

	$following = $page === 'following';
	echo '<h1>' . ($author ? 'Posty użytkownika' : ($following ? 'Obserwowani' : 'Tablica')) . '</h1>';

	if ($q !== '') {
		echo '<p>Wyniki dla „'
			. h($q)
			. '” · <a class="accent" href="?p=people&q='
			. rawurlencode($q)
			. '">Szukaj wśród osób</a></p>';
	}

	if ($uid && !$author && !$following && $q === '') {
		echo '<section>';
		composer();
		echo '</section>';
	}

	$where = $following ? ' AND EXISTS(SELECT 1
		FROM follows f
		WHERE f.follower = ? AND f.followed = p.user_id)' : '';
	$args = [$uid, $author, $author, ltrim($q, '#')];

	if ($following) {
		$args[] = $uid;
	}

	$list = rows(
		"SELECT p.*, u.login, r.nazwa,
			(SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS total,
			EXISTS(SELECT 1 FROM likes WHERE post_id = p.id AND user_id = ?) AS liked
			FROM posts p
			JOIN users u ON u.id = p.user_id
			JOIN rangi r ON r.id = u.ranga
			WHERE (? = 0 OR p.user_id = ?) AND LOCATE(?, CONCAT_WS(' ', p.body, p.tags, p.snippet, u.login)) > 0 $where
			ORDER BY p.id DESC
			LIMIT 13 OFFSET $offset",
		...$args
	);

	if (!$list) {
		if ($q !== '') {
			$hint = 'Spróbuj innego hasła.';
		} elseif ($following) {
			$hint = 'Obserwuj osoby, aby czytać ich posty w tym miejscu.';
		} elseif ($author) {
			$hint = 'Ten profil nie zawiera jeszcze postów.';
		} else {
			$hint = 'Zacznij od pytania o kod lub pokaż swój projekt.';
		}

		echo '<section class="empty">'
			. icon('chat')
			. '<h2>Brak postów</h2><p>'
			. $hint
			. '</p><a class="accent" href="'
			. ($q !== '' ? 'index.php' : '?p=people')
			. '">'
			. ($q !== '' ? 'Wyczyść wyszukiwanie' : 'Poznaj społeczność')
			. ' '
			. icon('next')
			. '</a></section>';
	}

	$attachments = fileList(array_slice($list, 0, 12));

	foreach (array_slice($list, 0, 12) as $p):
		$pid = $p['id'];
		$comments = rows(
			'SELECT c.*, u.login, r.nazwa
				FROM comments c
				JOIN users u ON c.user_id = u.id
				JOIN rangi r ON u.ranga = r.id
				WHERE post_id = ?
				ORDER BY c.id',
			$pid
		);
		?>
		<article id="post<?= $pid ?>">
			<div class="row">
				<?= userLink(['id' => $p['user_id']] + $p) ?>
				<small><?= h(substr($p['created'], 0, 16)) ?></small>
			</div>
			<?php showContent($p, $attachments[$pid] ?? []); ?>
			<?php tags($p['tags']); ?>
			<div class="actions">
				<?php
				if ($uid) {
					echo button(
						$p['liked'] ? 'unlike' : 'like',
						$pid,
						icon('following') . ($p['liked'] ? ' Lubisz' : ' Lubię') . ' (' . $p['total'] . ')',
						$p['liked'] ? 'liked' : 'quiet'
					);
				} else {
					echo '<a class="btn quiet" aria-label="Zaloguj się, by polubić" href="?p=login">'
						. icon('following')
						. ' '
						. $p['total']
						. '</a>';
				}
				?>
				<a class="btn quiet" href="#thread<?= $pid ?>">
					<?= icon('chat') ?> Komentarze (<?= count($comments) ?>)
				</a>
				<?php
				if ($uid == $p['user_id'] || $role >= 3) {
					echo button('remove', $pid, 'Usuń', 'danger');
				}
				?>
			</div>
			<?php if ($uid == $p['user_id']): ?>
				<details <?= ($_POST['op'] ?? '') === 'edit' && ($_POST['id'] ?? 0) == $pid ? 'open' : '' ?>>
					<summary>Edytuj post</summary>
					<?php composer($p, $attachments[$pid] ?? []); ?>
				</details>
			<?php endif ?>
			<details id="thread<?= $pid ?>" class="thread">
				<summary>Dyskusja</summary>
				<?php foreach ($comments as $c): ?>
					<div class="reply">
						<div class="row">
							<?= userLink(['id' => $c['user_id']] + $c) ?>
							<?php
							if ($uid == $c['user_id'] || $role >= 3) {
								echo button('uncomment', $c['id'], 'Usuń', 'danger');
							}
							?>
						</div>
						<div class="body">
							<?= h($c['body']) ?>
						</div>
					</div>
				<?php
				endforeach;

				if ($uid):
					?>
					<form class="row" method="post">
						<?= token('comment', $pid) ?>
						<input name="body" required maxlength="1000" placeholder="Napisz komentarz…" aria-label="Komentarz">
						<button>Dodaj</button>
					</form>
				<?php else: ?>
					<a href="?p=login">Zaloguj się, by komentować</a>
				<?php endif ?>
			</details>
		</article>
	<?php
	endforeach;
	pager($list);
}

feed($author ?? 0);
