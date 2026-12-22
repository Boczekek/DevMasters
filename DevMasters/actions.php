<?php
// Wszystkie operacje zapisu przechodzą przez ten sam punkt kontroli sesji.
class InputError extends RuntimeException {}
function check($ok, string $message = 'Ta operacja jest niedostępna.'): void {
    if (!$ok) throw new InputError($message);
}
function field(string $key, int $max, bool $required=true): string {
    $value = trim((string)($_POST[$key] ?? ''));
    check(!$required || $value !== '', 'Uzupełnij wymagane pola.');
    check(preg_match('/^.{0,'.$max.'}$/usD', $value), 'Sprawdź długość i kodowanie tekstu.');
    return $value;
}
function redirectTo(string $url, string $notice=''): never {
    if ($notice) $_SESSION['notice']=$notice;
    header('Location: '.$url, true, 303);
    exit;
}
function action(): void {
    global $conn, $uid, $role;
    check(hash_equals($_SESSION['token'], (string)($_POST['token'] ?? '')), 'Odśwież stronę i spróbuj ponownie.');
    $op = $_POST['op'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $back = 'index.php?'.http_build_query($_GET);
    if ($op === 'logout') {
        include __DIR__ . '/logout.php';
    }
    if ($op === 'login' || $op === 'register') {
        check(!$uid);
        $login=field('login',50);
        $password=(string)($_POST['password'] ?? '');
        if ($op === 'register') {
            include __DIR__ . '/register.php';
        } else {
            include __DIR__ . '/login.php';
        }
        session_regenerate_id(true);
        $_SESSION=['uid'=>$userId,'version'=>(int)($account['session_version']??0)];
        redirectTo('index.php');
    }
    check($uid,'Zaloguj się, aby kontynuować.');
    switch ($op) {
        case 'password':
            $old = (string)($_POST['current'] ?? '');
            $new = (string)($_POST['password'] ?? '');
            $hash = scalar('SELECT haslo FROM users WHERE id=?', $uid);
            check(password_verify($old, $hash), 'Podaj poprawne obecne hasło.');
            check(preg_match('/^.{8,}$/usD', $new) && strlen($new) <= 72 && !str_contains($new, "\0"),
                'Hasło musi mieć co najmniej 8 znaków i do 72 bajtów.');
            queryDB('UPDATE users SET haslo=? WHERE id=?', password_hash($new, PASSWORD_DEFAULT), $uid);
            session_regenerate_id(true);
            $_SESSION['token'] = bin2hex(random_bytes(32));
            redirectTo($back, 'Zmieniono hasło.');
        case 'profile':
            queryDB('UPDATE users SET bio=? WHERE id=?',field('bio',240,false),$uid);
            break;
        case 'follow':
        case 'unfollow':
            check($uid!=$id);
            queryDB($op==='follow' ? 'INSERT IGNORE INTO follows(follower,followed) VALUES (?,?)'
                : 'DELETE FROM follows WHERE follower=? AND followed=?',$uid,$id);
            break;
        case 'post':
        case 'edit':
            saveContent($op,$id,$uid);
            if ($op==='post') redirectTo('index.php','Opublikowano post.');
            redirectTo($back.'#post'.$id,'Zapisano post.');
        case 'remove':
        case 'uncomment':
            $table=$op==='remove'?'posts':'comments';
            check(queryDB("DELETE FROM $table WHERE id=? AND (user_id=? OR ?>=3)",$id,$uid,$role)->affected_rows);
            break;
        case 'like':
        case 'unlike':
            queryDB($op==='like'?'INSERT IGNORE INTO likes(user_id,post_id) VALUES (?,?)'
                :'DELETE FROM likes WHERE user_id=? AND post_id=?',$uid,$id);
            redirectTo($back.'#post'.$id);
        case 'comment':
            queryDB('INSERT INTO comments(user_id,post_id,body) VALUES (?,?,?)',$uid,$id,field('body',1000));
            redirectTo($back.'#thread'.$id);
        case 'send':
            saveContent($op,$id,$uid);
            redirectTo('index.php?p=chat&id='.$id);
        case 'read':
            queryDB('UPDATE messages SET seen=1 WHERE recipient=? AND sender=? AND id<=?',$uid,$id,(int)($_POST['last']??0));
            http_response_code(204);
            exit;
        case 'job':
        case 'apply':
            $title=field('title',50);
            $body=field('body',4000);
            $tags=field('tags',120,false);
            if ($op==='apply') {
                include __DIR__ . '/aplikuj.php';
            }
            if ($id) {
                include __DIR__ . '/prosba_edit_zapisz.php';
            } else {
                include __DIR__ . '/prosba_dodaj.php';
            }
            redirectTo('index.php?p=mine','Zapisano prośbę.');
        case 'close':
        case 'deletejob':
            if ($op === 'deletejob') {
                include __DIR__ . '/prosba_del.php';
            } else {
                check(queryDB('UPDATE zlecenia SET status=1-status WHERE user_id=? AND id=?', $uid, $id)->affected_rows);
            }
            break;
        case 'approve':
        case 'reject':
            check($role>=3);
            $conn->begin_transaction();
            $candidate=scalar('SELECT user_id FROM zgloszenia WHERE id=? FOR UPDATE',$id);
            check($candidate && $candidate!=$uid);
            queryDB('DELETE FROM zgloszenia WHERE user_id=?',$candidate);
            if ($op === 'approve') {
                include __DIR__ . '/ap_accept.php';
            } else {
                include __DIR__ . '/ap_del.php';
            }
            $conn->commit();
            break;
        case 'block':
        case 'unblock':
            check($role>=3 && $uid!==$id);
            $blocked=(int)($op==='block');
            check(queryDB('UPDATE users SET blocked=?,session_version=session_version+1
                WHERE id=? AND ranga<? AND blocked<>?',$blocked,$id,$role,$blocked)->affected_rows);
            redirectTo($back,$blocked?'Zablokowano konto. Treści pozostają na portalu.':'Odblokowano konto. Można zalogować się ponownie.');
        case 'deleteuser':
            include __DIR__ . '/user_del.php';
            break;
        default: throw new InputError('Nieznana operacja.');
    }
    redirectTo($back,'Zapisano zmiany.');
}
