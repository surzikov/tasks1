<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>1.1 Task 6</h1>
    <?php 
        $word = "helfЬ";
        if(mb_strtoupper(mb_substr($word, -1, 1)) == 'Ь'){
            echo mb_substr($word, -2, 1);
        }else{
            echo mb_substr($word, -1, 1);
        }
    ?>
    <h1>Code:</h1>
    <pre>
        $word = "helfЬ";
        if(mb_strtoupper(mb_substr($word, -1, 1)) == 'Ь'){
            echo mb_substr($word, -2, 1);
        }else{
            echo mb_substr($word, -1, 1);
        }
    </pre>
    <a href="../index.html">Назад</a>
</body>
</html>