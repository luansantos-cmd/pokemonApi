<?php
$pokemon = $_GET['pokemon'] ?? 'ditto';

$url = "https://pokeapi.co/api/v2/pokemon/" . strtolower($pokemon);
$response = @file_get_contents($url);

$imagem = null;

if ($response !== false) {
    $data = json_decode($response, true);

    if (isset($data["sprites"]["front_default"])) {
        $imagem = $data["sprites"]["front_default"];
        $nome = ucfirst($data["name"]);
        $tipos = $data["types"];
        $stats = $data["stats"];
         $tipoPokemon = $tipos[0]["type"]["name"]; 
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pokedex</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container <?= $imagem ? $tipoPokemon : '' ?>">

    <h1>Pokédex</h1>

    <form method="GET">
        <input type="text" name="pokemon" placeholder="Ex: pikachu">
        <button type="submit">Buscar</button>
    </form>

    <?php if ($imagem): ?>

        <h2><?= $nome ?></h2>
        <img src="<?= $imagem ?>" alt="<?= $nome ?>">

        <!-- TIPOS -->
        <p>
            <?php foreach ($tipos as $tipo): ?>
                <span><?= ucfirst($tipo["type"]["name"]) ?></span>
            <?php endforeach; ?>
        </p>
        
        <!-- STATS -->
        <div class="stats">
            <?php foreach ($stats as $stat): ?>
                <p>
                    <?= ucfirst($stat["stat"]["name"]) ?>:
                    <?= $stat["base_stat"] ?>
                </p>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <p>Pokemon não encontrado :/</p>
    <?php endif; ?>

</div>

</body>
</html>
