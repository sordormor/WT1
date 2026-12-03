<!DOCTYPE html>
<html lang="en" >
<head >
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 1</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="reset.css">
    <script src = "script.js"></script>
</head>
<body>
    <?php
     required('header.php');
    ?>
    <div>
        <img src="images/meme.png" alt="Trololo">
        <h1>
        Kompetencii
    </h1>
        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Recusandae ut in totam laudantium laborum, ipsa consectetur, iste reprehenderit magnam aperiam quas facere beatae alias animi voluptatibus amet. Commodi, amet corporis?
    </div>
    <div>
        <input id = "ElRedBut" type="button" value="Сделать красным" onclick="Changecolor('red')">
        <input id = "ElGreenBut" type="button" value="Сделать зелёным" onclick="Changecolor('green')">
        <input id = "ElBlueBut" type="button" value="Сделать синим" onclick="Changecolor('blue')">
        <input id = "ElWhiteBut" type="button" value="Сделать белым" onclick="Changecolor('white')">
    </div>
    <div>    
        <img src="images/Crazy_Frog.png" alt="Crazy" id="Crazy_Frog">
        <label for="Crazy_Frog">It's crazy, man!</label>
        
    </div>
    <footer class="footSt">
        Сайт разработан ООО Челики 2026 все райтс ресервд
        <img src="images/2XQh0BX_LVs1.jpg" alt="Sots seti" width="100">
    </footer>
</body>
</html>