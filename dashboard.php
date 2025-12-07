<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    echo "<script>this.location.href='home.html';</script>";
    exit;
}

$usuarioLogado = $_SESSION['usuario'];

$host = "localhost";
$username = "root";
$password = "";
$db_name = "jogadores";

$con = mysqli_connect($host, $username, $password, $db_name);

if (mysqli_connect_errno()) {
    die("Erro ao conectar ao MySQL: " . mysqli_connect_error());
}

$usuarioLogadoEscapado = mysqli_real_escape_string($con, $usuarioLogado);

// Buscar nome e pontos
$sqlUser = "SELECT nome, pontos FROM cadastro WHERE usuario = '$usuarioLogadoEscapado' LIMIT 1";
$resultUser = mysqli_query($con, $sqlUser);

if ($resultUser && mysqli_num_rows($resultUser) > 0) {
    $dados = mysqli_fetch_assoc($resultUser);
    $nome = $dados['nome'];
    $pontos = (int)$dados['pontos']; // força inteiro
} else {
    $nome = "Desconhecido";
    $pontos = 0;
}

// Ranking (compatível MySQL < 8, lida com empates)
$sqlRank = "
    SELECT 1 + COUNT(*) AS posicao
    FROM cadastro
    WHERE pontos > $pontos
";

$resultRank = mysqli_query($con, $sqlRank);

if ($resultRank && mysqli_num_rows($resultRank) > 0) {
    $rowRank = mysqli_fetch_assoc($resultRank);
    $posicao = $rowRank['posicao'];
} else {
    $posicao = "-";
}

?>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
body {
    font-family: Arial;
    background-image: url('fundo.jpg');
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
}
h1 {
    text-align: center;
    color: #000;
    margin-top: 80px;
    font-size: 40px;
}
table {
    width: 50%;
    margin: 30px auto;
    border-collapse: collapse;
    background-color: rgba(255, 255, 255, 0.9);
    font-size: 22px;
}
td {
    border: 1px solid #000;
    padding: 15px;
}
.titulo {
    font-weight: bold;
    width: 40%;
}
</style>
</head>
<body>
<h1>Dashboard</h1>
<table>
    <tr>
        <td class="titulo">Usuário (login):</td>
        <td><?php echo htmlspecialchars($usuarioLogado); ?></td>
    </tr>
    <tr>
        <td class="titulo">Nome completo:</td>
        <td><?php echo htmlspecialchars($nome); ?></td>
    </tr>
    <tr>
        <td class="titulo">Pontos:</td>
        <td><?php echo $pontos; ?></td>
    </tr>
    <tr>
        <td class="titulo">Ranking:</td>
        <td><?php echo $posicao; ?>º</td>
    </tr>
</table>
</body>
</html>
