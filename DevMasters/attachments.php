<?php

if (!defined('DEVMASTERS')) {
	exit;
}

const IMAGES = [
	'jpg' => 'image/jpeg',
	'jpeg' => 'image/jpeg',
	'png' => 'image/png',
	'webp' => 'image/webp',
	'gif' => 'image/gif'
];
const TEXT_FILES = [
	'txt', 'md', 'csv', 'json', 'xml', 'sql',
	'log', 'py', 'java', 'c', 'cpp', 'h',
	'cs', 'php', 'html', 'css', 'js', 'ts',
	'go', 'rs', 'yml', 'yaml'
];
const LANGUAGES = [
	'Tekst', 'PHP', 'SQL', 'JavaScript', 'TypeScript', 'HTML',
	'CSS', 'Python', 'Java', 'C', 'C++', 'C#',
	'Go', 'Rust', 'JSON', 'Bash', 'Inny'
];

function uploadedFiles() {
	$files = $_FILES['files'] ?? null;

	if (!$files) {
		return [];
	}

	check(is_array($files['error']) && count($files['error']) <= 3, 'Wybierz maksymalnie trzy pliki.');
	$result = [];

	foreach ($files['error'] as $i => $error) {
		if ($error === UPLOAD_ERR_NO_FILE) {
			continue;
		}

		check($error === UPLOAD_ERR_OK, 'Nie udało się przesłać pliku. Sprawdź limit 2 MB i wybierz pliki ponownie.');
		$path = $files['tmp_name'][$i];
		check(
			is_uploaded_file($path) && filesize($path) > 0 && filesize($path) <= 2097152,
			'Plik musi mieć od 1 bajtu do 2 MB.'
		);
		$name = basename(str_replace('\\', '/', $files['name'][$i]));
		check(preg_match('/^[^\p{C}]{1,180}$/uD', $name), 'Użyj krótszej nazwy pliku bez znaków sterujących.');
		$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
		$data = file_get_contents($path);
		check($data !== false, 'Nie udało się odczytać pliku.');
		$mime = 'application/octet-stream';

		if (isset(IMAGES[$ext])) {
			$info = @getimagesize($path);
			check(
				$info && $info['mime'] === IMAGES[$ext] && $info[0] * $info[1] <= 25000000,
				'Niepoprawny obraz lub przekroczony limit 25 megapikseli.'
			);
			$mime = $info['mime'];
		} elseif ($ext === 'pdf') {
			check(str_starts_with($data, '%PDF-'), 'Niepoprawny plik PDF.');
		} elseif ($ext === 'zip') {
			check(
				str_starts_with($data, "PK\x03\x04") || str_starts_with($data, "PK\x05\x06"),
				'Niepoprawne archiwum ZIP.'
			);
		} else {
			check(
				in_array($ext, TEXT_FILES, true) && !str_contains($data, "\0") && preg_match('//u', $data),
				'Nieobsługiwany format. Wybierz obraz, PDF, ZIP lub plik tekstowy UTF-8.'
			);
		}

		$result[] = [$name, $mime, $data];
	}

	return $result;
}

function serveFile($id, $uid) {
	$file = one(
		'SELECT a.filename, a.mime, a.content
			FROM attachments a
			LEFT JOIN messages m ON m.id = a.message_id
			WHERE a.id = ? AND (a.post_id IS NOT NULL OR m.sender = ? OR m.recipient = ?)',
		$id,
		$uid,
		$uid
	);

	if (!$file) {
		http_response_code(404);
		exit('Nie znaleziono pliku.');
	}

	session_write_close();
	$inline = in_array($file['mime'], IMAGES, true) && !isset($_GET['download']);
	header("Content-Security-Policy: default-src 'none'; sandbox");
	header('Cache-Control: private, no-store');
	header('Content-Type: ' . ($inline ? $file['mime'] : 'application/octet-stream'));
	header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . "; filename*=UTF-8''" . rawurlencode($file['filename']));
	echo $file['content'];
	exit;
}

