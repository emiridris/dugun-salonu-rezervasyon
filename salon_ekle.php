<?php
require_once 'baglanti.php';
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction();
        
        // 1. Salon Ekle
        $stmt = $pdo->prepare("INSERT INTO Salon (salon_adi, kapasite, adres, kiralama_ucreti, durum) VALUES (:ad, :kap, :adres, :ucret, 'aktif') RETURNING salon_id");
        $stmt->execute([
            ':ad' => $_POST['salon_adi'], ':kap' => $_POST['kapasite'],
            ':adres' => $_POST['adres'], ':ucret' => $_POST['kiralama_ucreti']
        ]);
        $salon_id = $stmt->fetchColumn();

        // 2. Dönem Ekle
        $stmt2 = $pdo->prepare("INSERT INTO Donem (salon_id, donem_adi, baslangic_saati, bitis_saati) VALUES (:sid, :dadi, :bas, :bit)");
        $stmt2->execute([
            ':sid' => $salon_id, ':dadi' => $_POST['donem_adi'],
            ':bas' => $_POST['baslangic_saati'], ':bit' => $_POST['bitis_saati']
        ]);

        $pdo->commit();
        $mesaj = "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Salon ve Dönemi başarıyla eklendi!</div>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $mesaj = "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> Hata: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Yeni Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>body { background-color: #f4f6f9; } .card { border-radius: 15px; border: none; }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h3 class="mb-4"><i class="bi bi-building-add text-primary"></i> Yeni Salon ve Dönem Ekle</h3>
                    <?= $mesaj ?>
                    <form method="POST">
                        <h5 class="text-muted border-bottom pb-2">Salon Bilgileri</h5>
                        <div class="row mt-3">
                            <div class="col-md-6 mb-3"><label>Salon Adı</label><input type="text" name="salon_adi" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Kapasite</label><input type="number" name="kapasite" class="form-control" required></div>
                            <div class="col-md-12 mb-3"><label>Adres</label><input type="text" name="adres" class="form-control"></div>
                            <div class="col-md-6 mb-3"><label>Kiralama Ücreti (TL)</label><input type="number" step="0.01" name="kiralama_ucreti" class="form-control" required></div>
                        </div>

                        <h5 class="text-muted border-bottom pb-2 mt-3">Dönem Bilgileri</h5>
                        <div class="row mt-3">
                            <div class="col-md-4 mb-3"><label>Dönem Adı</label><input type="text" name="donem_adi" class="form-control" placeholder="Örn: Akşam Yemeği" required></div>
                            <div class="col-md-4 mb-3"><label>Başlangıç Saati</label><input type="time" name="baslangic_saati" class="form-control" required></div>
                            <div class="col-md-4 mb-3"><label>Bitiş Saati</label><input type="time" name="bitis_saati" class="form-control" required></div>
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