<<?php
$cardapio = [
    "lanches" => [
        [
            "nome" => "El-burguer",
            "preco" => 25.00,
            "imagem" => "assets/burguer.png"
        ],
        [
            "nome" => "Franguito",
            "preco" => 28.00,
            "imagem" => "assets/franguito.png"
        ],
        [
            "nome" => "Catupirey",
            "preco" => 29.00,
            "imagem" => "assets/catupirey.png"
        ]
    ],

    "acompanhamentos" => [
        [
            "nome" => "Batata Frita",
            "preco" => 15.00,
            "imagem" => "assets/batatap.png"
        ],
        [
            "nome" => "Mix",
            "preco" => 42.00,
            "imagem" => "assets/mix.png"
        ],
        [
            "nome" => "Frango Melk",
            "preco" => 35.00,
            "imagem" => "assets/frango.png"
        ]
    ],

    "bebidas" => [
        [
            "nome" => "Coca-Cola",
            "preco" => 6.00,
            "imagem" => "assets/coca.png"
        ],
        [
            "nome" => "Guaraná",
            "preco" => 6.00,
            "imagem" => "assets/guarana.png"
        ],
        [
            "nome" => "Heineken",
            "preco" => 6.00,
            "imagem" => "assets/heineken.png"
        ],
        [
            "nome" => "Redbull",
            "preco" => 10.00,
            "imagem" => "assets/red.png"
        ],
        [
            "nome" => "Sprite",
            "preco" => 7.00,
            "imagem" => "assets/sprite.png"
        ],
        [
            "nome" => "Fanta",
            "preco" => 7.00,
            "imagem" => "assets/fanta.png"
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <img width="400" src="assets/logoo.png" alt="">
    <h1>Cardápio</h1>
</header>

<section>
    <h2>Lanches</h2>
    <div class="grid">
        <?php foreach ($cardapio['lanches'] as $item): ?>
            <div class="card">
                <img width="300" height="300" src="<?= $item['imagem'] ?>" alt="">
                <h3><?= $item['nome'] ?></h3>
                <p>R$ <?= number_format($item['preco'], 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Acompanhamentos</h2>
    <div class="grid">
        <?php foreach ($cardapio['acompanhamentos'] as $item): ?>
            <div class="card">
                <img width="300" height="300" src="<?= $item['imagem'] ?>" alt="">
                <h3><?= $item['nome'] ?></h3>
                <p>R$ <?= number_format($item['preco'], 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Bebidas</h2>
    <div class="grid">
        <?php foreach ($cardapio['bebidas'] as $item): ?>
            <div class="card">
                <img width="200" height="300" src="<?= $item['imagem'] ?>" alt="">
                <h3><?= $item['nome'] ?></h3>
                <p>R$ <?= number_format($item['preco'], 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

</body>
</html>