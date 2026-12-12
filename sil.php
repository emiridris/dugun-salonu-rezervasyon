<?php
require_once 'baglanti.php';

if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Rezervasyon WHERE rezervasyon_id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $hata = $e->getMessage();
        // Hata mesajı çok uzun olabilir, sadece Trigger'dan gelen kısmı alalım
        if (strpos($hata, 'Onaylanmış') !== false) {
            $gosterilecek_mesaj = "Hata: Onaylanmış veya tamamlanmış rezervasyon silinemez! Lütfen iptal etmeyi deneyin.";
        } else {
            $gosterilecek_mesaj = "Silme işlemi sırasında bir hata oluştu: " . $hata;
        }
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Silme Hatası</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>body { background-color: #f4f6f9; } .card { border-radius: 15px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card p-5">
                    <i class="bi bi-shield-x text-danger display-1"></i>
                    <h3 class="mt-3 text-danger">İşlem Engellendi!</h3>
                    <p class="fs-5 mt-3"><?= $gosterilecek_mesaj ?></p>
                    <a href="index.php" class="btn btn-primary mt-3"><i class="bi bi-arrow-left"></i> Ana Sayfaya Dön</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>