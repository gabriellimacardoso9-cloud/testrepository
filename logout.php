```php
<?php
session_start();
$usersFile = 'usuarios.json';
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([]));
}
$usuarios = json_decode(file_get_contents($usersFile), true);
if (isset($_POST['acao'])) {
    if ($_POST['acao'] == 'login') {
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $found = false;
        foreach ($usuarios as $user) {
            if ($user['email'] == $email && $user['senha'] == $senha) {
                $_SESSION['usuario'] = $user;
                header('Location: dashboard.php');
                exit();
            }
        }
        $msg = 'Credenciais inválidas!';
    } elseif ($_POST['acao'] == 'cadastro') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $novoUser = ['nome' => $nome, 'email' => $email, 'senha' => $senha];
        $existe = false;
        foreach ($usuarios as $u) {
            if ($u['email'] == $email) {
                $existe = true;
                break;
            }
        }
        if ($existe) {
            $msg = 'Email já cadastrado!';
        } else {
            $usuarios[] = $novoUser;
            file_put_contents($usersFile, json_encode($usuarios));
            $msg = 'Cadastro realizado! Agora, faça login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>UMCRICK - Login</title>
<style>
body {margin: 0;font-family: Arial, sans-serif;background-color: #000;}
.header {display: flex;justify-content: space-between;padding: 10px 20px;color: #fff;background-color: transparent;}
.header a {color: #fff;text-decoration: none;margin: 0 10px;}
.container {display: flex;height: calc(100vh - 40px);}
.login-area {background-color: #006400;color: #fff;flex: 1;display: flex;align-items: center; justify-content: center; flex-direction: column; padding: 20px;}
.login-area h2 {font-size: 2em;margin-bottom: 20px;}
.form-group {margin-bottom: 15px;width: 100%;}
input[type="text"], input[type="email"], input[type="password"] {width: 100%; padding: 10px; border: none; border-radius: 5px;}
button {padding: 10px 20px;border: none; border-radius: 5px; cursor: pointer; font-size: 1em;}
.btn-verde {background-color: #00FF00;color: #fff;}
.btn-vermelho {background-color: #8B0000;color: #fff;}
.links {margin-top: 10px;font-size: 0.9em;}
.links a {color: #fff;cursor:pointer;text-decoration: underline;}
.image-area {flex: 1;background-color: #000;display: flex; align-items: center; justify-content: center; position: relative;}
.image-area input[type="file"] { display: none;}
img { max-width: 100%; height: auto; border: 2px solid #fff;}
</style>
</head>
<body>
<div class="header">
<div>UMCRICK</div>
<div>
<a href="#">Iniciar sessão</a> | <a href="#" id="btnCadastrar">Cadastrar</a>
</div>
</div>
<div class="container">
<div class="login-area" id="loginForm">
<h2>Inicie sessão para acessar à sua conta</h2>
<?php if(isset($msg)) echo "<p style='color:red;'>$msg</p>"; ?>
<form method="POST" action="">
<input type="hidden" name="acao" value="login" />
<div class="form-group">
<input type="email" name="email" placeholder="Email" required />
</div>
<div class="form-group">
<input type="password" name="senha" placeholder="Senha" required />
</div>
<button class="btn-verde" type="submit">Iniciar</button>
</form>
<div class="links">
<a href="#" id="mostrarCadastro">Criar uma conta</a>
</div>
</div>
<div class="login-area" id="cadastroForm" style="display:none;">
<h2>Cadastre-se na UMCRICK</h2>
<form method="POST" action="">
<input type="hidden" name="acao" value="cadastro" />
<div class="form-group">
<input type="text" name="nome" placeholder="Nome" required />
</div>
<div class="form-group">
<input type="email" name="email" placeholder="Email" required />
</div>
<div class="form-group">
<input type="password" name="senha" placeholder="Senha" required />
</div>
<button class="btn-verde" type="submit">Registrar</button>
</form>
<div class="links">
<a href="#" id="mostrarLogin">Já possui conta? Iniciar sessão</a>
</div>
</div>
</div>
<div class="image-area">
<form id="uploadImagem" enctype="multipart/form-data" method="POST" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
<input type="file" name="imagem" id="imagem" accept="image/*" onchange="mostrarPreview(this)" />
<label for="imagem" style="color:#fff; cursor:pointer;">+ Adicionar imagem</label>
</form>
</div>
<script>
document.getElementById('mostrarCadastro').addEventListener('click', function() {
document.getElementById('loginForm').style.display='none';
document.getElementById('cadastroForm').style.display='block';
});
document.getElementById('mostrarLogin').addEventListener('click', function() {
document.getElementById('loginForm').style.display='block';
document.getElementById('cadastroForm').style.display='none';
});
</script>
</body>
</html>
```

```php
<?php
session_start();
if (!isset($_SESSION['usuario'])) {
header('Location: index.php');
exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>UMCRICK - Dashboard</title>
<style>
body {margin: 0;font-family: Arial, sans-serif;background-color: #000; color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh;}
h1 {margin-bottom: 20px;}
a {color: #00FF00; text-decoration: none;}
</style>
</head>
<body>
<h1>Bem-vindo, <?php echo $_SESSION['usuario']['nome']; ?>!</h1>
<a href="logout.php">Sair</a>
</body>
</html>
```

```php
<?php
session_start();
session_destroy();
header('Location: index.php');
exit();
?>
```