<?php
require_once 'baglanti.php';
$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction(); // Transaction Başlat (Ders notlarında vardı!)

        // 1. Ana Musteri Tablosuna Ekle
        $stmt = $pdo->prepare("INSERT INTO Musteri (ad, soyad, telefon, email, musteri_tipi) VALUES (:ad, :soyad, :tel, :email, :tip) RETURNING musteri_id");
        $stmt->execute([
            ':ad' => $_POST['ad'], ':soyad' => $_POST['soyad'], ':tel' => $_POST['telefon'],
            ':email' => $_POST['email'], ':tip' => $_POST['musteri_tipi']
        ]);
        $musteri_id = $stmt->fetchColumn();

        // 2. Tipine Göre Alt Tabloya Ekle (Kalıtım Mantığı)
        if ($_POST['musteri_tipi'] == 'bireysel') {
            $stmt2 = $pdo->prepare("INSERT INTO BireyselMusteri (musteri_id, tc_kimlik_no) VALUES (:id, :tc)");
            $stmt2->execute([':id' => $musteri_id, ':tc' => $_POST['tc_kimlik_no']]);
        } else {
            $stmt2 = $pdo->prepare("INSERT INTO KurumsalMusteri (musteri_id, firma_adi, vergi_no) VALUES (:id, :firma, :vergi)");
            $stmt2->execute([':id' => $musteri_id, ':firma' => $_POST['firma_adi'], ':vergi' => $_POST['vergi_no']]);
        }

        $pdo->commit(); // Başarılıysa kaydet
        $mesaj = "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Müşteri başarıyla eklendi!</div>";
    } catch (Exception $e) {
        $pdo->rollBack(); // Hata varsa her şeyi geri al
        $mesaj = "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> Hata: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Yeni Müşteri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>body { background-color: #f4f6f9; } .card { border-radius: 15px; border: none; }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h3 class="mb-4"><i class="bi bi-person-plus text-primary"></i> Yeni Müşteri Ekle</h3>
                    <?= $mesaj ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Ad</label><input type="text" name="ad" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Soyad</label><input type="text" name="soyad" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Telefon</label><input type="text" name="telefon" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>E-posta</label><input type="email" name="email" class="form-control"></div>
                            <div class="col-md-12 mb-3">
                                <label>Müşteri Tipi</label>
                                <select name="musteri_tipi" id="musteri_tipi" class="form-select" onchange="tipDegistir()">
                                    <option value="bireysel">Bireysel</option>
                                    <option value="kurumsal">Kurumsal</option>
                                </select>
                            </div>
                            <!-- Bireysel Alanları -->
                            <div class="col-md-12 mb-3 bireysel-alan">
                                <label>TC Kimlik No</label><input type="text" name="tc_kimlik_no" class="form-control" maxlength="11">
                            </div>
                            <!-- Kurumsal Alanları -->
                            <div class="col-md-6 mb-3 kurumsal-alan" style="display:none;">
                                <label>Firma Adı</label><input type="text" name="firma_adi" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3 kurumsal-alan" style="display:none;">
                                <label>Vergi No</label><input type="text" name="vergi_no" class="form-control">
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
    <script>
        function tipDegistir() {
            let tip = document.getElementById('musteri_tipi').value;
            let bireysel = document.getElementsByClassName('bireysel-alan');
            let kurumsal = document.getElementsByClassName('kurumsal-alan');
            if(tip === 'bireysel') {
                for(let i=0; i<bireysel.length; i++) bireysel[i].style.display = 'block';
                for(let i=0; i<kurumsal.length; i++) kurumsal[i].style.display = 'none';
            } else {
                for(let i=0; i<bireysel.length; i++) bireysel[i].style.display = 'none';
                for(let i=0; i<kurumsal.length; i++) kurumsal[i].style.display = 'block';
            }
        }
    </script>
</body>
</html>