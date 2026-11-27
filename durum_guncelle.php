<?php
session_start();
require_once "baglan.php";

// Giriş yapılmamışsa veya teknisyen değilse ana sayfaya yönlendir
if (!isset($_SESSION["kullanici_id"]) || $_SESSION["rol"] !== "teknisyen") {
    header("Location: index.php");
    exit;
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Mevcut talebi çek
$sorgu = $db->prepare("SELECT t.*, k.ad_soyad AS talep_eden 
                       FROM talepler t 
                       JOIN kullanicilar k ON t.kullanici_id = k.id 
                       WHERE t.id = :id LIMIT 1");
$sorgu->execute(["id" => $id]);
$talep = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$talep) {
    header("Location: index.php");
    exit;
}

$hata = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $durum = $_POST["durum"] ?? "Beklemede";
    $teknisyen_notu = trim($_POST["teknisyen_notu"] ?? "");
    $gecerli_durumlar = ["Beklemede", "İşlemde", "Çözüldü"];

    if (!in_array($durum, $gecerli_durumlar, true)) {
        $hata = "Geçersiz durum seçimi.";
    } else {
        $guncelle = $db->prepare("UPDATE talepler 
                                  SET durum = :durum, teknisyen_notu = :notu 
                                  WHERE id = :id");
        $guncelle->execute([
            "durum" => $durum,
            "notu" => $teknisyen_notu !== "" ? $teknisyen_notu : null,
            "id" => $id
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
    <title>Talep Durumu Güncelle</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #222; }
        .kutu { max-width: 600px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .ust-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 12px; }
        .bilgi { background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        label { display: block; font-weight: bold; margin-top: 10px; font-size: 14px; }
        select, textarea { width: 100%; padding: 8px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; font-family: Arial, sans-serif; }
        textarea { min-height: 100px; resize: vertical; }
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
            <h2 style="margin:0;">Talep Güncelle (#<?= (int)$talep["id"] ?>)</h2>
            <a href="index.php" class="btn btn-gri" style="margin-top:0;">Geri Dön</a>
        </div>

        <div class="bilgi">
            <strong>Başlık:</strong> <?= htmlspecialchars($talep["baslik"]) ?><br>
            <strong>Talep Eden:</strong> <?= htmlspecialchars($talep["talep_eden"]) ?> (<?= htmlspecialchars($talep["kategori"]) ?> / <?= htmlspecialchars($talep["oncelik"]) ?>)<br>
            <strong>Açıklama:</strong> <?= nl2br(htmlspecialchars($talep["aciklama"])) ?>
        </div>

        <?php if ($hata !== ""): ?>
            <div class="hata"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Durum</label>
            <select name="durum">
                <?php foreach (["Beklemede", "İşlemde", "Çözüldü"] as $d): ?>
                    <option value="<?= $d ?>" <?= $talep["durum"] === $d ? "selected" : "" ?>><?= $d ?></option>
                <?php endforeach; ?>
            </select>

            <label>Teknisyen Notu</label>
            <textarea name="teknisyen_notu" placeholder="Yapılan işlemi veya çözümü yaz..."><?= htmlspecialchars($talep["teknisyen_notu"] ?? "") ?></textarea>

            <button type="submit" class="btn">Güncelle</button>
        </form>
    </div>
</body>
</html>