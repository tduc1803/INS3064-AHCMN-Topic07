<?php
session_start();

$phim = ['Mưa', 'Nắng'];

if (!isset($_SESSION['da_doc'])) {
    $_SESSION['da_doc'] = [];
}

if (isset($_POST['doc'])) {
    $ten = $_POST['doc'];

    if (in_array($ten, $_SESSION['da_doc'])) {
        $_SESSION['da_doc'] = array_diff($_SESSION['da_doc'], [$ten]);
    } else {
        $_SESSION['da_doc'][] = $ten;
    }
}

$soDaDoc = count($_SESSION['da_doc']);
$tongPhim = count($phim);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>CineClub - Đọc phim</title>
    <style>
        body {
            font-family: Arial;
            background: #172033;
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

        .phim {
            background: #f3f5f8;
            padding: 15px;
            margin: 12px 0;
            border-radius: 10px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>CineClub</h1>
    <h3>Tiến độ đọc phim: <?= $soDaDoc ?>/<?= $tongPhim ?></h3>

    <?php foreach ($phim as $ten) { ?>
        <div class="phim">
            <strong><?= htmlspecialchars($ten) ?></strong>

            <?php if (in_array($ten, $_SESSION['da_doc'])) { ?>
                <p>Đã đọc</p>
            <?php } ?>

            <form method="post">
                <button type="submit" name="doc"
                    value="<?= htmlspecialchars($ten) ?>">
                    <?= in_array($ten, $_SESSION['da_doc'])
                        ? 'Đọc lại' : 'Đọc phim' ?>
                </button>
            </form>
        </div>
    <?php } ?>

</div>
</body>
</html>