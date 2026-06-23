<?php
//configurações de acesso ao servidor local do xampp
$host = "localhost";
$usuario = "root";
$senha =""; //sem senha por padrão do xampp
$banco = "resgate_animal";

//criando a conexao usando a extensão mysql
$conexao = new mysqli($host, $usuario, $senha, $banco);

//verificão se ouve alguma falha na ligação
if($conexao->connect_error){
    die("falha ao conectar ao banco de dados:" . $conexao->connect_error);
}
//forçar o banco a comunicar usando utf-8(evita problemas de acentuação e emojis)
$conexao->set_charset("utf8mb4");

?>