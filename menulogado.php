<html>
<head>
<meta charset="UTF-8">
<title>Meu Site</title>
</head>
<body >
<a href="aula2-1.html" target="conteudo">Exercício 1</a><br>
<a href="aula2-2.html" target="conteudo">Exercício 2</a><br>
<a href="aula2-3.html" target="conteudo">Exercício 3</a><br>


Usuário:<br><?php 
if (isset($_SESSION['usuario'])) {
    echo $_SESSION['usuario']."<br>";
	echo "<a href='encerrasessao.php'>Sair</a>";
}else{
    echo "Nao logado<br>";
}
 ?>


</body></html>