function saveContent($op, $id, $uid) {
	global $conn;

	$chat = $op === 'send';
	$body = field('body', $chat ? 2000 : 4000, false);
	$code = $_POST['snippet'] ?? '';
	check(is_string($code) && preg_match('/^.{0,12000}$/usD', $code), 'Kod może zawierać do 12 000 znaków.');
	$code = trim($code) === '' ? null : str_replace(["\r\n", "\r"], "\n", $code);
	$lang = $code === null ? '' : field('language', 24, false);
	check($lang === '' || in_array($lang, LANGUAGES, true), 'Wybierz język z listy.');
	$files = uploadedFiles();
	$conn->begin_transaction();
	$kept = 0;

	if ($op === 'edit') {
		check(one('SELECT id FROM posts WHERE user_id = ? AND id = ? FOR UPDATE', $uid, $id));
		$remove = $_POST['remove_files'] ?? [];
		check(is_array($remove) && count($remove) <= 3);

		foreach ($remove as $fileId) {
			queryDB('DELETE FROM attachments WHERE post_id = ? AND id = ?', $id, (int) $fileId);
		}

		$kept = scalar('SELECT COUNT(*) FROM attachments WHERE post_id = ?', $id);
	}

	check($kept + count($files) <= 3, 'Do posta można dołączyć maksymalnie trzy pliki. Usuń zbędne załączniki.');
	check($body !== '' || $code !== null || $files || $kept, 'Dodaj tekst, kod lub załącznik.');

	if ($chat) {
		check($id !== $uid && one('SELECT id FROM users WHERE id = ?', $id), 'Nie znaleziono odbiorcy.');
		queryDB(
			'INSERT INTO messages (sender, recipient, body, snippet, language)
				VALUES (?, ?, ?, ?, ?)',
			$uid,
			$id,
			$body,
			$code,
			$lang
		);
		$parent = $conn->insert_id;
	} else {
		$tags = field('tags', 120, false);

		if ($op === 'post') {
			queryDB(
				'INSERT INTO posts (user_id, body, tags, snippet, language)
					VALUES (?, ?, ?, ?, ?)',
				$uid,
				$body,
				$tags,
				$code,
				$lang
			);
			$parent = $conn->insert_id;
		} else {
			queryDB(
				'UPDATE posts SET body = ?, tags = ?, snippet = ?, language = ?
					WHERE user_id = ? AND id = ?',
				$body,
				$tags,
				$code,
				$lang,
				$uid,
				$id
			);
			$parent = $id;
		}
	}

	foreach ($files as [$name, $mime, $data]) {
		queryDB('INSERT INTO attachments (post_id, message_id, filename, mime, content)
			VALUES (?, ?, ?, ?, ?)',
			$chat ? null : $parent, $chat ? $parent : null, $name, $mime, $data);
	}

	$conn->commit();
}

// Pobieramy metadane całej strony, bez zawartości binarnej.
function fileList($items, $chat = false) {
	if (!$items) {
		return [];
	}

	$column = $chat ? 'message_id' : 'post_id';
	$ids = implode(',', array_map('intval', array_column($items, 'id')));
	$list = [];

	foreach (rows("SELECT id, $column, filename, mime, OCTET_LENGTH(content) bytes
		FROM attachments
		WHERE $column IN ($ids)
		ORDER BY id") as $file) {
		$list[$file[$column]][] = $file;
	}

	return $list;
}

function contentFields($item = [], $old = false, $files = []) {
	$source = $old ? $_POST : $item;
	$code = $source['snippet'] ?? '';
	$extensions = array_merge(array_keys(IMAGES), ['pdf', 'zip'], TEXT_FILES);
	?>
	<div class="extras">
		<?php foreach ($files as $f): ?>
			<label class="remove-file">
				<input type="checkbox" name="remove_files[]" value="<?= $f['id'] ?>"> Usuń <?= h($f['filename']) ?>
			</label>
		<?php endforeach ?>
		<div class="tools">
			<label class="pick">
				<?= icon('clip') ?>
				<span>Dodaj pliki</span>
				<input type="file" name="files[]" multiple accept=".<?= implode(',.', $extensions) ?>">
			</label>
			<details class="snippet" <?= $code !== '' ? 'open' : '' ?>>
				<summary>
					<?= icon('code') ?>
					<span>Kod</span>
				</summary>
				<div class="editor">
					<label>
						Język
						<select name="language">
							<?php foreach (LANGUAGES as $lang): ?>
								<option <?= ($source['language'] ?? '') === $lang ? 'selected' : '' ?>><?= h($lang) ?></option>
							<?php endforeach ?>
						</select>
					</label>
					<textarea
						name="snippet"
						rows="5"
						spellcheck="false"
						maxlength="12000"
						aria-label="Fragment kodu"
						placeholder="Wklej fragment kodu…"
					><?= h("\n" . $code) ?></textarea>
				</div>
			</details>
		</div>
		<small>Do 3 plików po 2 MB · JPG, PNG, GIF, WebP, PDF, ZIP, tekst i kod</small>
		<div class="selection" aria-live="polite"></div>
	</div>
<?php }

function showContent($item, $files) {
	if ($item['body'] !== '') {
		echo '<div class="body">' . h($item['body']) . '</div>';
	}

	if ($item['snippet'] !== null) {
		echo '<div class="codebox"><div class="row"><small>'
			. h($item['language'] ?: 'Kod')
			. '</small><button type="button" class="copy quiet">Kopiuj</button></div><pre><code>'
			. h($item['snippet'])
			. '</code></pre></div>';
	}

	foreach ($files as $file) {
		$url = '?p=file&amp;id=' . $file['id'];
		$name = h($file['filename']);

		if (in_array($file['mime'], IMAGES, true)) {
			echo '<a class="photo" href="'
				. $url
				. '" target="_blank" rel="noopener"><img loading="lazy" src="'
				. $url
				. '" alt="'
				. $name
				. '"></a>';
		}

		echo '<a class="download" href="'
			. $url
			. '&amp;download=1" download>'
			. icon('clip')
			. '<span>'
			. $name
			. '</span><small>'
			. ceil($file['bytes'] / 1024)
			. ' KB</small></a>';
	}
}
