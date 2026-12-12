CREATE TABLE Salon (
    salon_id SERIAL PRIMARY KEY,
    salon_adi VARCHAR(100) NOT NULL,
    kapasite INT NOT NULL CHECK (kapasite > 0),
    adres TEXT,
    kiralama_ucreti NUMERIC(10,2) NOT NULL CHECK (kiralama_ucreti >= 0),
    durum VARCHAR(20) NOT NULL DEFAULT 'aktif' CHECK (durum IN ('aktif', 'bakimda', 'kapali'))
);

CREATE TABLE Donem (
    donem_id SERIAL PRIMARY KEY,
    salon_id INT NOT NULL REFERENCES Salon(salon_id) ON DELETE CASCADE,
    donem_adi VARCHAR(50) NOT NULL,
    baslangic_saati TIME NOT NULL,
    bitis_saati TIME NOT NULL,
    CONSTRAINT chk_saat CHECK (baslangic_saati < bitis_saati)
);

CREATE TABLE Musteri (
    musteri_id SERIAL PRIMARY KEY,
    ad VARCHAR(50) NOT NULL,
    soyad VARCHAR(50) NOT NULL,
    telefon VARCHAR(15) UNIQUE NOT NULL,
    email VARCHAR(100),
    musteri_tipi VARCHAR(20) NOT NULL CHECK (musteri_tipi IN ('bireysel', 'kurumsal'))
);

CREATE TABLE BireyselMusteri (
    musteri_id INT PRIMARY KEY REFERENCES Musteri(musteri_id) ON DELETE CASCADE,
    tc_kimlik_no VARCHAR(11) UNIQUE NOT NULL
);

CREATE TABLE KurumsalMusteri (
    musteri_id INT PRIMARY KEY REFERENCES Musteri(musteri_id) ON DELETE CASCADE,
    firma_adi VARCHAR(100) NOT NULL,
    vergi_no VARCHAR(20) UNIQUE NOT NULL
);

CREATE TABLE Personel (
    personel_id SERIAL PRIMARY KEY,
    ad VARCHAR(50) NOT NULL,
    soyad VARCHAR(50) NOT NULL,
    telefon VARCHAR(15),
    gorev VARCHAR(50),
    salon_id INT REFERENCES Salon(salon_id) ON DELETE SET NULL
);

CREATE TABLE Hizmet (
    hizmet_id SERIAL PRIMARY KEY,
    hizmet_adi VARCHAR(100) NOT NULL,
    birim_ucret NUMERIC(10,2) NOT NULL CHECK (birim_ucret >= 0)
);

CREATE TABLE Ekipman (
    ekipman_id SERIAL PRIMARY KEY,
    ekipman_adi VARCHAR(100) NOT NULL,
    stok_adedi INT NOT NULL CHECK (stok_adedi >= 0),
    salon_id INT REFERENCES Salon(salon_id) ON DELETE CASCADE
);

CREATE TABLE Rezervasyon (
    rezervasyon_id SERIAL PRIMARY KEY,
    musteri_id INT NOT NULL REFERENCES Musteri(musteri_id),
    salon_id INT NOT NULL REFERENCES Salon(salon_id),
    donem_id INT NOT NULL REFERENCES Donem(donem_id),
    etkinlik_tarihi DATE NOT NULL,
    davetli_sayisi INT NOT NULL CHECK (davetli_sayisi > 0),
    toplam_tutar NUMERIC(10,2) NOT NULL DEFAULT 0,
    kapora NUMERIC(10,2) NOT NULL DEFAULT 0 CHECK (kapora >= 0),
    durum VARCHAR(20) NOT NULL DEFAULT 'beklemede' CHECK (durum IN ('beklemede', 'onaylandi', 'iptal', 'tamamlandi')),
    iptal_nedeni TEXT,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_kapora_toplam CHECK (kapora <= toplam_tutar)
);

CREATE TABLE RezervasyonPersonel (
    rezervasyon_id INT REFERENCES Rezervasyon(rezervasyon_id) ON DELETE CASCADE,
    personel_id INT REFERENCES Personel(personel_id) ON DELETE CASCADE,
    rol VARCHAR(50),
    PRIMARY KEY (rezervasyon_id, personel_id)
);

CREATE TABLE RezervasyonHizmet (
    rezervasyon_id INT REFERENCES Rezervasyon(rezervasyon_id) ON DELETE CASCADE,
    hizmet_id INT REFERENCES Hizmet(hizmet_id) ON DELETE CASCADE,
    adet INT NOT NULL CHECK (adet > 0),
    PRIMARY KEY (rezervasyon_id, hizmet_id)
);

CREATE TABLE RezervasyonEkipman (
    rezervasyon_id INT REFERENCES Rezervasyon(rezervasyon_id) ON DELETE CASCADE,
    ekipman_id INT REFERENCES Ekipman(ekipman_id) ON DELETE CASCADE,
    adet INT NOT NULL CHECK (adet > 0),
    PRIMARY KEY (rezervasyon_id, ekipman_id)
);

CREATE TABLE Odeme (
    odeme_id SERIAL PRIMARY KEY,
    rezervasyon_id INT NOT NULL REFERENCES Rezervasyon(rezervasyon_id) ON DELETE CASCADE,
    tutar NUMERIC(10,2) NOT NULL CHECK (tutar > 0),
    odeme_tarihi DATE NOT NULL,
    odeme_tipi VARCHAR(20) NOT NULL CHECK (odeme_tipi IN ('nakit', 'kart', 'havale'))
);

CREATE TABLE NakitOdeme (
    odeme_id INT PRIMARY KEY REFERENCES Odeme(odeme_id) ON DELETE CASCADE,
    teslim_alan_personel_id INT REFERENCES Personel(personel_id)
);

CREATE TABLE KartOdemesi (
    odeme_id INT PRIMARY KEY REFERENCES Odeme(odeme_id) ON DELETE CASCADE,
    kart_son4hane VARCHAR(4) NOT NULL,
    banka_adi VARCHAR(50) NOT NULL
);

CREATE TABLE HavaleOdeme (
    odeme_id INT PRIMARY KEY REFERENCES Odeme(odeme_id) ON DELETE CASCADE,
    banka_adi VARCHAR(50) NOT NULL,
    iban VARCHAR(34) NOT NULL
);

CREATE TABLE IslemLog (
    log_id SERIAL PRIMARY KEY,
    tablo_adi VARCHAR(50) NOT NULL,
    islem_tipi VARCHAR(10) NOT NULL,
    kayit_id INT,
    eski_deger JSONB,
    yeni_deger JSONB,
    islem_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);