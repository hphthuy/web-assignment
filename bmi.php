<!DOCTYPE html>
<html>
<head>
    <title>BMI Calculator</title>
    <style>
        body{
            font-family: Arial;
        }

        .container{
            width: 300px;
            margin: 50px auto;
            border: 1px solid #ccc;
            padding: 20px;
            text-align: center;
        }

        input{
            width: 80%;
            padding: 10px;
            margin: 10px 0;
        }

        button{
            padding: 10px 20px;
        }

        h2{
            color: blue;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>BMI Calculator</h2>

    <form method="POST">
        <input type="number" name="weight" placeholder="Weight (kg)" required>

        <input type="number" name="height" placeholder="Height (cm)" required>

        <br>

        <button type="submit" name="calculate">
            Calculate BMI
        </button>
    </form>

    <?php
        if(isset($_POST['calculate'])){

            $weight = $_POST['weight'];
            $height = $_POST['height'] / 100;

            $bmi = $weight / ($height * $height);

            echo "<h3>BMI: " . round($bmi,2) . "</h3>";

            if($bmi < 18.5){
                echo "Underweight";
            }
            elseif($bmi < 25){
                echo "Normal";
            }
            elseif($bmi < 30){
                echo "Overweight";
            }
            else{
                echo "Obese";
            }
        }
    ?>
</div>

</body>
</html>