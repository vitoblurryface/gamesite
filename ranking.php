<?php
$host = "localhost";
$username = "root";
$password = "";
$db_name = "jogadores";


$con = mysqli_connect($host, $username, $password, $db_name);

if (mysqli_connect_errno()) {
    echo "Falhou ao conectar ao MySQL: " . mysqli_connect_error();
    exit();
}

$sql = "SELECT 
            ROW_NUMBER() OVER (ORDER BY pontos DESC) AS posicao,
            nome,
            pontos
        FROM cadastro
        ORDER BY pontos DESC";

$result = mysqli_query($con, $sql);
?>
<html>
<head>
<meta charset="UTF-8">
<title>Ranking</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background-image: url('fundo.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
    }

    h1 {
        text-align: center;
        color: #000000;
    }

    table {
        border-collapse: collapse;
        margin: 20px auto;
        width: 50%;
        text-align: center;
        font-size: 18px;
        background-color: rgba(255, 255, 255, 0.9);
    }

    th, td {
        padding: 10px;
        border: 1px solid #999;
    }

    th {
        background-color: #cccccc;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
</head>

<body>

<!-- ranking -->
<h1 style="margin-top: 80px;">Ranking</h1>

<table>
    <tr>
        <th>Geral</th>
        <th>Pontos</th>
        <th>Jogador</th>
    </tr>

    <?php 
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['posicao'] . "</td>";
            echo "<td>" . $row['pontos'] . "</td>";
            echo "<td>" . $row['nome'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>Erro ao carregar ranking.</td></tr>";
    }

    mysqli_close($con);
    ?>
</table>

</body>
</html>
