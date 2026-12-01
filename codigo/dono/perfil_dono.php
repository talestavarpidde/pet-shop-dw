<?php
require_once("../verifica_sessao.php");
require_once("../conexao.php");
$dono = $_SESSION['iddono'];

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../pet_chop.css">
    <title>Perfil: <?php echo $_SESSION['nome_dono']; ?></title>
</head>
<body class="home">
    <div>
        <img id="foto_perfil" src="fotos_donos/<?php echo htmlspecialchars($_SESSION['foto']); ?>" alt="Foto do Dono">
        <?php echo $_SESSION['nome_dono']; ?>
    </div>
    <br><br><br><br><br>

    <form action="" method="get">
        Pesquisar pet por nome: <br>
        <input type="text" name="valor" value="<?php echo $valor; ?>">
        <br><br>
        <input type="submit" value="Pesquisar">
        <br><br>
        <a href="perfil_dono.php">Limpar / Ver Todos</a>
    </form>
    <br><br>

<?php
// Prepara a consulta considerando se o usuário digitou algo na busca ou não
if ($valor != "") {
    $termo = "%" . $valor . "%";
    $sql = "SELECT paciente.idpaciente, paciente.nome_paciente, paciente.foto_paciente, paciente.sexo, paciente.data_nascimento_paciente, tipo_paciente.especie, tipo_paciente.porte 
            FROM paciente 
            JOIN tipo_paciente ON paciente.tipo_paciente_idtipo_paciente = tipo_paciente.idtipo_paciente 
            WHERE paciente.dono_iddono = ? AND paciente.nome_paciente LIKE ?;";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "is", $dono, $termo);
} else {
    $sql = "SELECT paciente.idpaciente, paciente.nome_paciente, paciente.foto_paciente, paciente.sexo, paciente.data_nascimento_paciente, tipo_paciente.especie, tipo_paciente.porte 
            FROM paciente 
            JOIN tipo_paciente ON paciente.tipo_paciente_idtipo_paciente = tipo_paciente.idtipo_paciente 
            WHERE paciente.dono_iddono = ?;";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $dono);
}

mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
$posse = mysqli_num_rows($resultado);

if ($posse == 0) {
    echo "<p>Nenhum animal encontrado.</p>";
    echo "<br>";
    echo "<button><a href='../paciente/form_paciente.php'>Cadastre seu animal</a></button>";
} else {
    echo "<h2>Seus Animais:</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr>";
    echo "<th>Foto</th>";
    echo "<th>Nome</th>";
    echo "<th>Espécie</th>";
    echo "<th>Porte</th>";
    echo "<th>Sexo</th>";
    echo "<th>Nascimento</th>";
    echo "</tr>";
    
    while ($animal = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td><img src='fotos_pacientes/" . htmlspecialchars($animal['foto_paciente']) . "' alt='Foto do Animal' width='50'></td>";
        echo "<td>" . $animal['nome_paciente'] . "</td>";
        echo "<td>" . $animal['especie'] . "</td>";
        echo "<td>" . $animal['porte'] . "</td>";
        echo "<td>" . $animal['sexo'] . "</td>";
        echo "<td>" . $animal['data_nascimento_paciente'] . "</td>";
        echo "<td><a href='../paciente/form_paciente.php?id=" . $animal['idpaciente'] . "'>Editar</a></td>"; 
        echo "</tr>";
    }

    echo "</table>";
}
?>
<button><a href='../paciente/form_paciente.php'>Cadastre seu animal</a></button>
</body>
</html>