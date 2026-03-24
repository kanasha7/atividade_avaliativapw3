<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Eventos ETEC</title>
</head>
<body>
    <h1>Agenda de Eventos da ETEC Yuri Kanashiro</h1>
    
    <p><a href="get.php">Consultar Eventos (GET)</a></p>
    
    <form action="post.php" method="POST">
        <p>Título: <input type="text" name="titulo" required></p>
        <p>Data: <input type="date" name="data" required></p>
        <p>Local: <input type="text" name="local" required></p>
        <input type="submit" value="Cadastrar Evento">
    </form>
</body>
</html>
