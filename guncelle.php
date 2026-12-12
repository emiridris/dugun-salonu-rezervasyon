<?php
require_once 'baglanti.php';
$mesaj = "";

if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $stmt = $pdo->prepare("UPDATE Rezervasyon SET etkinlik_tarihi = :tarih, davetli_sayisi = :davetli, toplam_tutar = :tutar, kapora = :kapora WHERE rezervasyon_id = :id");
        $stmt->execute([
            ':tarih' => $_POST['etkinlik_tarihi'], ':davetli' => $_POST['davetli_sayisi'],
            ':tutar' => $_POST['toplam_tutar'], ':kapora' => $_POST['kapora'], ':id' => $id
        ]);
        $mesaj = "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Başarıyla güncellendi!</div>";
    } catch (PDOException $e) {
        $mesaj = "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> Hata: " . $e->getMessage() . "</div>";
    }
}

$stmt = $pdo->prepare("SELECT * FROM Rezervasyon WHERE rezervasyon_id = :id");
$stmt->execute([':id' => $id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Rezervasyon Güncelle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>body { background-color: #f4f6f9; } .card { border-radius: 15px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4">
                    <h3 class="mb-4"><i class="bi bi-pencil-square text-primary"></i> Rezervasyon Güncelle (#<?= $id ?>)</h3>
                    <?= $mesaj ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tarih</label>
                                <input type="date" name="etkinlik_tarihi" class="form-control" value="<?= $r['etkinlik_tarihi'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Davetli Sayısı</label>
                                <input type="number" name="davetli_sayisi" class="form-control" value="<?= $r['davetli_sayisi'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Toplam Tutar (TL)</label>
                                <input type="number" step="0.01" name="toplam_tutar" class="form-control" value="<?= $r['toplam_tutar'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kapora (TL)</label>
                                <input type="number" step="0.01" name="kapora" class="form-control" value="<?= $r['kapora'] ?>" required>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-arrow-repeat"></i> Güncelle</button>
                        <a href="index.php" class="btn btn-secondary px-4"><i class="bi bi-arrow-left"></i> Geri Dön</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>