<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>1.2 Task 5</h1>
    <?php 
        $number1 = 5456;
        $number2 = 5455456;
        if(($number1 . '')[0] == ($number2 . '')[0]){
            echo 'Совпадают';
        }else{
            echo 'Не совпадают';
        }
    ?>
    <h1>Code:</h1>
    <pre>
        $number1 = 5456;
        $number2 = 5455456;
        if(($number1 . '')[0] == ($number2 . '')[0]){
            echo 'Совпадают';
        }else{
            echo 'Не совпадают';
        }
    </pre>
    <a href="../index.html">Назад</a>
</body>
</html>