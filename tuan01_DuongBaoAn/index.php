<?php
$tenHeThong = "CineClub";
$tenSinhVien = "Dương Bảo An";
$monHoc = "INS3064";

define("PHIEN_BAN", "1.0");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>CineClub</title>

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
            text-align: center;
        }

        h1 {
            color: #d49b25;
            font-size: 42px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .info {
            background: #f3f5f8;
            padding: 15px;
            margin: 12px 0;
            border-radius: 10px;
            text-align: left;
        }

        .info p {
            margin: 5px;
            color: #333;
        }

        .footer {
            color: #999;
            margin-top: 30px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1><?php echo $tenHeThong; ?></h1>

        <p class="subtitle">
            Thế giới phim ảnh của bạn
        </p>

        <div class="info">
            <p>Sinh viên: <strong><?php echo $tenSinhVien; ?></strong></p>
        </div>

        <div class="info">
            <p>Môn học: <strong><?php echo $monHoc; ?></strong></p>
        </div>

        <div class="info">
            <p>Phiên bản: <strong><?php echo PHIEN_BAN; ?></strong></p>
        </div>

        <div class="footer">
            Welcome to CineClub
        </div>

    </div>

</body>
</html>
