-- 1. Rezervasyon Log
CREATE OR REPLACE FUNCTION fn_log_rezervasyon() RETURNS TRIGGER AS $$
BEGIN
    IF (TG_OP = 'DELETE') THEN
        INSERT INTO IslemLog (tablo_adi, islem_tipi, kayit_id, eski_deger)
        VALUES ('Rezervasyon', 'DELETE', OLD.rezervasyon_id, row_to_json(OLD)::jsonb);
        RETURN OLD;
    ELSIF (TG_OP = 'UPDATE') THEN
        INSERT INTO IslemLog (tablo_adi, islem_tipi, kayit_id, eski_deger, yeni_deger)
        VALUES ('Rezervasyon', 'UPDATE', NEW.rezervasyon_id, row_to_json(OLD)::jsonb, row_to_json(NEW)::jsonb);
        RETURN NEW;
    ELSIF (TG_OP = 'INSERT') THEN
        INSERT INTO IslemLog (tablo_adi, islem_tipi, kayit_id, yeni_deger)
        VALUES ('Rezervasyon', 'INSERT', NEW.rezervasyon_id, row_to_json(NEW)::jsonb);
        RETURN NEW;
    END IF;
    RETURN NULL;
END;
$$ LANGUAGE plpgsql;
CREATE TRIGGER trg_rezervasyon_log AFTER INSERT OR UPDATE OR DELETE ON Rezervasyon FOR EACH ROW EXECUTE FUNCTION fn_log_rezervasyon();

-- 2. Ödeme Log
CREATE OR REPLACE FUNCTION fn_log_odeme() RETURNS TRIGGER AS $$
BEGIN
    IF (TG_OP = 'DELETE') THEN
        INSERT INTO IslemLog (tablo_adi, islem_tipi, kayit_id, eski_deger)
        VALUES ('Odeme', 'DELETE', OLD.odeme_id, row_to_json(OLD)::jsonb);
        RETURN OLD;
    ELSE
        INSERT INTO IslemLog (tablo_adi, islem_tipi, kayit_id, yeni_deger)
        VALUES ('Odeme', TG_OP, NEW.odeme_id, row_to_json(NEW)::jsonb);
        RETURN NEW;
    END IF;
END;
$$ LANGUAGE plpgsql;
CREATE TRIGGER trg_odeme_log AFTER INSERT OR UPDATE OR DELETE ON Odeme FOR EACH ROW EXECUTE FUNCTION fn_log_odeme();

-- 3. Silme Yasağı
CREATE OR REPLACE FUNCTION fn_silme_yasak() RETURNS TRIGGER AS $$
BEGIN
    IF OLD.durum IN ('onaylandi', 'tamamlandi') THEN
        RAISE EXCEPTION 'Hata: Onaylanmış veya tamamlanmış rezervasyon silinemez!';
    END IF;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;
CREATE TRIGGER trg_silme_yasak BEFORE DELETE ON Rezervasyon FOR EACH ROW EXECUTE FUNCTION fn_silme_yasak();

-- 4. Kapora Onay
CREATE OR REPLACE FUNCTION fn_kapora_onay() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.kapora > 0 AND NEW.durum = 'beklemede' THEN
        NEW.durum := 'onaylandi';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;
CREATE TRIGGER trg_kapora_onay BEFORE UPDATE ON Rezervasyon FOR EACH ROW EXECUTE FUNCTION fn_kapora_onay();