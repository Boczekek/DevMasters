<?php
function h($value): string {
	return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Lokalne ikony Lucide. Nazwy widoków pozostają takie jak w nawigacji.
function icon($name): string {
	$icons = [
		'clip' => 'paperclip',
		'code' => 'code-xml',
		'feed' => 'house',
		'search' => 'search',
		'chat' => 'messages-square',
		'people' => 'users-round',
		'following' => 'heart',
		'mine' => 'clipboard-list',
		'jobs' => 'briefcase-business',
		'applications' => 'clipboard-check',
		'users' => 'shield-check',
		'back' => 'arrow-left',
		'next' => 'arrow-right',
		'user' => 'user-round',
		'lock' => 'lock-keyhole',
		'email' => 'mail',
		'show' => 'eye',
		'hide' => 'eye-off',
		'up' => 'arrow-up',
		'down' => 'arrow-down'
	];

	if (!isset($icons[$name])) {
		return '';
	}

	return '<svg aria-hidden="true" viewBox="0 0 24 24"><use href="images/lucide/icons.svg#'
		. $icons[$name]
		. '"></use></svg>';
}

function person($id) {
	return one('SELECT u.id, u.login, u.ranga, u.bio, u.status_zgloszenia, u.blocked, u.session_version, r.nazwa
		FROM users u
		JOIN rangi r ON r.id = u.ranga
		WHERE u.id = ?', $id);
}

function avatar($u) {
	preg_match('/^./u', $u['login'], $match);
	return '<span aria-hidden="true" class="avatar c' . ($u['id'] % 4) . '">' . h($match[0] ?? '?') . '</span>';
}

function userLink($u) {
	return '<a class="user" href="?p=profile&id='
		. $u['id']
		. '">'
		. avatar($u)
		. '<span><strong>'
		. h($u['login'])
		. '</strong><small class="'
		. h($u['nazwa'])
		. '">'
		. h($u['nazwa'])
		. '</small></span></a>';
}

function token($op, $id = 0) {
	return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'
		. '<input type="hidden" name="op" value="' . $op . '">'
		. '<input type="hidden" name="id" value="' . (int) $id . '">';
}

function button($op, $id, $label, $class = '') {
	return '<form method="post" class="inline">'
		. token($op, $id)
		. '<button class="' . $class . '">' . $label . '</button>'
		. '</form>';
}

function pager($items, $limit = 12) {
	global $offset;

	echo '<div class="row">';

	foreach ([-1 => icon('back') . ' Poprzednie', 1 => 'Następne ' . icon('next')] as $step => $text) {
		if ($step < 0 ? !$offset : count($items) <= $limit) {
			continue;
		}

		$params = ['start' => max(0, $offset + $step * $limit)] + $_GET;
		echo '<a class="btn" href="?' . h(http_build_query($params)) . '">' . $text . '</a>';
	}

	echo '</div>';
}

$offset = min(10000000, max(0, (int) ($_GET['start'] ?? 0)));

function tags($value) {
	foreach (array_unique(preg_split('/[\s,#]+/u', (string) $value, -1, PREG_SPLIT_NO_EMPTY)) as $tag) {
		echo '<a class="tag" href="?q=' . rawurlencode($tag) . '">#' . h($tag) . '</a> ';
	}
}
