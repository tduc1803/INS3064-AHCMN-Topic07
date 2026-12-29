<?php
$phim = ['Mưa', 'Nắng'];
$thongBao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $moi = trim($_POST['ten'] ?? '');

    if ($moi !== '') {
        $phim[] = $moi;
    } else {
        $thongBao = 'Hãy nhập tên phim.';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CineClub - Thêm phim</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #172033;
            margin: 0;
            padding: 60px 20px;
        }

        .container {
            background: white;
            max-width: 650px;
            margin: auto;
            padding: 40px;
            border-radius: 18px;
        }
        h1 {
            color: #d49b25;
            text-align: center;
        }
        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button {
            background: #d49b25;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background: #b98216;
        }
        .thongbao {
            color: #d9534f;
            margin-top: 15px;
        }
        li {
            background: #f3f5f8;
            padding: 15px;
            margin: 12px 0;
            border-radius: 10px;
        }
        .footer {
            text-align: center;
            color: #999;
            margin-top: 30px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">

        <h1>CineClub</h1>
        <p class="subtitle">Thêm phim yêu thích của bạn</p>

        <form method="post">
            <label for="ten">Tên phim</label>
            <input id="ten" name="ten" placeholder="Nhập tên phim...">

            <button type="submit">Thêm phim</button>
        </form>

        <?php if ($thongBao !== '') { ?>
            <p class="thongbao">
                <?= htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php } ?>

        <h3>Danh sách phim</h3>

        <ul>
            <?php foreach ($phim as $ten) { ?>
                <li>
                    <?= htmlspecialchars($ten, ENT_QUOTES, 'UTF-8') ?>
                </li>
            <?php } ?>
        </ul>

        <div class="footer">Welcome to CineClub</div>

    </div>
</body>
</html>