<!DOCTYPE html>
<html lang="en">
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
     required("header.php";)
    ?>
    
<form action="" method="get" enctype="multipart/form-data">
    <div><label for="something_input">Что-то
<input type="text" name = "something_input" id = "something_input" size="30" pattern="[A-z]+" required>
</label></div>
<div><label for="sometingelse_input" class="">Что-то другое</label>
<textarea name="sometingelse_input" id="sometingelse_input" cols="50" rows="10" class=""></textarea>
</div>
<div><input type="file" multiple accept="image/*" value="Загрузить картинку" id = "imgLoad" onclick=""></div>
<div><input type="submit" value="Публиковать" onclick="send('something_input')"></div>
<div><input type="button" value="Ь" onclick="send('sometingelse_input')"></div>
</form>
<div>
    Хаеп
    <div><img scr="document.getElementById('imgLoad').value" alt = "png" width = "100"> <p></p></div>
    <div><data ></data></div>
</div>

<footer class = "footSt">
    Сайт разработан ООО Челики 2026 все райтс ресервд<br>
    <img src="images/2XQh0BX_LVs1.jpg" alt="Sots seti" width="100">
</footer>    
</body>
</html>