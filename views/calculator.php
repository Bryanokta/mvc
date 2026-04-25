<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator MVC</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .kalkulator {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
            width: 350px;
        }

        h2 {
            color: #333;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 24px;
            text-align: center;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        input[type="number"] {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }

        input[type="number"]:focus,
        select:focus {
            border-color: #007bff;
        }

        select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 18px;
            background-color: #f9f9f9;
            cursor: pointer;
            outline: none;
        }

        .input-full {
            width: 100%;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f4fd;
            border: 1px solid #bce0fd;
            border-radius: 6px;
            font-size: 20px;
            color: #0056b3;
            font-weight: bold;
            text-align: center;
            word-break: break-all;
        }
    </style>
</head>

<body>

    <div class="kalkulator">
        <h2>Kalkulator PHP</h2>

        <form method="POST" action="">
            <div class="form-row">
                <input type="number" name="angka1" placeholder="Angka pertama" step="any" value="<?php echo isset($_POST['angka1']) ? $_POST['angka1'] : ''; ?>" required>

                <select name="operasi">
                    <option value="tambah" <?php echo (isset($_POST['operasi']) && $_POST['operasi'] == 'tambah') ? 'selected' : ''; ?>>+</option>
                    <option value="kurang" <?php echo (isset($_POST['operasi']) && $_POST['operasi'] == 'kurang') ? 'selected' : ''; ?>>-</option>
                    <option value="kali" <?php echo (isset($_POST['operasi']) && $_POST['operasi'] == 'kali') ? 'selected' : ''; ?>>x</option>
                    <option value="bagi" <?php echo (isset($_POST['operasi']) && $_POST['operasi'] == 'bagi') ? 'selected' : ''; ?>>/</option>
                </select>
            </div>

            <input type="number" name="angka2" class="input-full" placeholder="Angka kedua" step="any" value="<?php echo isset($_POST['angka2']) ? $_POST['angka2'] : ''; ?>" required>

            <button type="submit">Hitung</button>
        </form>

        <?php if ($hasil !== null): ?>
            <div class="hasil">
                Hasil: <?php echo $hasil; ?>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>