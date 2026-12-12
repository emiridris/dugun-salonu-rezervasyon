<?php
require_once 'baglanti.php';
$mesaj = "";

$musteriler = $pdo->query("SELECT musteri_id, ad, soyad FROM Musteri")->fetchAll(PDO::FETCH_ASSOC);
$salonlar = $pdo->query("SELECT salon_id, salon_adi FROM Salon WHERE durum = 'aktif'")->fetchAll(PDO::FETCH_ASSOC);
$donemler = $pdo->query("SELECT donem_id, donem_adi, salon_id FROM Donem")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "SELECT sp_rezervasyon_olustur(:musteri_id, :salon_id, :donem_id, :tarih, :davetli, :tutar, :kapora)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':musteri_id' => $_POST['musteri_id'], ':salon_id' => $_POST['salon_id'],
            ':donem_id' => $_POST['donem_id'], ':tarih' => $_POST['etkinlik_tarihi'],
            ':davetli' => $_POST['davetli_sayisi'], ':tutar' => $_POST['toplam_tutar'], ':kapora' => $_POST['kapora']
        ]);
        
        // Trigger Mesajı Kontrolü
        $trigger_mesaji = ($_POST['kapora'] > 0) ? "<br><small class='text-success'>Not: Kapora girildiği için sistem otomatik olarak 'Onaylandı' durumuna geçirdi.</small>" : "";
        $mesaj = "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Rezervasyon başarıyla eklendi! $trigger_mesaji</div>";
    } catch (PDOException $e) {
        $mesaj = "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> Hata: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Yeni Rezervasyon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>body { background-color: #f4f6f9; } .card { border-radius: 15px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4">
                    <h3 class="mb-4"><i class="bi bi-calendar-plus text-primary"></i> Yeni Rezervasyon Ekle</h3>
                    <?= $mesaj ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Müşteri</label>
                                <select name="musteri_id" class="form-select" required>
                                    <?php foreach($musteriler as $m): ?>
                                        <option value="<?= $m['musteri_id'] ?>"><?= $m['ad'] . ' ' . $m['soyad'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Salon</label>
                                <select name="salon_id" class="form-select" required>
                                    <?php foreach($salonlar as $s): ?>
                                        <option value="<?= $s['salon_id'] ?>"><?= $s['salon_adi'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Dönem</label>
                                <select name="donem_id" class="form-select" required>
                                    <?php foreach($donemler as $d): ?>
                                        <option value="<?= $d['donem_id'] ?>"><?= $d['donem_adi'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tarih</label>
                                <input type="date" name="etkinlik_tarihi" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Davetli Sayısı</label>
                                <input type="number" name="davetli_sayisi" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Toplam Tutar (TL)</label>
                                <input type="number" step="0.01" name="toplam_tutar" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Kapora (TL)</label>
                                <input type="number" step="0.01" name="kapora" class="form-control" required>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-success px-4"><i class="bi bi-save"></i> Kaydet</button>
                        <a href="index.php" class="btn btn-secondary px-4"><i class="bi bi-arrow-left"></i> Geri Dön</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>