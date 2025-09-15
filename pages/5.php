<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>1.1 Task 5</h1>
    <?php 
        $word1 = 'Hello';
        $word2 = 'hWorld';
        if(strtoupper($word1[0]) == strtoupper($word2[0])){
            echo 'Совпадают';
        }else{
            echo 'Не совпадают';
        }
    ?>
    <h1>Code:</h1>
    <pre>
        $word1 = 'Hello';
        $word2 = 'hWorld';
        if(strtoupper($word1[0]) == strtoupper($word2[0])){
            echo 'Совпадают';
        }else{
            echo 'Не совпадают';
        }
    </pre>
    <a href="../index.html">Назад</a>
</body>
</html>