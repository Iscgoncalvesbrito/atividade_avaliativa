<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PW3 - API Agenda Etec</title>
</head>
<body>

<h1>Isac Micael Gonçalves de Brito</h1>
    <h1>Agenda de Eventos da Etec</h1>
    <p>
        Acesse <a href="get.php" target="_blank">AQUI</a> para ver o JSON
    </p>
    <hr>

    <h2>Cadastrar Evento</h2>
    <form action="post.php" method="POST">
        
        <label>Título: </label><br>
        <input type="text" name="titulo" required>
<br><br>
        <label>Data: </label><br>
        <input type="date" name="data" required>
<br><br>
        <label>Local: </label><br>
        <input type="text" name="local" required>
<br><br>
        <button type="submit">Cadastrar Eventos</button>
    </form>

    
</body>
</html>
