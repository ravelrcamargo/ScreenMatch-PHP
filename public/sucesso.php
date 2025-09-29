<h1>Sucesso!! Filme <?php echo $_GET ['filme']; ?> inserido. <h1>

<?php

$conteudoArquiviJson = file_get_contents('filme.json');
$filme = json_decode($conteudoArquiviJson, true);

?>

<!DOCTYPE html>
<head>
    <title>Filme inserido</title>
</head>
<body>
    <h1><?= $filme['nome']; ?></h1>
    <dl>
        <dt>Ano de lançamento</dt>
        <dd><?= $filme['anoLancamento']; ?></dd>

        <dt>Nota</dt>
        <dd><?= $filme['nota']; ?></dd>

        <dt>Gênero</dt>
        <dd><?= $filme['genero']; ?></dd>
    </dl>
    
</body>
</html>