<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=login', true, 303);
    exit;
}

function authForm($page) {
    $new=$page==='register'; ?>
    <h1><?=$new?'Utwórz konto':'Zaloguj się'?></h1>
    <section id="oknologowania">
    <form method="post"><?=token($page)?>
    <label>Login<input type="text" name="login" placeholder="Wpisz login" required autocomplete="username" maxlength="50" value="<?=h($_POST['login']??'')?>"></label>
    <?php if($new): ?><label>E-mail<input name="email" placeholder="Wpisz adres e-mail" type="email" autocomplete="email" maxlength="50" required value="<?=h($_POST['email']??'')?>"></label><?php endif ?>
    <label>Hasło<?=$new?' (minimum 8 znaków)':''?><input type="password" name="password" placeholder="Wpisz hasło" required autocomplete="<?=$new?'new':'current'?>-password" <?=$new?'minlength="8"':''?>></label>
    <div class="row"><button id="zaloguj" class="primary"><?=$new?'Załóż konto':'Zaloguj się'?></button>
    <a id="zarejestruj" href="?p=<?=$new?'login':'register'?>"><?=$new?'Mam już konto':'Utwórz konto'?></a></div>
    </form></section>
<?php }
authForm($page);
