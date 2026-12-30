<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=mine', true, 303);
	exit;
}

function jobForm($op, $job = []) {
	$id = $job['id'] ?? 0;
	$old = ($_POST['op'] ?? '') === $op && ($_POST['id'] ?? 0) == $id;
	?>
	<form method="post">
		<?= token($op, $id) ?>
		<label>
			Tytuł
			<input
				name="title"
				required
				maxlength="50"
				pattern=".*\S.*"
				value="<?= h($old ? $_POST['title'] : ($job['tytul'] ?? '')) ?>"
			>
		</label>
		<label>
			<?= $op === 'apply' ? 'Doświadczenie i przykłady projektów' : 'Opis zadania' ?>
			<textarea
				name="body"
				required
				maxlength="4000"
			><?= h($old ? $_POST['body'] : ($job['opis'] ?? '')) ?></textarea>
		</label>
		<label>
			Technologie
			<input name="tags" maxlength="120" value="<?= h($old ? $_POST['tags'] : ($job['tagi'] ?? '')) ?>">
		</label>
		<button class="primary"><?= $op === 'apply' ? 'Wyślij zgłoszenie' : ($id ? 'Zapisz zmiany' : 'Dodaj prośbę') ?></button>
	</form>
<?php }
