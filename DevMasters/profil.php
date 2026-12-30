<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=profile', true, 303);
	exit;
}

function profile() {
	global $id, $uid;

	$u = person($id);

	if (!$u) {
		echo '<p>Nie znaleziono osoby.</p>';
		return;
	}

	?>
	<section class="profile">
		<?= userLink($u) ?>
		<p class="body"><?= h($u['bio']) ?></p>
		<p>
			<?= scalar('SELECT COUNT(*) FROM follows WHERE followed = ?', $id) ?> obserwujących ·
			<?= scalar('SELECT COUNT(*) FROM posts WHERE user_id = ?', $id) ?> postów
		</p>
		<?php if ($uid === $id): ?>
			<details>
				<summary>Edytuj profil</summary>
				<form method="post">
					<?= token('profile') ?>
					<label>
						O mnie
						<textarea name="bio" maxlength="240"><?= h($u['bio']) ?></textarea>
					</label>
					<button>Zapisz</button>
				</form>
			</details>
			<details>
				<summary>Zmień hasło</summary>
				<form method="post">
					<?= token('password') ?>
					<label>
						Obecne hasło
						<input type="password" name="current" required autocomplete="current-password">
					</label>
					<label>
						Nowe hasło
						<input type="password" name="password" minlength="8" required autocomplete="new-password">
					</label>
					<button>Zmień hasło</button>
				</form>
			</details>
		<?php
		elseif ($uid):
			$active = scalar('SELECT COUNT(*) FROM follows WHERE follower = ? AND followed = ?', $uid, $id);
			?>
			<div class="row">
				<?= button($active ? 'unfollow' : 'follow', $id, $active ? 'Przestań obserwować' : 'Obserwuj', 'primary') ?>
				<a class="btn" href="?p=chat&id=<?= $id ?>">Napisz wiadomość</a>
			</div>
		<?php endif ?>
	</section>
	<?php
	$author = $id;
	include __DIR__ . '/home.php';
}

profile();
