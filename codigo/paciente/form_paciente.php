<?php
require_once("../conexao.php");
require_once("../verifica_sessao.php");

$idpaciente = "";
$nome = "";
$data_nascimento = "";
$sexo = "";
$raca = "";

if (isset($_GET['id'])) {
    $idpaciente = $_GET['id'];
    $dono = $_SESSION['iddono'];

    $sql = "SELECT * FROM paciente WHERE idpaciente = ? AND dono_iddono = ?;";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ii", $idpaciente, $dono);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);
    
    if ($animal = mysqli_fetch_assoc($resultado)) {
        $nome = $animal['nome_paciente'];
        $data_nascimento = $animal['data_nascimento_paciente'];
        $sexo = $animal['sexo'];
        $raca = $animal['tipo_paciente_idtipo_paciente'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../pet_chop.css">
    <title>Cadastro de pets</title>
</head>
<body>
    <h2><?php echo ($idpaciente != "") ? "Editar Pet" : "Novo Pet"; ?></h2>
    
    <form class="formulario" action="salvar_paciente.php<?php echo ($idpaciente != '') ? "?id=" . $idpaciente : ""; ?>" method="post" enctype="multipart/form-data">
        
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="<?php echo $nome; ?>" required>
        <br>
        
        <label for="foto_paciente">Foto:</label>
        <input type="file" name="foto_paciente" id="foto_paciente" <?php echo ($idpaciente == "") ? "required" : ""; ?>>
        <br>
        
        <label for="data_nascimento">Data de Nascimento:</label>
        <input type="date" name="data_nascimento" id="data_nascimento" value="<?php echo $data_nascimento; ?>" required>
        <br>
        
        <label for="sexo">Sexo:</label>
        <select name="sexo" id="sexo" required>
            <option value="">Selecione</option>
            <option value="M" >Macho</option>
            <option value="F" >Fêmea</option>
        </select>
        <br>
        
        <label for="raca">Raça/Porte:</label>
        <select name="raca" id="raca" required>
            <option value="">Selecione</option>
            <?php
            $sql_tipo = "SELECT * FROM tipo_paciente;";
            $comando_tipo = mysqli_prepare($conexao, $sql_tipo);
            mysqli_stmt_execute($comando_tipo);
            $resultado_tipo = mysqli_stmt_get_result($comando_tipo);
            
            while ($linha = mysqli_fetch_array($resultado_tipo)) {
                $idtipo_paciente = $linha['idtipo_paciente'];
                $especie = $linha['especie'];
                $porte = $linha['porte'];
                
                // Marca como selecionado se bater com o ID salvo do pet
                $selecionado = ($idtipo_paciente == $raca) ? 'selected' : '';
                
                echo "<option value='$idtipo_paciente' $selecionado>$especie - $porte</option>";
            }
            ?>
        </select>
        <br>
        
        <button type="submit"><?php echo ($idpaciente != "") ? "Salvar Alterações" : "Cadastrar"; ?></button>
    </form>
    
    <br>
    <a href="../dono/perfil_dono.php">Voltar ao Perfil</a>
</body>
</html>