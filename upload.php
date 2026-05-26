<!DOCTYPE html>
<html>
<head>
    <title>Upload Image</title>

    <style>
        body{
            font-family: Arial;
        }

        .container{
            width: 500px;
            margin: 50px auto;
            border: 1px solid #ccc;
            padding: 20px;
            text-align: center;
        }

        img{
            width: 300px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Upload Image</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="file" name="image" required>

        <br><br>

        <button type="submit" name="upload">
            Upload
        </button>

    </form>

    <?php

        if(isset($_POST['upload'])){

            $fileName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];

            $uploadPath = "uploads/" . $fileName;

            move_uploaded_file($tmpName, $uploadPath);

            echo "<h3>Uploaded Image:</h3>";

            echo "<img src='$uploadPath'>";
        }

    ?>

</div>

</body>
</html>