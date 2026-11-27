<?php
session_start();
require_once "baglan.php";

// Çıkış işlemi
if (isset($_GET["cikis"])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$hata = "";

// Giriş formu gönderildiyse
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["giris"])) {
    $email = trim($_POST["email"] ?? "");
    $sifre = $_POST["sifre"] ?? "";

    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE email = :email AND sifre = :sifre LIMIT 1");
    $sorgu->execute([
        "email" => $email,
        "sifre" => $sifre
    ]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici) {
        $_SESSION["kullanici_id"] = $kullanici["id"];
        $_SESSION["ad_soyad"] = $kullanici["ad_soyad"];
        $_SESSION["rol"] = $kullanici["rol"];
        header("Location: index.php");
        exit;
    } else {
        $hata = "E-posta veya şifre hatalı.";
    }
}

// Giriş yapmış kullanıcı varsa talepleri çek
$talepler = [];
if (isset($_SESSION["kullanici_id"])) {
    if ($_SESSION["rol"] === "teknisyen") {
        $sql = "SELECT t.*, k.ad_soyad AS talep_eden 
                FROM talepler t 
                JOIN kullanicilar k ON t.kullanici_id = k.id 
                ORDER BY t.olusturma_tarihi DESC";
        $stmt = $db->query($sql);
        $talepler = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $sql = "SELECT t.*, k.ad_soyad AS talep_eden 
                FROM talepler t 
                JOIN kullanicilar k ON t.kullanici_id = k.id 
                WHERE t.kullanici_id = :kid 
                ORDER BY t.olusturma_tarihi DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute(["kid" => $_SESSION["kullanici_id"]]);
        $talepler = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Destek ve Arıza Takip Sistemi</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #222; }
        .kutu { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .ust-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 12px; }
        .btn { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #1d4ed8; }
        .btn-gri { background: #64748b; }
        .btn-gri:hover { background: #475569; }
        input, select, textarea { width: 100%; padding: 8px; margin: 6px 0 14px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f8fafc; }
        .hata { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
        .form-kutu { max-width: 400px; margin: 40px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    </style>
</head>
<body>

<?php if (!isset($_SESSION["kullanici_id"])): ?>
    <div class="form-kutu">
        <h2>Sisteme Giriş</h2>
        <?php if ($hata !== ""): ?>
            <div class="hata"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>E-posta</label>
            <input type="email" name="email" required placeholder="ornek@kurum.com">

            <label>Şifre</label>
            <input type="password" name="sifre" required placeholder="••••">

            <button type="submit" name="giris" class="btn" style="width:100%;">Giriş Yap</button>
        </form>
        <p style="font-size:13px; color:#555; margin-top:16px;">
            <strong>Test Hesapları:</strong><br>
            Teknisyen: <code>zeynep@kurum.com</code> / Şifre: <code>1234</code><br>
            Kullanıcı: <code>ahmet@kurum.com</code> / Şifre: <code>1234</code>
        </p>
    </div>
<?php else: ?>
    <div class="kutu">
        <div class="ust-bar">
            <div>
                <strong><?= htmlspecialchars($_SESSION["ad_soyad"]) ?></strong>
                <span>(<?= htmlspecialchars($_SESSION["rol"]) ?>)</span>
            </div>
            <div>
                <a href="talep_ekle.php" class="btn">+ Yeni Arıza Kaydı</a>
                <a href="index.php?cikis=1" class="btn btn-gri">Çıkış Yap</a>
            </div>
        </div>

        <h2>Arıza Talepleri</h2>

        <?php if (count($talepler) === 0): ?>
            <p>Henüz kayıtlı arıza talebi bulunmuyor. Sağ üstteki <strong>+ Yeni Arıza Kaydı</strong> butonuyla ilk kaydı ekleyebilirsin.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Başlık</th>
                        <th>Kategori</th>
                        <th>Öncelik</th>
                        <th>Durum</th>
                        <th>Talep Eden</th>
                        <th>Teknisyen Notu</th>
                        <?php if ($_SESSION["rol"] === "teknisyen"): ?>
                            <th>İşlem</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($talepler as $t): ?>
                        <tr>
                            <td><?= (int)$t["id"] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($t["baslik"]) ?></strong><br>
                                <small><?= nl2br(htmlspecialchars($t["aciklama"])) ?></small>
                            </td>
                            <td><?= htmlspecialchars($t["kategori"]) ?></td>
                            <td><?= htmlspecialchars($t["oncelik"]) ?></td>
                            <td><?= htmlspecialchars($t["durum"]) ?></td>
                            <td><?= htmlspecialchars($t["talep_eden"]) ?></td>
                            <td><?= htmlspecialchars($t["teknisyen_notu"] ?? "-") ?></td>
                            <?php if ($_SESSION["rol"] === "teknisyen"): ?>
                                <td>
                                    <a href="durum_guncelle.php?id=<?= (int)$t["id"] ?>" class="btn">Düzenle</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>