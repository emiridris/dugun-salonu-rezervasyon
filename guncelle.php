<?php
require_once 'baglanti.php';
$mesaj = "";

if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['odeme_ekle'])) {
    try {
        // Fonksiyon kullanımı: sp_odeme_ekle
        $stmt = $pdo->prepare("SELECT sp_odeme_ekle(:rez_id, :tutar, 'nakit')");
        $stmt->execute([':rez_id' => $id, ':tutar' => $_POST['tutar']]);
        $mesaj = "<div class='alert alert-success'>Ödeme başarıyla eklendi!</div>";
    } catch (PDOException $e) {
        $mesaj = "<div class='alert alert-danger'>" . $e->getMessage() . "</div>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['iptal_et'])) {
    try {
        // Fonksiyon kullanımı: sp_rezervasyon_iptal
        $stmt = $pdo->prepare("SELECT sp_rezervasyon_iptal(:id, 'Kullanıcı iptali')");
        $stmt->execute([':id' => $id]);
        $mesaj = "<div class='alert alert-warning'>Rezervasyon iptal edildi!</div>";
    } catch (PDOException $e) {
        $mesaj = "<div class='alert alert-danger'>" . $e->getMessage() . "</div>";
    }
}

$stmt = $pdo->prepare("SELECT * FROM Rezervasyon WHERE rezervasyon_id = :id");
$stmt->execute([':id' => $id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Rezervasyon İşlemleri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card p-4">
            <h3>Rezervasyon İşlemleri (#<?= $id ?>)</h3>
            <p>Mevcut Durum: <strong><?= $r['durum'] ?></strong></p>
            <?= $mesaj ?>
            <form method="POST" class="mb-3">
                <h5>Ödeme Ekle (Saklı Yordam)</h5>
                <input type="number" name="tutar" placeholder="Tutar" required>
                <button type="submit" name="odeme_ekle" class="btn btn-success">Ödeme Yap</button>
            </form>
            <form method="POST">
                <h5>Rezervasyonu İptal Et (Saklı Yordam)</h5>
                <button type="submit" name="iptal_et" class="btn btn-danger">İptal Et</button>
            </form>
            <hr>
            <a href="index.php" class="btn btn-secondary">Geri Dön</a>
        </div>
    </div>
</body>
</html>