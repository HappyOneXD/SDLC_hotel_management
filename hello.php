<html lang="eng">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linear Equation Solver</title>
</head>
<body>
    <h1>Giải Phương Trình ax + b = 0</h1>
    
    <form method="POST">
        <label for="a">Nhập a: </label>
        <input type="number" name="a" id="a" step="any" required>
        <br><br>
        
        <label for="b">Nhập b: </label>
        <input type="number" name="b" id="b" step="any" required>
        <br><br>
        
        <button type="submit">Giải</button>
    </form>

    <?php
    if (isset($_POST["a"]) && isset($_POST["b"])) {
        $a = $_POST["a"];
        $b = $_POST["b"];

        if ($a == 0) {
            if ($b == 0) {
                echo "<strong>Phương trình có vô số nghiệm</strong></p>";
            } else {
                echo "<strong>Phương trình vô nghiệm</strong></p>";
            }
        } else {
            $x = -$b / $a;
            echo "<strong>Nghiệm của phương trình: x = " . number_format($x, 2) . "</strong></p>";
        }
    }
    ?>

    <h1>Check tuổi 1 người</h1>
    <form method="POST">
        <label for="age">Nhập tuổi: </label>
        <input type="number" name="age" id="age" required>
        <br><br>
        <button type="submit">Kiểm tra</button>
    </form>

    <?php
    if (isset($_POST["age"])) {
        $age = $_POST["age"];
    }
    if ($age < 0) {
        echo "<strong>Tuổi không hợp lệ</strong>";
    } elseif ($age < 18) {
        echo "<strong>Chưa đủ tuổi để bỏ phiếu</strong>";
    } else {
        echo "<strong>Đã đủ tuổi để bỏ phiếu</strong>";
    }
    ?>

    <?php
    if (isset($_POST["age"])) {
        $age = $_POST["age"];
        if ($age < 0) {
            echo "<strong>Tuổi không hợp lệ</strong>";
        } elseif ($age < 18) {
            echo "<strong>Người này chưa đủ tuổi trưởng thành</strong>";
        } else {
            echo "<strong>Người này đã đủ tuổi trưởng thành</strong>";
        }
    }
    ?>
</body>
</html>
