<?php
require_once("../conexao.php");
require_once("../verifica_sessao.php");

$nome = $_POST['nome'];
$sexo = $_POST['sexo'];
$data_nascimento = $_POST['data_nascimento'];
$tipo_paciente = $_POST['raca'];
$iddono = $_SESSION['iddono'];


$nome_arquivo = $_FILES['foto_paciente']['name'];
$caminho_temporario = $_FILES['foto_paciente']['tmp_name'];
$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
$novo_nome = $nome . uniqid() . "." . $extensao;
$caminho_destino = "fotos_pacientes/" . $novo_nome;
move_uploaded_file($caminho_temporario, $caminho_destino);

if (isset($_GET['id'])) {
    $idpaciente = $_GET['id'];
    $sql = "UPDATE paciente SET foto_paciente = ?, nome_paciente = ?, sexo = ?, data_nascimento_paciente = ?, tipo_paciente_idtipo_paciente = ? WHERE idpaciente = ?";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ssssii", $caminho_destino, $nome, $sexo, $data_nascimento, $tipo_paciente, $idpaciente);
} else {
    $sql = "INSERT INTO paciente (foto_paciente, nome_paciente, sexo, data_nascimento_paciente, tipo_paciente_idtipo_paciente, dono_iddono) VALUES (?, ?, ?, ?, ?, ?)";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ssssii", $caminho_destino, $nome, $sexo, $data_nascimento, $tipo_paciente, $iddono);
}

mysqli_stmt_execute($comando);
header("Location: ../dono/perfil_dono.php");
exit;
?>