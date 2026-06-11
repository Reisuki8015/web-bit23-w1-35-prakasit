<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While Loop Skibidi</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        /* Colorful Gradient Background & New Font */
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(45deg, #71779d, #efff9c, #84ffb9);
            background-size: 200% 200%;
            animation: gradientMove 5s ease infinite; 
            color: #8d3333;
            display: flex;
            justify-content: center;
            align-items: flex-start; 
            min-height: 100vh;
            margin: 0;
            padding: 40px; 
            box-sizing: border-box;
        }

        /* Smooth background animation */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Bubbly White Card Container */
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 24px; 
            box-shadow: 0 15px 60px rgba(239, 128, 128, 0.2); 
            width: 100%;
            max-width: 800px; 
            text-align: left;
        }

        /* Colorful Gradient Text for Header */
        h1 {
            background: linear-gradient(to right, #09f955, #d6fc4b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 20px;
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
            text-align: center;
            width: 100%;
        }

        .link-btn {
            display: inline-block;
            margin-bottom: 25px;
            color: #C850C0;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            padding: 8px 16px;
            border-radius: 20px;
            background-color: #fff0f5;
            transition: all 0.3s ease;
        }

        .link-btn:hover {
            background-color: #C850C0;
            color: white;
            transform: translateY(-2px);
        }

        /* Form Styling */
        form {
            margin-bottom: 25px;
        }

        label {
            font-weight: 700;
            display: block;
            margin-bottom: 10px;
            color: #4158D0;
            font-size: 18px;
        }

        input[type="number"] {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 16px;
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            color: #333;
            transition: all 0.3s;
            box-sizing: border-box; 
            width: 100%;
        }

        input[type="number"]:focus {
            border-color: #C850C0;
            box-shadow: 0 0 10px rgba(200, 80, 192, 0.2);
            outline: none;
        }

        /* Colorful Gradient Button */
        input[type="submit"] {
            background: linear-gradient(45deg, #90e9f3, #ffa6f9);
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        input[type="submit"]:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(200, 80, 192, 0.4);
        }

        /* Playful PHP Output Styling */
        .result-box {
            background-color: #f8fafe;
            border: 3px dashed #C850C0;
            padding: 20px;
            text-align: left;
            border-radius: 16px;
            margin-top: 20px;
        }

        .result-box h2 {
            margin-top: 0;
            color: #a0aadf;
            font-size: 22px;
            font-weight: 900;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Alternating Colors for Math Rows */
        .math-row {
            font-size: 18px;
            font-weight: 700;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .math-row:nth-child(odd) {
            background-color: #fff0f5; /* Light pink background */
            color: #9c9a9b; /* Pink text */
        }

        .math-row:nth-child(even) {
            background-color: #eef2ff; /* Light blue background */
            color: #6881ff; /* Blue text */
        }
    </style>
</head>
<body>
    
    <div class="container">
        <?php
        // Removed the inline green color to match the gradient header style
        echo "<h1>W 1 - Prakasit Bamrungsuan BIT.2/3 No.33</h1>";
        ?>

        <a href="index.php" class="link-btn">ไปที่ Home</a>

        <form action="" method="GET">
            <label for="a1">เลขแม่สูตรคูณ</label>
            <input type="number" name="a1" id="a1" placeholder="กรอกตัวเลขที่นี่..." required>
            <input type="submit" value="คำนวณ">
        </form>

        <?php 
            if(isset($_GET["a1"]) && is_numeric($_GET["a1"])){

                $a1 = $_GET["a1"];
               
                echo "<div class='result-box'>";
                echo "<h2>สูตรคูณแม่ " . $a1 . "</h2>";
                
                $i = 1;

                while($i <= 12) {
                    // Wrapped the equation and answer in separate spans inside the flexbox row
                    echo "<div class='math-row'><span>" . $a1 . " x " . $i . "</span> <span>= " . ($a1 * $i) . "</span></div>";
                    $i++;
                }
                
                echo "</div>";
            }
        ?>
    </div>

</body> 
</html>