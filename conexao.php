<?php
session_start();

if (empty($_POST['usuario']) || empty($_POST['senha'])) {
    echo "<script>alert('Preencha usuário e senha');history.back();</script>";
    exit;
}

$host = "localhost";
$username = "root";
$password = "";
$db_name = "jogadores";

$con = mysqli_connect($host, $username, $password, $db_name);
if (!$con) {
    die("Erro ao conectar: " . mysqli_connect_error());
}

$usuario = mysqli_real_escape_string($con, $_POST['usuario']);
$senha   = mysqli_real_escape_string($con, $_POST['senha']);

$sql = "SELECT usuario FROM cadastro 
        WHERE usuario='$usuario' AND senha='$senha'";

$result = mysqli_query($con, $sql);

if ($row = mysqli_fetch_assoc($result)) {

    $_SESSION['usuario'] = $row['usuario'];

    mysqli_close($con);

    echo "
        <script>

            // Carrega o DASHBOARD CORRETO (PHP, não HTML!)
            this.location.href = 'site.html';
        </script>
    ";
    exit;
}

echo "<script>alert('Usuário ou senha inválidos');history.back();</script>";
mysqli_close($con);
exit;
?>
