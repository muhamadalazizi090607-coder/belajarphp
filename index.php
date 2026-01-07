<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h1>Kalkulator Sederhana</h1>
    <form method="post" action="">
        <input type="number" name="num1" placeholder="Angka pertama" required>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="number" name="num2" placeholder="Angka kedua" required>
        <input type="submit" name="calculate" value="Hitung">
    </form>

    <?php
    if (isset($_POST['calculate'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];
        $result = 0;

        switch ($operator) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 != 0) {
                    $result = $num1 / $num2;
                } else {
                    echo "<p>Error: Pembagian dengan nol tidak diperbolehkan.</p>";
                    exit;
                }
                break;
            default:
                echo "<p>Error: Operator tidak valid.</p>";
                exit;
        }

        echo "<p>Hasil: $num1 $operator $num2 = $result</p>";
    }
    ?>
</body>
</html>