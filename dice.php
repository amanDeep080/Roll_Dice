<?php
function rollDice() {
    return rand(1, 6);
}

$dice1 = rollDice();
$dice2 = rollDice();

function renderDots($value) {
    $dotPatterns = [
        1 => [[50, 50]],
        2 => [[20, 20], [80, 80]],
        3 => [[20, 20], [50, 50], [80, 80]],
        4 => [[20, 20], [20, 80], [80, 20], [80, 80]],
        5 => [[20, 20], [20, 80], [50, 50], [80, 20], [80, 80]],
        6 => [[20, 20], [20, 50], [20, 80], [80, 20], [80, 50], [80, 80]]
    ];
    $dots = '';
    foreach ($dotPatterns[$value] as $dot) {
        $dots .= "<div class='dot' style='top: {$dot[0]}%; left: {$dot[1]}%;'></div>";
    }
    return $dots;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dice Roll</title>
    <style>
        body {
            text-align: center;
            font-family: Arial, sans-serif;
            margin-top: 50px;
            color:red;
        }
        .dice {
            display: inline-block;
            width: 100px;
            height: 100px;
            position: relative;
            border: 2px solid black;
            border-radius: 10px;
            background-color: orange;
            margin: 10px;
        }
        .dot {
            width: 20px;
            height: 20px;
            background-color: aqua;
            border-radius: 50%;
            position: absolute;
            transform: translate(-50%, -50%);
        }
    </style>
</head>
<body>
    <h1>Roll the Dice</h1>
    <div class="dice">
        <?php echo renderDots($dice1); ?>
    </div>
    <div class="dice">
        <?php echo renderDots($dice2); ?>
    </div>
    <br>
    <button onclick="window.location.reload();">Roll Again</button>
</body>
</html>
