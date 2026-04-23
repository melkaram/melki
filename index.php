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
    <img width=400px src="assets/logoo.png" alt="">
   <h1>Cardápio</h1>
</header>


<section>
    <h2>Lanches</h2>


    <div class="grid">

        <div class="card">
           <img width="300px" height="300px" src="assets/burguer.png" alt="img">
            <h3>El-burguer</h3>
            <p>R$ 25,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
          <img width="300px" height="300px" src="assets/franguito.png" alt="img">
            <h3>Franguito</h3>
            <p>R$ 28,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
            <img width="300px" height="300px" src="assets/catupirey.png" alt="img">
            <h3>Catupirey</h3>
            <p>R$ 29,00</p>
            <button>Comprar</button>
        </div>



    </div>
</section>

<section>
    <h2>Acompanhamentos</h2>

    <div class="grid">

        <div class="card">
          <img width="300px" height="300px" src="assets/batatap.png" alt="">
            <h3>Batata Frita</h3>
            <p>R$ 15,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
           <img width="300px" height="300px" src="assets/mix.png" alt="">>
            <h3>Mix</h3>
            <p>R$ 42,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
            <img width="300px" height="300px" src="assets/frango.png" alt="">
            <h3>Frango Melk</h3>
            <p>R$ 35,00</p>
            <button>Comprar</button>
        </div>

    </div>
</section>


<section>
    <h2>Bebidas</h2>

    <div class="grid">

        <div class="card">
           <img width="200px" height="300px" src="assets/coca.png" alt="">
            <h3>Coca-Cola</h3>
            <p>R$ 6,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
            <img width="200px" height="300px" src="assets/guarana.png" alt="">
            <h3>Guaraná</h3>
            <p>R$ 6,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
          <img width="200px" height="300px" src="assets/heineken.png" alt="">
            <h3>Heineken</h3>
            <p>R$ 6,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
            <img width="200px" height="300px" src="assets/red.png" alt="">
            <h3>Redbull</h3>
            <p>R$ 10,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
          <img width="200px" height="300px" src="assets/sprite.png" alt="">
            <h3>Sprite</h3>
            <p>R$ 7,00</p>
            <button>Comprar</button>
        </div>

        <div class="card">
            <img width="200px" height="300px" src="assets/fanta.png" alt="">
            <h3>Fanta</h3>
            <p>R$ 7,00</p>
            <button>Comprar</button>
        </div>

    </div>
</section>

</body>
</html>




















    
<?php
$lanches = [
    ["nome" => "El-burguer", "preco" => 24],
    ["nome" => "Franguito", "preco" => 28],
    ["nome" => "Catupirey", "preco" => 29]
];
?>