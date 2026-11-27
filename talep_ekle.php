<?php
session_start();
require_once "baglan.php";

// Giriş yapılmamışsa ana sayfaya yönlendir
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: index.php");
    exit;
}

$hata = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $baslik = trim($_POST["baslik"] ?? "");
    $kategori = $_POST["kategori"] ?? "Donanım";
    $oncelik = $_POST["oncelik"] ?? "Orta";
    $aciklama = trim($_POST["aciklama"] ?? "");

    $gecerli_kategoriler = ["Donanım", "Ağ", "Yazılım"];
    $gecerli_oncelikler = ["Düşük", "Orta", "Acil"];

    if ($baslik === "" || $aciklama === "") {
        $hata = "Başlık ve açıklama alanları boş bırakılamaz.";
    } elseif (!in_array($kategori, $gecerli_kategoriler, true) || !in_array($oncelik, $gecerli_oncelikler, true)) {
        $hata = "Geçersiz kategori veya öncelik seçimi.";
    } else {
        $sql = "INSERT INTO talepler (kullanici_id, baslik, kategori, oncelik, aciklama) 
                VALUES (:kid, :baslik, :kategori, :oncelik, :aciklama)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            "kid" => $_SESSION["kullanici_id"],
            "baslik" => $baslik,
            "kategori" => $kategori,
            "oncelik" => $oncelik,
            "aciklama" => $aciklama
        ]);

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Arıza Kaydı</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #222; }
        .kutu { max-width: 600px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .ust-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 12px; }
        label { display: block; font-weight: bold; margin-top: 10px; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; font-family: Arial, sans-serif; }
        textarea { min-height: 110px; resize: vertical; }
        .btn { display: inline-block; padding: 9px 16px; background: #2563eb; color: #fff; text-decoration: none; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; margin-top: 14px; }
        .btn:hover { background: #1d4ed8; }
        .btn-gri { background: #64748b; }
        .btn-gri:hover { background: #475569; }
        .hata { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="kutu">
        <div class="ust-bar">
            <h2 style="margin:0;">Yeni Arıza Kaydı</h2>
            <a href="index.php" class="btn btn-gri" style="margin-top:0;">Geri Dön</a>
        </div>

        <?php if ($hata !== ""): ?>
            <div class="hata"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Arıza Başlığı</label>
            <input type="text" name="baslik" required placeholder="Örn: Laboratuvar PC açılmıyor">

            <label>Kategori</label>
            <select name="kategori">
                <option value="Donanım">Donanım</option>
                <option value="Ağ">Ağ</option>
                <option value="Yazılım">Yazılım</option>
            </select>

            <label>Öncelik</label>
            <select name="oncelik">
                <option value="Düşük">Düşük</option>
                <option value="Orta" selected>Orta</option>
                <option value="Acil">Acil</option>
            </select>

            <label>Açıklama</label>
            <textarea name="aciklama" required placeholder="Sorunu ve yapılan kontrolleri kısaca yaz..."></textarea>

            <button type="submit" class="btn">Kaydı Gönder</button>
        </form>
    </div>
</body>
</html>