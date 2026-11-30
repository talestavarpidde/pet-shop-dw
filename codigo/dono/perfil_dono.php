<?php
require_once("../verifica_sessao.php");
require_once("../conexao.php");
$dono = $_SESSION['iddono'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../pet_chop.css">
    <title>Perfil: <?php echo($_SESSION['nome_dono']);?></title>
</head>
<body class= "home">
    <div>
    <img id="foto_perfil" src="<?php echo '/dono/fotos_donos/' . htmlspecialchars($_SESSION['foto']); ?>" alt="Foto do Dono"> <?php echo(htmlspecialchars($_SESSION['nome_dono'])); ?>
    </div>
<br><br><br><br><br>
<?php

$sql = "SELECT paciente.nome_paciente, paciente.foto_paciente,paciente.sexo, paciente.data_nascimento_paciente, tipo_paciente.especie, tipo_paciente.porte FROM paciente JOIN tipo_paciente ON paciente.tipo_paciente_idtipo_paciente = tipo_paciente.idtipo_paciente WHERE paciente.dono_iddono = ?;";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $dono);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
$posse = mysqli_num_rows($resultado);

if ($posse == 0) {
    echo "<p>Você não possui animais cadastrados.</p>";
    echo "<br>";
    echo "<button><a href='/paciente/form_paciente.php'>Cadastre seu animal</a></button>";
} 
else {
    ?>
    <h2>Seus Animais:</h2>
    <table border='1' cellpadding='10' cellspacing='0'>
    <tr>
    <th>Foto</th>
    <th>Nome</th>
    <th>Espécie</th>
    <th>Porte</th>
    <th>Sexo</th>
    <th>Nascimento</th>
    </tr>
    <?
    while ($animal = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td><img src='../fotos_pacientes/" . htmlspecialchars($animal['foto_paciente']) . "' alt='Foto do Animal' width='50'></td>";
        echo "<td>" . htmlspecialchars($animal['nome_paciente']) . "</td>";
        echo "<td>" . htmlspecialchars($animal['especie']) . "</td>";
        echo "<td>" . htmlspecialchars($animal['porte']) . "</td>";
        echo "<td>" . htmlspecialchars($animal['sexo']) . "</td>";
        echo "<td>" . htmlspecialchars($animal['data_nascimento_paciente']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>
</body>
</html>