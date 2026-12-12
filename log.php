<?php
require_once 'baglanti.php';
$loglar = $pdo->query("SELECT * FROM IslemLog ORDER BY islem_tarihi DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Sistem Logları</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>body { background-color: #f4f6f9; } .card { border-radius: 15px; border: none; }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="card p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="bi bi-clock-history text-warning"></i> Sistem Logları (Son 50 Kayıt)</h3>
                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Geri Dön</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th><th>Tablo</th><th>İşlem</th><th>Kayıt ID</th><th>Eski Değer</th><th>Yeni Değer</th><th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($loglar as $l): ?>
                        <tr>
                            <td><?= $l['log_id'] ?></td>
                            <td><span class="badge bg-secondary"><?= $l['tablo_adi'] ?></span></td>
                            <td>
                                <?php 
                                    $renk = ['INSERT'=>'bg-success', 'UPDATE'=>'bg-primary', 'DELETE'=>'bg-danger'];
                                    echo "<span class='badge {$renk[$l['islem_tipi']]}'>{$l['islem_tipi']}</span>";
                                ?>
                            </td>
                            <td><?= $l['kayit_id'] ?></td>
                            <td><small><?= htmlspecialchars(substr($l['eski_deger'], 0, 50)) ?>...</small></td>
                            <td><small><?= htmlspecialchars(substr($l['yeni_deger'], 0, 50)) ?>...</small></td>
                            <td><?= date('d.m.Y H:i', strtotime($l['islem_tarihi'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>