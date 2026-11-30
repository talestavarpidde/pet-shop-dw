<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/pet_chop.css">
    <title>Bem Vindo</title>
</head>
<body>
    <div>
        <H1>Império dos Bichos</H1>
        <h5>Bem-Vindo</h5>
        <form class="formulario" action="verifica_login.php" method="post">
            email:<br>
            <input type="email" name="email" required>
            <br>
            senha:<br>
            <input type="password" name="senha" required>
            <br>
            <input type="submit" value="Entrar">
        </form>
        <a class="link-menu" href="/dono/form_usuario.php">Cadastre-se</a>
    </div>
</body>
</html>