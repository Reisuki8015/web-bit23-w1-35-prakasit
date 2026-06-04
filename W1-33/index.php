<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    echo "<h1 style='color:Green'>W 1 - Prakasit Bamrungsuan BIT.2/3 No.33</h1> ";
    ?>

    <form acion="">
        <label for="">เลขแม่สูตรคุณ</label>
        <input type="number" name="num" id="">

        <input type="submit" value="คำนวน">
    </form>

    <?php 
        if(isset( $_GET["num"] )){

            $num = $_GET["num"];
            // start end add
            echo"<h2>สูตรคูณแม่" . $num . "</h2>";

            for($i = 1; $i <= 12; $i++){
                echo $i . "<br>";
            }
        }
    ?>

</body> 
</html>