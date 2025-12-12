<?php require_once '../core/init.php'; 
$msg = '';

if($_POST){
    $login = trim($_POST['login']);
    $pass = $_POST['password'];
    $user = Eshop::userGet($login);
    if($user && password_verify($pass, $user->password)){
        Eshop::logIn($login);
        header('Location: /admin');
        exit;
    }

    $msg = 'Неверно';
}
?>

<h1>Вход в админку</h1>
<p>Вернуться в <a href='/catalog'>каталог</a></p>

<?php if($msg) echo "<p style='color:red'>$msg</p>"; ?>

<form action="" method="post">
    <div><label>Логин:</label><input type="text" name="login" size="25"></div>
    <div><label>Пароль:</label><input type="password" name="password" size="25"></div>
    <div><input type="submit" value="Войти"></div>
</form>

