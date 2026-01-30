<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
</head>

<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="number" name="num1" placeholder="Number 1" required>
        <select name="operator" required>
            <option value="add">Add</option>
            <option value="subtract">Subtract</option>
            <option value="multiply">Multiply</option>
            <option value="divide">Divide</option>
        </select>
        <input type="number" name="num2" placeholder="Number 2" required>
        <button>Calculate</button>

        <?php
        //get input
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            //filter then assign to php variables
            $num1 = filter_input(INPUT_POST, "num1", FILTER_SANITIZE_NUMBER_FLOAT);
            $num2 = filter_input(INPUT_POST, "num2", FILTER_SANITIZE_NUMBER_FLOAT);
            $operator = htmlspecialchars($_POST["operator"]);

            // error handling
        
            $error = false;

            if (empty($num1) || empty($num2 || empty($operator))) {
                echo "<p class='calc-error'>Fill in all the Fields!</p>";
                $error = true;
            }

            if (!is_numeric($num1) || !is_numeric($num2)) {
                echo "<p class='calc-error'>Use numbers!</p>";
                $error = true;
            }

            //calculation
        
            if (!$error) {
                $output = 0; //need to initilize
                $output = match ($operator) {
                    "add" => $num1 + $num2,
                    "subtract" => $num1 - $num2,
                    "multiply" => $num1 * $num2,
                    "divide" => $num1 / $num2,
                    default => "<p class='calc-error'>Invalid Operation!</p>",
                };
            }

            echo "<p class='result'>Result is equal to $output</p>";
        }

        ?>
    </form>
</body>

</html>