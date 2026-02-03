<!DOCTYPE html>
<html>
<head>
    <title>Pretty Circle Calculator</title>
    <style>
        body {
            font-family: "Comic Sans MS", "Poppins", cursive;
            background: linear-gradient(135deg, #ffd6e8, #ffeef6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #fff0f6;
            padding: 25px 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(255, 105, 180, 0.3);
            width: 380px;
        }

        h2 {
            color: 784b84
            margin-bottom: 15px;
        }

        p {
            font-size: 18px;
            color: 
            background: white
            padding: 10px;
            border-radius: 12px;
            margin: 10px 0;
        }

        .heart {
            font-size: 30px;
            color: purple
        }
    </style>
</head>
<body>

<div class="card">
    <div class="heart">♡ ♡ ♡</div>
    <h2>Circle Calculator</h2>
    <?php
// Define constant for PI
define("PI", pi());

// Declare the area variable FIRST
$area = 78.5; // you can change this value

// Compute the radius
$radius = sqrt($area / PI);

// Round the radius
$roundedRadius = round($radius, 2);
?>


    <p><strong>Area:</strong> <?php echo $area; ?></p>
    <p><strong>Radius:</strong> <?php echo $roundedRadius; ?></p>

    <div class="heart">♡ ♡ ♡</div>
</div>

</body>
</html>