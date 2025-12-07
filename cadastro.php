<?php
// Só aceita POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<script>alert('Método inválido!'); history.back();</script>";
    exit;
}

// Dados do banco
$host     = "localhost";
$username = "root";
$password = "";
$db_name  = "jogadores";

// Conexão
$con = mysqli_connect($host, $username, $password, $db_name);

if (!$con) {
    die("Erro ao conectar ao MySQL: " . mysqli_connect_error());
}

// Função para pegar campo do POST e evitar undefined index
function pegarCampo($nome) {
    return isset($_POST[$nome]) ? $_POST[$nome] : "";
}

// Função para limpar dados
function limpar($con, $campo) {
    return mysqli_real_escape_string($con, trim($campo));
}

// Captura e limpa dados do formulário
$nome        = limpar($con, pegarCampo("nome"));
$numero      = limpar($con, pegarCampo("numero"));
$endereco    = limpar($con, pegarCampo("endereco"));
$complemento = limpar($con, pegarCampo("complemento"));
$bairro      = limpar($con, pegarCampo("bairro"));
$cidade      = limpar($con, pegarCampo("cidade"));
$uf          = limpar($con, pegarCampo("uf"));
$email       = limpar($con, pegarCampo("email"));
$usuario     = limpar($con, pegarCampo("usuario"));
$senha       = limpar($con, pegarCampo("senha"));

// Verifica campos obrigatórios
if ($nome === "" || $numero === "" || $endereco === "" || $bairro === "" || $cidade === "" || $email === "" || $uf === "" || $usuario === "" || $senha === "") {
    echo "<script>alert('Preencha todos os campos obrigatórios!'); history.back();</script>";
    exit;
}

// Inserção no banco
$sql = "
INSERT INTO cadastro 
(nome, numero, endereco, complemento, bairro, cidade, uf, email, usuario, senha, pontos)
VALUES
('$nome', '$numero', '$endereco', '$complemento', '$bairro', '$cidade', '$uf', '$email', '$usuario', '$senha', 0)
";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("<script>alert('Erro ao cadastrar: " . mysqli_error($con) . "'); history.back();</script>");
}

mysqli_close($con);

// Sucesso
echo "<script>
    alert('Cadastro realizado com sucesso!');
    window.location.href = 'site.html';
</script>";
exit;
?>
