-- 1. Rezervasyon Oluşturma
CREATE OR REPLACE FUNCTION sp_rezervasyon_olustur(
    p_musteri_id INT, p_salon_id INT, p_donem_id INT, p_tarih DATE, p_davetli INT, p_tutar NUMERIC, p_kapora NUMERIC
) RETURNS BOOLEAN AS $$
DECLARE
    v_dolu BOOLEAN;
BEGIN
    SELECT EXISTS (
        SELECT 1 FROM Rezervasyon 
        WHERE salon_id = p_salon_id AND donem_id = p_donem_id 
          AND etkinlik_tarihi = p_tarih AND durum IN ('beklemede', 'onaylandi')
    ) INTO v_dolu;

    IF v_dolu THEN
        RAISE EXCEPTION 'Seçilen salon ve dönem bu tarihte doludur!';
    END IF;

    INSERT INTO Rezervasyon (musteri_id, salon_id, donem_id, etkinlik_tarihi, davetli_sayisi, toplam_tutar, kapora)
    VALUES (p_musteri_id, p_salon_id, p_donem_id, p_tarih, p_davetli, p_tutar, p_kapora);
    
    RETURN TRUE;
END;
$$ LANGUAGE plpgsql;

-- 2. Rezervasyon İptal
CREATE OR REPLACE FUNCTION sp_rezervasyon_iptal(p_rezervasyon_id INT, p_neden TEXT) RETURNS BOOLEAN AS $$
DECLARE
    v_tarih DATE;
BEGIN
    SELECT etkinlik_tarihi INTO v_tarih FROM Rezervasyon WHERE rezervasyon_id = p_rezervasyon_id;
    
    IF (v_tarih - CURRENT_DATE) < 7 THEN
        RAISE EXCEPTION 'Etkinliğe 7 günden az kaldığı için iptal edilemez!';
    END IF;

    UPDATE Rezervasyon SET durum = 'iptal', iptal_nedeni = p_neden WHERE rezervasyon_id = p_rezervasyon_id;
    RETURN TRUE;
END;
$$ LANGUAGE plpgsql;

-- 3. Ödeme Ekle
CREATE OR REPLACE FUNCTION sp_odeme_ekle(p_rezervasyon_id INT, p_tutar NUMERIC, p_tip VARCHAR) RETURNS BOOLEAN AS $$
DECLARE
    v_toplam_tutar NUMERIC;
    v_alinan NUMERIC;
BEGIN
    SELECT toplam_tutar INTO v_toplam_tutar FROM Rezervasyon WHERE rezervasyon_id = p_rezervasyon_id;
    SELECT COALESCE(SUM(tutar), 0) INTO v_alinan FROM Odeme WHERE rezervasyon_id = p_rezervasyon_id;

    IF (v_alinan + p_tutar) > v_toplam_tutar THEN
        RAISE EXCEPTION 'Ödeme toplam tutarı aşamaz! Kalan bakiye: %', (v_toplam_tutar - v_alinan);
    END IF;

    INSERT INTO Odeme (rezervasyon_id, tutar, odeme_tarihi, odeme_tipi) 
    VALUES (p_rezervasyon_id, p_tutar, CURRENT_DATE, p_tip);
    RETURN TRUE;
END;
$$ LANGUAGE plpgsql;

-- 4. Salon Doluluk Raporu
CREATE OR REPLACE FUNCTION sp_salon_doluluk_raporu(p_baslangic DATE, p_bitis DATE) 
RETURNS TABLE(salon_adi VARCHAR, toplam_rezervasyon BIGINT, toplam_gelir NUMERIC) AS $$
BEGIN
    RETURN QUERY
    SELECT s.salon_adi, COUNT(r.rezervasyon_id), COALESCE(SUM(r.toplam_tutar), 0)
    FROM Salon s
    LEFT JOIN Rezervasyon r ON s.salon_id = r.salon_id AND r.etkinlik_tarihi BETWEEN p_baslangic AND p_bitis AND r.durum != 'iptal'
    GROUP BY s.salon_id, s.salon_adi;
END;
$$ LANGUAGE plpgsql;