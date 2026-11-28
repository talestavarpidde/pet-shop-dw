<?php
require_once("verifica_sessao.php");
require_once("conexao.php");

$dono = $_SESSION['iddono'];

// Correção 1: Nome da coluna ajustado para 'dono_iddono' e JOIN adicionado para buscar espécie e porte
$sql = "SELECT p.*, t.especie, t.porte FROM paciente p 
        JOIN tipo_paciente t ON p.tipo_paciente_idtipo_paciente = t.idtipo_paciente 
        WHERE p.dono_iddono = ?;";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $dono);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);
$posse = mysqli_num_rows($resultado);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pet_chop.css">
    <title>Perfil: <?php echo $_SESSION['nome_dono']; ?></title>
</head>
<body>
<main class="perfil">
    <div class="perfil-cabecalho">
        <img id="foto_perfil" src="<?php echo $_SESSION['foto_dono']; ?>" alt="Foto do Dono"> 
        <span><?php echo $_SESSION['nome_dono']; ?></span>
    </div>

<?php
if ($posse == 0) {
    echo "<div class='perfil-vazio'>";
    echo "<p>Você não possui animais cadastrados.</p>";
    echo "<a class='link-menu' href='form_paciente.php'>Cadastre seu animal</a>";
    echo "</div>";
} else {
    echo "<h2>Seus Animais:</h2>";
    echo "<div class='lista-animais'>";
    // Correção 2: Iteração correta sobre o conjunto de resultados com as colunas reais do banco
    while ($animal = mysqli_fetch_assoc($resultado)) {
        echo "<div class='animal-card'>";
        echo "<img src='../fotos_animais/" . $animal['foto_paciente'] . "' alt='Foto do Animal'>";
        echo "<p>Nome: " . $animal['nome_paciente'] . "</p>";
        echo "<p>Espécie: " . $animal['especie'] . "</p>";
        echo "<p>Porte: " . $animal['porte'] . "</p>";
        echo "<p>Sexo: " . $animal['sexo'] . "</p>";
        echo "<p>Nascimento: " . $animal['data_nascimento_paciente'] . "</p>";
        echo "</div>";
    }
    echo "</div>";
}
?>
</main>
</body>
</html>