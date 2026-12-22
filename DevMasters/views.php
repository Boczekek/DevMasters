<?php
function h($value): string {
    return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
}
function icon($name): string {
    $paths=[
        'clip'=>'M20 11 11 20a6 6 0 0 1-8-8l10-10a4 4 0 0 1 6 6L9 18a2 2 0 0 1-3-3l9-9',
        'code'=>'M7 6 1 12l6 6M17 6l6 6-6 6M14 3l-4 18',
        'feed'=>'M3 10 12 3 21 10V21H15V14H9V21H3Z',
        'search'=>'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'chat'=>'M21 11a9 8 0 0 1-12 8L3 21l1-6a9 8 0 1 1 17-4Z',
        'people'=>'M14 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M2 21v-2q0-5 8-5t8 5v2M18 5q6 3 0 6M20 15q3 1 2 6',
        'following'=>'M12 21 4 13C-3 5 7 0 12 7 17 0 27 5 20 13Z',
        'mine'=>'M5 3H19V21H5ZM9 8h6M9 12h6M9 16h3',
        'jobs'=>'M3 7H21V20H3ZM9 7V4H15V7M3 12H21M12 11V14',
        'applications'=>'M4 12l5 5L20 6',
        'users'=>'M12 2 3 6v5q0 7 9 11 9-4 9-11V6Z'
    ];
    return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$paths[$name].'"/></svg>';
}
function person($id) {
    return one('SELECT u.id,u.login,u.ranga,u.bio,u.status_zgloszenia,u.blocked,u.session_version,r.nazwa FROM users u JOIN rangi r ON r.id=u.ranga WHERE u.id=?',$id);
}
function avatar($u) {
    preg_match('/^./u',$u['login'],$match);
    return '<span aria-hidden="true" class="avatar c'.($u['id']%4).'">'.h($match[0]??'?').'</span>';
}
function userLink($u) {
    return '<a class="user" href="?p=profile&id='.$u['id'].'">'.avatar($u).'<span><strong>'.h($u['login']).'</strong><small class="'.h($u['nazwa']).'">'.h($u['nazwa']).'</small></span></a>';
}
function token($op,$id=0) {
    return '<input type="hidden" name="token" value="'.$_SESSION['token'].'"><input type="hidden" name="op" value="'.$op.'"><input type="hidden" name="id" value="'.(int)$id.'">';
}
function button($op,$id,$label,$class='') {
    return '<form method="post" class="inline">'.token($op,$id).'<button class="'.$class.'">'.$label.'</button></form>';
}
function pager($items,$limit=12) {
    global $offset;
    echo '<div class="row">';
    foreach ([-1=>'← Poprzednie',1=>'Następne →'] as $step=>$text) {
        if ($step<0 ? !$offset : count($items)<=$limit) continue;
        $params=['start'=>max(0,$offset+$step*$limit)]+$_GET;
        echo '<a class="btn" href="?'.h(http_build_query($params)).'">'.$text.'</a>';
    }
    echo '</div>';
}
$offset=min(10000000,max(0,(int)($_GET['start']??0)));
function tags($value) {
    foreach (array_unique(preg_split('/[\s,#]+/u',(string)$value,-1,PREG_SPLIT_NO_EMPTY)) as $tag)
        echo '<a class="tag" href="?q='.rawurlencode($tag).'">#'.h($tag).'</a> ';
}
