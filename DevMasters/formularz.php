<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=login', true, 303);
    exit;
}

function authForm($page) {
    global $notice,$error;
    $new=$page==='register'; ?>
    <section id="oknologowania">
        <h1><?=$new?'Utwórz konto':'Zaloguj się'?></h1>
        <?php if ($notice): ?><p role="status"><?=h($notice)?></p><?php endif ?>
        <?php if ($error): ?><p role="alert"><?=h($error)?></p><?php endif ?>
        <form method="post">
            <?=token($page)?>
            <label for="login">Login</label>
            <div class="field">
                <?=icon('user')?>
                <input id="login" name="login" placeholder="Wpisz login" required autocomplete="username" maxlength="<?=$new?30:50?>" value="<?=h($_POST['login']??'')?>">
            </div>
            <?php if ($new): ?>
            <label for="email">E-mail</label>
            <div class="field">
                <?=icon('email')?>
                <input id="email" name="email" type="email" placeholder="Wpisz adres e-mail" autocomplete="email" maxlength="50" required value="<?=h($_POST['email']??'')?>">
            </div>
            <?php endif ?>
            <label for="password">Hasło<?=$new?' (minimum 8 znaków)':''?></label>
            <div class="field">
                <?=icon('lock')?>
                <input id="password" type="password" name="password" placeholder="Wpisz hasło" required autocomplete="<?=$new?'new':'current'?>-password" <?=$new?'minlength="8"':''?>>
                <button type="button" id="toggle-password" aria-controls="password" aria-label="Pokaż hasło"><?=icon('show').icon('hide')?></button>
            </div>
            <button id="zaloguj" class="primary"><?=$new?'Załóż konto':'Zaloguj się'?> <?=icon('next')?></button>
        </form>
        <p class="switch"><?=$new?'Masz już konto?':'Nie masz konta?'?>
            <a class="accent" href="?p=<?=$new?'login':'register'?>"><?=$new?'Zaloguj się':'Utwórz konto'?></a>
        </p>
    </section>
<?php }
authForm($page);
