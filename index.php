<?php
require_once 'baglanti.php';

// Dashboard İstatistikleri
$toplam_rez = $pdo->query("SELECT COUNT(*) FROM Rezervasyon")->fetchColumn();
$toplam_ciro = $pdo->query("SELECT COALESCE(SUM(toplam_tutar), 0) FROM Rezervasyon WHERE durum != 'iptal'")->fetchColumn();
$bekleyen = $pdo->query("SELECT COUNT(*) FROM Rezervasyon WHERE durum = 'beklemede'")->fetchColumn();

// Arama ve Listeleme
$arama = isset($_GET['arama']) ? $_GET['arama'] : '';
$sql = "SELECT r.rezervasyon_id, m.ad, m.soyad, s.salon_adi, r.etkinlik_tarihi, r.toplam_tutar, r.durum 
        FROM Rezervasyon r
        INNER JOIN Musteri m ON r.musteri_id = m.musteri_id
        INNER JOIN Salon s ON r.salon_id = s.salon_id";

if ($arama) {
    $sql .= " WHERE m.ad ILIKE :arama OR m.soyad ILIKE :arama OR s.salon_adi ILIKE :arama";
}
$sql .= " ORDER BY r.etkinlik_tarihi DESC";
$stmt = $pdo->prepare($sql);
if ($arama) $stmt->bindValue(':arama', "%$arama%");
$stmt->execute();
$rezervasyonlar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Düğün Salonu Yönetim Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .navbar { background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%); }
        .stat-card { border-radius: 15px; color: white; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .bg-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .bg-green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .bg-orange { background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); }
        .card { border-radius: 15px; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4 shadow">
        <div class="container">
            <span class="navbar-brand h1"><i class="bi bi-calendar-heart"></i> Düğün Salonu Yönetimi</span>
            <div>
                <a href="musteri_ekle.php" class="btn btn-outline-light btn-sm"><i class="bi bi-person-plus"></i> Yeni Müşteri</a>
                <a href="salon_ekle.php" class="btn btn-outline-light btn-sm"><i class="bi bi-building-add"></i> Yeni Salon</a>
                <a href="log.php" class="btn btn-outline-warning btn-sm"><i class="bi bi-clock-history"></i> Sistem Logları</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Dashboard Kartları -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card bg-blue">
                    <h5><i class="bi bi-journal-check"></i> Toplam Rezervasyon</h5>
                    <h2 class="display-4"><?= $toplam_rez ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-green">
                    <h5><i class="bi bi-cash-coin"></i> Toplam Ciro</h5>
                    <h2 class="display-4"><?= number_format($toplam_ciro, 2) ?> TL</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-orange">
                    <h5><i class="bi bi-hourglass-split"></i> Onay Bekleyen</h5>
                    <h2 class="display-4"><?= $bekleyen ?></h2>
                </div>
            </div>
        </div>

        <!-- Arama ve Tablo -->
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><i class="bi bi-list-ul"></i> Rezervasyon Listesi</h4>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex">
                        <input type="text" name="arama" class="form-control" placeholder="Ara..." value="<?= htmlspecialchars($arama) ?>" style="width: 250px;">
                        <button type="submit" class="btn btn-primary ms-2"><i class="bi bi-search"></i></button>
                    </form>
                    <a href="ekle.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Yeni Rezervasyon</a>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th><th>Müşteri</th><th>Salon</th><th>Tarih</th><th>Tutar</th><th>Durum</th><th class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rezervasyonlar as $r): ?>
                        <tr>
                            <td>#<?= $r['rezervasyon_id'] ?></td>
                            <td><strong><?= htmlspecialchars($r['ad'] . ' ' . $r['soyad']) ?></strong></td>
                            <td><?= htmlspecialchars($r['salon_adi']) ?></td>
                            <td><?= date('d.m.Y', strtotime($r['etkinlik_tarihi'])) ?></td>
                            <td><?= number_format($r['toplam_tutar'], 2) ?> TL</td>
                            <td>
                                <?php 
                                    $badge = ['onaylandi'=>'bg-success','beklemede'=>'bg-warning text-dark','iptal'=>'bg-danger','tamamlandi'=>'bg-secondary'];
                                    echo "<span class='badge {$badge[$r['durum']]}'>".ucfirst($r['durum'])."</span>";
                                ?>
                            </td>
                            <td class="text-end">
                                <a href="guncelle.php?id=<?= $r['rezervasyon_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="sil.php?id=<?= $r['rezervasyon_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Silmek istediğinize emin misiniz?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>