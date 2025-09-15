<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>1.3 Task 1</h1>
    <?php 
        $string = 'fh';
        if(strlen($string) > 1){
            echo $string[strlen($string)-2];
        }else{
            echo 'В строке 1 символ';
        }
    ?>
    <h1>Code:</h1>
    <pre>
        $string = 'fh';
        if(strlen($string) > 1){
            echo $string[strlen($string)-2];
        }else{
            echo 'В строке 1 символ';
        }
    </pre>
    <a href="../index.html">Назад</a>
</body>
</html>