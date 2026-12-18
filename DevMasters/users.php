<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=people', true, 303);
    exit;
}

function people($manage=false) {
    global $q,$offset,$role,$uid;
    echo '<h1>'.($manage?'Zarządzaj kontami':'Społeczność').'</h1>';
    $list=rows("SELECT u.id,u.login,u.ranga,u.bio,r.nazwa FROM users u JOIN rangi r ON r.id=u.ranga WHERE LOCATE(?,u.login)>0 ORDER BY u.id DESC LIMIT 13 OFFSET $offset",$q);
    if(!$list) echo '<p>Brak osób spełniających kryteria.</p>';
    foreach(array_slice($list,0,12) as $u): ?>
    <article><div class="row"><?=userLink($u)?>
    <?php if($manage && $u['ranga']<$role): echo button('deleteuser',$u['id'],'Usuń konto','danger');
    elseif($uid && $uid!=$u['id']): ?><a href="?p=chat&id=<?=$u['id']?>" class="btn">Napisz</a><?php endif ?></div>
    <?php if($u['bio']): ?><p class="body"><?=h($u['bio'])?></p><?php endif ?></article>
    <?php endforeach; pager($list);
}
people($page === 'users');
