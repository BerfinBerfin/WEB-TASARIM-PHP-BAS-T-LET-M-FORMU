<?php
// Form verilerini al ve onay durumunu belirle
$gosterOnay = false;
$ad = $email = $mesaj = $hashtag = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ad = htmlspecialchars($_POST["ad"]);
    $email = htmlspecialchars($_POST["email"]);
    $mesaj = htmlspecialchars($_POST["mesaj"]);
    $hashtag = htmlspecialchars($_POST["hashtag"]);
    $gosterOnay = true;

    // İsteğe bağlı: E-posta gönderme
    /*
    $to = "ornek@site.com"; // Alıcı e-posta
    $subject = "İletişim Formu Mesajı";
    $body = "Ad: $ad\nE-posta: $email\nMesaj: $mesaj\nHashtag: $hashtag";
    $headers = "From: $email";

    mail($to, $subject, $body, $headers);
    */
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim Formu</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 50px 20px;
        }
        .form-container {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        input, textarea {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        input:focus, textarea:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #45a049;
        }
        .onay {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .onay ul {
            list-style-type: none;
            padding-left: 0;
        }
        .onay li {
            text-align: left;
            margin: 5px 0;
        }
        .yeniform {
            text-align: center;
            margin-top: 15px;
            display: inline-block;
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
        .yeniform:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>İletişim Formu</h1>

        <?php if ($gosterOnay): ?>
            <div class="onay">
                <p>✅ Teşekkürler, mesajınız alındı!</p>
                <ul>
                    <li><b>Ad:</b> <?= $ad ?></li>
                    <li><b>E-posta:</b> <?= $email ?></li>
                    <li><b>Mesaj:</b> <?= $mesaj ?></li>
                    <li><b>Hashtag:</b> <?= $hashtag ?></li>
                </ul>
                <a href="<?= $_SERVER['PHP_SELF'] ?>" class="yeniform">Yeni Mesaj Gönder</a>
            </div>
        <?php else: ?>
            <form method="post">
                <input type="text" name="ad" placeholder="Adınız" required value="<?= $ad ?>">
                <input type="email" name="email" placeholder="E-posta" required value="<?= $email ?>">
                <textarea name="mesaj" rows="5" placeholder="Mesajınız" required><?= $mesaj ?></textarea>
                <input type="text" name="hashtag" placeholder="#Hashtag" value="<?= $hashtag ?>">
                <button type="submit">Gönder</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
