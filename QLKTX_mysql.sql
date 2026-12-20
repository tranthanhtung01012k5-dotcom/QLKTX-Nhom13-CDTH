-- =====================================================
-- DATABASE: QUAN LY KY TUC XA
-- QUY TAC: SNAKE_CASE
-- Luu y: Script danh cho database moi / chua co du lieu trung lap.
-- Muon chay lai tu dau: DROP DATABASE qlktx; roi chay lai toan bo script.
-- =====================================================

-- Dam bao tieng Viet trong cac lenh INSERT khong bi loi font khi import.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS qlktx
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE qlktx;

-- =====================================================
-- 1. TOA NHA
-- =====================================================

CREATE TABLE IF NOT EXISTS toa_nha (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_toa VARCHAR(50) NOT NULL UNIQUE,
    ten_toa VARCHAR(100) NOT NULL,
    so_tang INT NOT NULL DEFAULT 1,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Dang hoat dong',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. TANG
-- =====================================================

CREATE TABLE IF NOT EXISTS tang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_tang VARCHAR(50) NOT NULL UNIQUE,
    ten_tang VARCHAR(100) NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Dang hoat dong',
    toa_nha_id INT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_tang_toa_nha
        FOREIGN KEY (toa_nha_id)
        REFERENCES toa_nha(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. LOAI PHONG
-- =====================================================

CREATE TABLE IF NOT EXISTS loai_phong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_loai_phong VARCHAR(50) NOT NULL UNIQUE,
    ten_loai_phong VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. PHONG
-- =====================================================

CREATE TABLE IF NOT EXISTS phong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_phong VARCHAR(50) NOT NULL UNIQUE,
    ten_phong VARCHAR(100) NOT NULL,
    loai_phong VARCHAR(50) NULL,
    suc_chua INT NOT NULL DEFAULT 4,
    so_nguoi_hien_tai INT NOT NULL DEFAULT 0,
    gia_phong DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Trong',

    truong_phong_id INT NULL,
    tang_id INT NULL,
    loai_phong_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_phong_tang
        FOREIGN KEY (tang_id)
        REFERENCES tang(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_phong_loai_phong
        FOREIGN KEY (loai_phong_id)
        REFERENCES loai_phong(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. SINH VIEN
-- =====================================================

CREATE TABLE IF NOT EXISTS sinh_vien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_sinh_vien VARCHAR(50) NOT NULL UNIQUE,
    lop VARCHAR(50) NULL,
    ngay_sinh DATE NULL,
    khoa_hoc VARCHAR(50) NULL,
    so_cccd VARCHAR(20) NULL UNIQUE,
    ho_va_ten VARCHAR(120) NOT NULL,
    so_dien_thoai VARCHAR(20) NULL,
    dia_chi VARCHAR(255) NULL,
    email VARCHAR(120) NULL,
    ma_phong VARCHAR(50) NULL,
    phong_id INT NULL,
    ngay_vao_phong DATETIME NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,

    CONSTRAINT fk_sinh_vien_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Them khoa ngoai truong_phong_id sau khi da co bang sinh_vien.
-- Do day la khoa ngoai vong (phong -> sinh_vien -> phong), can them sau.

ALTER TABLE phong
    ADD CONSTRAINT fk_phong_truong_phong
    FOREIGN KEY (truong_phong_id)
    REFERENCES sinh_vien(id)
    ON DELETE SET NULL;

-- =====================================================
-- 6. QUAN LY
-- =====================================================

CREATE TABLE IF NOT EXISTS quan_ly (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_quan_ly VARCHAR(50) NOT NULL UNIQUE,
    phong_ban VARCHAR(100) NULL,
    chuc_vu VARCHAR(100) NULL,
    so_cccd VARCHAR(20) NULL UNIQUE,
    so_dien_thoai VARCHAR(20) NULL,
    ho_ten VARCHAR(120) NOT NULL,
    vai_tro VARCHAR(50) NULL,
    email VARCHAR(120) NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. TAI KHOAN
-- VAI TRO: 1 = QUAN LY, 2 = SINH VIEN
-- nguoi_dung_id tro toi quan_ly.id (neu vai_tro = 1)
-- hoac sinh_vien.id (neu vai_tro = 2) nen khong co khoa ngoai.
-- =====================================================

CREATE TABLE IF NOT EXISTS tai_khoan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_tai_khoan VARCHAR(50) NULL UNIQUE,
    ten_dang_nhap VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,

    nguoi_dung_id INT NULL,

    vai_tro TINYINT NOT NULL DEFAULT 2
        COMMENT '1: Quan ly, 2: Sinh vien',

    trang_thai TINYINT NOT NULL DEFAULT 1
        COMMENT '1: Hoat dong, 0: Khoa',

    remember_token VARCHAR(100) NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. DOT DANG KY
-- =====================================================

CREATE TABLE IF NOT EXISTS dot_dang_ky (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_dot VARCHAR(50) NOT NULL UNIQUE,
    ten_dot VARCHAR(150) NOT NULL,
    ngay_bat_dau DATE NULL,
    ngay_ket_thuc DATE NULL,
    chi_tieu INT NOT NULL DEFAULT 0,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Mo',

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. DON DANG KY
-- =====================================================

CREATE TABLE IF NOT EXISTS don_dang_ky (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_don VARCHAR(50) NOT NULL UNIQUE,
    ngay_nop DATETIME NULL,
    loai_phong_id INT NULL,
    trang_thai_duyet VARCHAR(50) NOT NULL DEFAULT 'Cho duyet',
    ly_do_tu_choi TEXT NULL,

    sinh_vien_id INT NULL,
    dot_dang_ky_id INT NULL,
    phong_id INT NULL,
    quan_ly_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_don_dang_ky_loai_phong
        FOREIGN KEY (loai_phong_id)
        REFERENCES loai_phong(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_don_dang_ky_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_don_dang_ky_dot
        FOREIGN KEY (dot_dang_ky_id)
        REFERENCES dot_dang_ky(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_don_dang_ky_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_don_dang_ky_quan_ly
        FOREIGN KEY (quan_ly_id)
        REFERENCES quan_ly(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. HOP DONG
-- Tao sau DON DANG KY vi co khoa ngoai don_dang_ky_id.
-- =====================================================

CREATE TABLE IF NOT EXISTS hop_dong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_hop_dong VARCHAR(50) NOT NULL UNIQUE,

    ngay_ky DATE NULL,
    ngay_bat_dau DATE NOT NULL,
    ngay_ket_thuc DATE NOT NULL,
    ngay_thanh_ly DATE NULL,

    tien_coc DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    gia_phong DECIMAL(12,2) NOT NULL DEFAULT 0.00,

    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Cho ky',
    file_hop_dong VARCHAR(255) NULL,
    ghi_chu TEXT NULL,

    sinh_vien_id INT NULL,
    phong_id INT NULL,
    quan_ly_id INT NULL,
    don_dang_ky_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_hop_dong_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_hop_dong_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_hop_dong_quan_ly
        FOREIGN KEY (quan_ly_id)
        REFERENCES quan_ly(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_hop_dong_don_dang_ky
        FOREIGN KEY (don_dang_ky_id)
        REFERENCES don_dang_ky(id)
        ON DELETE SET NULL,

    -- Mot don dang ky chi lap toi da mot hop dong.
    -- Nhieu hop dong co the de don_dang_ky_id = NULL.
    UNIQUE KEY uq_hop_dong_don_dang_ky (don_dang_ky_id),

    INDEX idx_hop_dong_sinh_vien (sinh_vien_id),
    INDEX idx_hop_dong_phong (phong_id),
    INDEX idx_hop_dong_trang_thai (trang_thai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 11. YEU CAU ROI KTX
-- =====================================================

CREATE TABLE IF NOT EXISTS yeu_cau_roi_ktx (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_yeu_cau VARCHAR(50) NOT NULL UNIQUE,
    ngay_gui_yeu_cau_roi DATE NULL,
    ly_do TEXT NULL,
    ly_do_tu_choi TEXT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Cho xu ly',

    nguoi_tao_id INT NULL,
    nguoi_xac_nhan_id INT NULL,
    sinh_vien_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_yeu_cau_roi_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_yeu_cau_roi_nguoi_tao
        FOREIGN KEY (nguoi_tao_id)
        REFERENCES tai_khoan(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_yeu_cau_roi_nguoi_xac_nhan
        FOREIGN KEY (nguoi_xac_nhan_id)
        REFERENCES quan_ly(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 12. KY LUAT
-- =====================================================

CREATE TABLE IF NOT EXISTS ky_luat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_vi_pham VARCHAR(50) NOT NULL UNIQUE,
    ten_vi_pham VARCHAR(150) NOT NULL,
    ngay_vi_pham DATE NULL,
    hinh_thuc_xu_ly VARCHAR(150) NULL,
    muc_phat DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    minh_chung VARCHAR(255) NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Da ghi nhan',
    ly_do_huy TEXT NULL,

    sinh_vien_id INT NULL,
    quan_ly_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_ky_luat_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_ky_luat_quan_ly
        FOREIGN KEY (quan_ly_id)
        REFERENCES quan_ly(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 13. THONG BAO
-- =====================================================

CREATE TABLE IF NOT EXISTS thong_bao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_thong_bao VARCHAR(50) NOT NULL UNIQUE,
    tieu_de VARCHAR(200) NOT NULL,
    noi_dung TEXT NOT NULL,
    doi_tuong_nhan VARCHAR(100) NULL,
    toa_nha_id INT NULL,
    phong_id INT NULL,
    sinh_vien_id INT NULL,
    ngay_tao DATETIME NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Hien thi',

    quan_ly_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_thong_bao_quan_ly
        FOREIGN KEY (quan_ly_id)
        REFERENCES quan_ly(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_thong_bao_toa_nha
        FOREIGN KEY (toa_nha_id)
        REFERENCES toa_nha(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_thong_bao_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_thong_bao_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 14. SU CO
-- Da sua loi cu phap o cot trang_thai: ban cu liet ke nhieu gia tri
-- ngay sau DEFAULT (khong hop le). Nay dung VARCHAR(50) giong cac bang
-- khac, mac dinh la Chua xu ly, cac trang thai liet ke trong COMMENT.
-- =====================================================

CREATE TABLE IF NOT EXISTS su_co (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_su_co VARCHAR(50) NOT NULL UNIQUE,
    loai_su_co VARCHAR(100) NOT NULL,
    vi_tri VARCHAR(150) NULL,
    mo_ta TEXT NULL,
    muc_do_uu_tien VARCHAR(50) NULL,
    anh_minh_hoa VARCHAR(255) NULL,
    ghi_chu_xu_ly TEXT NULL,
    ngay_bao_cao DATETIME NULL,
    ngay_hoan_thanh DATETIME NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Chua xu ly'
        COMMENT 'Chua xu ly, Da tiep nhan, Dang xu ly, Da hoan thanh',

    phong_id INT NULL,
    sinh_vien_id INT NULL,
    quan_ly_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_su_co_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_su_co_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_su_co_quan_ly
        FOREIGN KEY (quan_ly_id)
        REFERENCES quan_ly(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 15. CHI SO DIEN NUOC
-- =====================================================

CREATE TABLE IF NOT EXISTS chi_so_dien_nuoc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_chi_so VARCHAR(50) NOT NULL UNIQUE,
    ngay_ghi DATETIME NULL,

    chi_so_dien_cu INT NOT NULL DEFAULT 0,
    chi_so_dien_moi INT NOT NULL DEFAULT 0,

    chi_so_nuoc_cu INT NOT NULL DEFAULT 0,
    chi_so_nuoc_moi INT NOT NULL DEFAULT 0,

    ma_phong VARCHAR(50) NULL,
    nguoi_cap_nhat VARCHAR(100) NULL,
    phong_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_chi_so_dien_nuoc_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 16. GIA TIEN
-- =====================================================

CREATE TABLE IF NOT EXISTS gia_tien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_loai_tien VARCHAR(50) NOT NULL UNIQUE,
    ten_loai_tien VARCHAR(100) NOT NULL,
    don_gia DECIMAL(12,2) NOT NULL DEFAULT 0.00,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 17. HOA DON
-- =====================================================

CREATE TABLE IF NOT EXISTS hoa_don (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_hoa_don VARCHAR(50) NOT NULL UNIQUE,
    loai_hoa_don VARCHAR(50) NULL,
    ky_thanh_toan VARCHAR(50) NULL,

    tien_dien DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    tien_nuoc DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    tien_phong DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    tong_tien DECIMAL(12,2) NOT NULL DEFAULT 0.00,

    ngay_phat_hanh DATE NULL,
    han_thanh_toan DATE NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Chua thanh toan',

    ma_giao_dich VARCHAR(100) NULL,
    so_tien DECIMAL(12,2) NULL,
    phuong_thuc VARCHAR(50) NULL,
    ngay_thanh_toan DATETIME NULL,
    anh_chung_tu VARCHAR(255) NULL,

    sinh_vien_id INT NULL,
    phong_id INT NULL,

    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    CONSTRAINT fk_hoa_don_sinh_vien
        FOREIGN KEY (sinh_vien_id)
        REFERENCES sinh_vien(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_hoa_don_phong
        FOREIGN KEY (phong_id)
        REFERENCES phong(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 18. TAI SAN, LICH SU SU CO, THANH TOAN KY LUAT, CHUYEN PHONG
-- =====================================================

CREATE TABLE IF NOT EXISTS tai_san (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_tai_san VARCHAR(50) NOT NULL UNIQUE,
    ten_tai_san VARCHAR(150) NOT NULL,
    loai_tai_san VARCHAR(100) NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Dang su dung',
    ngay_mua DATE NULL,
    ghi_chu TEXT NULL,
    phong_id INT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_tai_san_phong_trang_thai (phong_id, trang_thai),
    CONSTRAINT fk_tai_san_phong FOREIGN KEY (phong_id) REFERENCES phong(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tai_khoan_quyen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id INT NOT NULL,
    ma_quyen VARCHAR(100) NOT NULL,
    duoc_phep TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY uq_tai_khoan_quyen (tai_khoan_id, ma_quyen),
    CONSTRAINT fk_tai_khoan_quyen_tai_khoan FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lich_su_su_co (
    id INT AUTO_INCREMENT PRIMARY KEY,
    su_co_id INT NOT NULL,
    quan_ly_id INT NULL,
    trang_thai_cu VARCHAR(50) NULL,
    trang_thai_moi VARCHAR(50) NULL,
    ghi_chu TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_lich_su_su_co_thoi_gian (su_co_id, created_at),
    CONSTRAINT fk_lich_su_su_co_su_co FOREIGN KEY (su_co_id) REFERENCES su_co(id) ON DELETE CASCADE,
    CONSTRAINT fk_lich_su_su_co_quan_ly FOREIGN KEY (quan_ly_id) REFERENCES quan_ly(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS thanh_toan_ky_luat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_thanh_toan VARCHAR(50) NOT NULL UNIQUE,
    ky_luat_id INT NOT NULL,
    sinh_vien_id INT NOT NULL,
    so_tien DECIMAL(12,2) NOT NULL,
    phuong_thuc VARCHAR(50) NOT NULL,
    ma_giao_dich VARCHAR(100) NULL,
    chung_tu VARCHAR(255) NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Cho xac nhan',
    quan_ly_id INT NULL,
    ghi_chu_xac_nhan TEXT NULL,
    ngay_nop TIMESTAMP NULL,
    ngay_xac_nhan TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_thanh_toan_ky_luat_sinh_vien (sinh_vien_id, trang_thai),
    INDEX idx_thanh_toan_ky_luat_khoan_phat (ky_luat_id, trang_thai),
    CONSTRAINT fk_thanh_toan_ky_luat_ky_luat FOREIGN KEY (ky_luat_id) REFERENCES ky_luat(id) ON DELETE CASCADE,
    CONSTRAINT fk_thanh_toan_ky_luat_sinh_vien FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id) ON DELETE CASCADE,
    CONSTRAINT fk_thanh_toan_ky_luat_quan_ly FOREIGN KEY (quan_ly_id) REFERENCES quan_ly(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS thanh_toan_hoa_don (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_thanh_toan VARCHAR(50) NOT NULL UNIQUE,
    hoa_don_id INT NOT NULL,
    sinh_vien_id INT NOT NULL,
    so_tien DECIMAL(12,2) NOT NULL,
    phuong_thuc VARCHAR(50) NOT NULL,
    ma_giao_dich VARCHAR(100) NULL,
    chung_tu VARCHAR(255) NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Cho xac nhan',
    quan_ly_id INT NULL,
    ghi_chu_xac_nhan TEXT NULL,
    ngay_nop TIMESTAMP NULL,
    ngay_xac_nhan TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_thanh_toan_hoa_don_lich_su (hoa_don_id, created_at),
    INDEX idx_thanh_toan_hoa_don_sinh_vien (sinh_vien_id, trang_thai),
    CONSTRAINT fk_thanh_toan_hoa_don_hoa_don FOREIGN KEY (hoa_don_id) REFERENCES hoa_don(id) ON DELETE CASCADE,
    CONSTRAINT fk_thanh_toan_hoa_don_sinh_vien FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id) ON DELETE CASCADE,
    CONSTRAINT fk_thanh_toan_hoa_don_quan_ly FOREIGN KEY (quan_ly_id) REFERENCES quan_ly(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS yeu_cau_chuyen_phong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_yeu_cau VARCHAR(50) NOT NULL UNIQUE,
    sinh_vien_id INT NOT NULL,
    phong_cu_id INT NULL,
    phong_moi_id INT NOT NULL,
    ly_do TEXT NOT NULL,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'Cho xu ly',
    ly_do_tu_choi TEXT NULL,
    quan_ly_id INT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_yeu_cau_chuyen_phong_sinh_vien (sinh_vien_id, trang_thai),
    CONSTRAINT fk_yeu_cau_chuyen_phong_sinh_vien FOREIGN KEY (sinh_vien_id) REFERENCES sinh_vien(id) ON DELETE CASCADE,
    CONSTRAINT fk_yeu_cau_chuyen_phong_phong_cu FOREIGN KEY (phong_cu_id) REFERENCES phong(id) ON DELETE SET NULL,
    CONSTRAINT fk_yeu_cau_chuyen_phong_phong_moi FOREIGN KEY (phong_moi_id) REFERENCES phong(id) ON DELETE RESTRICT,
    CONSTRAINT fk_yeu_cau_chuyen_phong_quan_ly FOREIGN KEY (quan_ly_id) REFERENCES quan_ly(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 19. DU LIEU MAU
--
-- Thu tu INSERT tuan theo khoa ngoai (bang cha truoc, bang con sau).
-- Mat khau cua TAT CA tai khoan mau: 123456 (ma hoa BCrypt)
--
-- Quy uoc trang_thai dung trong du lieu mau
-- (doi lai cho khop voi code cua ban neu can):
--   phong           : Trong (con cho) | Day (het cho) | Bao tri
--   dot_dang_ky     : Mo | Dong
--   don_dang_ky     : Cho duyet | Da duyet | Tu choi
--   hop_dong        : Cho ky | Dang hieu luc | Da thanh ly
--   yeu_cau_roi_ktx : Cho xu ly | Da xac nhan | Tu choi
--   ky_luat         : Da ghi nhan | Da xu ly
--   thong_bao       : Hien thi | An
--   su_co           : Chua xu ly | Da tiep nhan | Dang xu ly | Da hoan thanh
--   hoa_don         : Chua thanh toan | Da thanh toan
--
-- Cac cot file/anh (file_hop_dong, minh_chung, anh_minh_hoa,
-- anh_chung_tu) de NULL vi chua co file that.
-- =====================================================

-- TOA NHA
INSERT INTO toa_nha
(id, ma_toa, ten_toa, so_tang, trang_thai, created_at, updated_at)
VALUES
(1, 'TN01', 'Tòa A - Khu KTX Trung Tâm', 5, 'Dang hoat dong', NOW(), NOW()),
(2, 'TN02', 'Tòa B - Khu KTX Sinh Viên', 4, 'Dang hoat dong', NOW(), NOW());

-- TANG
INSERT INTO tang
(id, ma_tang, ten_tang, trang_thai, toa_nha_id, created_at, updated_at)
VALUES
(1, 'T_A1', 'Tầng 1 - Tòa A', 'Dang hoat dong', 1, NOW(), NOW()),
(2, 'T_A3', 'Tầng 3 - Tòa A', 'Dang hoat dong', 1, NOW(), NOW()),
(3, 'T_B1', 'Tầng 1 - Tòa B', 'Dang hoat dong', 2, NOW(), NOW()),
(4, 'T_A2', 'Tầng 2 - Tòa A', 'Dang hoat dong', 1, NOW(), NOW()),
(5, 'T_B2', 'Tầng 2 - Tòa B', 'Dang hoat dong', 2, NOW(), NOW());

-- LOAI PHONG
INSERT INTO loai_phong
(id, ma_loai_phong, ten_loai_phong, created_at, updated_at)
VALUES
(1, 'LP01', 'Phòng 4 người tiêu chuẩn', NOW(), NOW()),
(2, 'LP02', 'Phòng 6 người dịch vụ', NOW(), NOW()),
(3, 'LP03', 'Phòng 2 người chất lượng cao', NOW(), NOW());

-- PHONG
-- truong_phong_id de NULL, cap nhat sau khi co du lieu sinh_vien.
-- P303: 1/4 | P102: 0/6 | P201: 2/4 | PB101: 2/2 (day) | PB201: bao tri
INSERT INTO phong
(id, ma_phong, ten_phong, loai_phong, suc_chua,
 so_nguoi_hien_tai, gia_phong, trang_thai,
 truong_phong_id, tang_id, loai_phong_id,
 created_at, updated_at)
VALUES
(1, 'P303', 'Phòng 303', 'Loai 1', 4, 1,
 1200000.00, 'Trong', NULL, 2, 1, NOW(), NOW()),
(2, 'P102', 'Phòng 102', 'Loai 2', 6, 0,
 900000.00, 'Trong', NULL, 1, 2, NOW(), NOW()),
(3, 'P201', 'Phòng 201', 'Loai 1', 4, 2,
 1200000.00, 'Trong', NULL, 4, 1, NOW(), NOW()),
(4, 'PB101', 'Phòng B101', 'Loai 3', 2, 2,
 1800000.00, 'Day', NULL, 3, 3, NOW(), NOW()),
(5, 'PB201', 'Phòng B201', 'Loai 2', 6, 0,
 900000.00, 'Bao tri', NULL, 5, 2, NOW(), NOW());

-- SINH VIEN
-- SV 1-5 dang o KTX | SV 6, 7 dang cho duyet / bi tu choi don
-- SV 8 da roi KTX (hop dong da thanh ly nen ma_phong, phong_id = NULL)
INSERT INTO sinh_vien
(id, ma_sinh_vien, lop, ngay_sinh, khoa_hoc, so_cccd,
 ho_va_ten, so_dien_thoai, dia_chi, email,
 ma_phong, phong_id, created_at, updated_at)
VALUES
(1, 'SV2026001', 'CNTT26A', '2005-08-15', 'K26',
 '037205001234', 'Nguyễn Văn An', '0912345678',
 'Ninh Bình', 'an.sv@ktx.edu.vn',
 'P303', 1, NOW(), NOW()),
(2, 'SV2026002', 'CNTT26A', '2006-03-21', 'K26',
 '036206002345', 'Trần Quốc Bảo', '0905123456',
 'Nam Định', 'bao.sv@ktx.edu.vn',
 'P201', 3, NOW(), NOW()),
(3, 'SV2026003', 'KTPM26B', '2006-11-09', 'K26',
 '038206003456', 'Lê Hoàng Cường', '0988234567',
 'Thanh Hóa', 'cuong.sv@ktx.edu.vn',
 'P201', 3, NOW(), NOW()),
(4, 'SV2026004', 'KT26A', '2007-09-25', 'K26',
 '037307004567', 'Đỗ Thị Mai', '0977345678',
 'Ninh Bình', 'mai.sv@ktx.edu.vn',
 'PB101', 4, NOW(), NOW()),
(5, 'SV2026005', 'KT26A', '2007-04-18', 'K26',
 '031307005678', 'Hoàng Thu Hà', '0966456789',
 'Hải Phòng', 'ha.sv@ktx.edu.vn',
 'PB101', 4, NOW(), NOW()),
(6, 'SV2026006', 'NN26A', '2007-12-05', 'K26',
 '034307006789', 'Bùi Ngọc Lan', '0355567890',
 'Thái Bình', 'lan.sv@ktx.edu.vn',
 NULL, NULL, NOW(), NOW()),
(7, 'SV2026007', 'QTKD26A', '2006-02-14', 'K26',
 '026206007890', 'Ngô Đức Huy', '0339678901',
 'Vĩnh Phúc', 'huy.sv@ktx.edu.vn',
 NULL, NULL, NOW(), NOW()),
(8, 'SV2025012', 'CNTT25B', '2005-10-10', 'K25',
 '035205008901', 'Đinh Văn Khánh', '0868789012',
 'Hà Nam', 'khanh.sv@ktx.edu.vn',
 NULL, NULL, NOW(), NOW());

-- CAP NHAT TRUONG PHONG
UPDATE phong
SET truong_phong_id = 1,
    so_nguoi_hien_tai = 1
WHERE id = 1;

UPDATE phong SET truong_phong_id = 2 WHERE id = 3;
UPDATE phong SET truong_phong_id = 4 WHERE id = 4;

-- QUAN LY
INSERT INTO quan_ly
(id, ma_quan_ly, phong_ban, chuc_vu, so_cccd,
 so_dien_thoai, ho_ten, vai_tro, email,
 created_at, updated_at)
VALUES
(1, 'QL001', 'Ban Quản Lý KTX', 'Trưởng Ban Quản Lý',
 '037085009876', '0987654321', 'Trần Minh Quân',
 'Quan ly', 'quanly@ktx.edu.vn', NOW(), NOW()),
(2, 'QL002', 'Ban Quản Lý KTX', 'Cán bộ phụ trách Tòa B',
 '037190010234', '0975123456', 'Lê Thị Hương',
 'Quan ly', 'huong.ql@ktx.edu.vn', NOW(), NOW());

-- TAI KHOAN
-- Mat khau tat ca tai khoan: 123456 (ma hoa BCrypt)
-- vai_tro 1 -> nguoi_dung_id la quan_ly.id
-- vai_tro 2 -> nguoi_dung_id la sinh_vien.id
-- Tai khoan SV2025012 (sinh vien da roi KTX) bi khoa (trang_thai = 0).
INSERT INTO tai_khoan
(id, ma_tai_khoan, ten_dang_nhap, mat_khau,
 nguoi_dung_id, vai_tro, trang_thai,
 remember_token, created_at, updated_at)
VALUES
(1, 'TK_QL01', 'admin_ktx',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 1, 1, 1, NULL, NOW(), NOW()),
(2, 'TK_SV01', 'SV2026001',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 1, 2, 1, NULL, NOW(), NOW()),
(3, 'TK_QL02', 'quanly02',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 2, 1, 1, NULL, NOW(), NOW()),
(4, 'TK_SV02', 'SV2026002',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 2, 2, 1, NULL, NOW(), NOW()),
(5, 'TK_SV03', 'SV2026003',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 3, 2, 1, NULL, NOW(), NOW()),
(6, 'TK_SV04', 'SV2026004',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 4, 2, 1, NULL, NOW(), NOW()),
(7, 'TK_SV05', 'SV2026005',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 5, 2, 1, NULL, NOW(), NOW()),
(8, 'TK_SV06', 'SV2026006',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 6, 2, 1, NULL, NOW(), NOW()),
(9, 'TK_SV07', 'SV2026007',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 7, 2, 1, NULL, NOW(), NOW()),
(10, 'TK_SV08', 'SV2025012',
 '$2y$12$11UKyKQdjbqsn53lQRQ6oeoS/4Vcs0xEU5ivADCPJr3f2EA/.ciMC',
 8, 2, 0, NULL, NOW(), NOW());

-- GIA TIEN
INSERT INTO gia_tien
(id, ma_loai_tien, ten_loai_tien, don_gia, created_at, updated_at)
VALUES
(1, 'GT_DIEN', 'Giá điện sinh hoạt (kWh)', 3500.00, NOW(), NOW()),
(2, 'GT_NUOC', 'Giá nước sinh hoạt (m3)', 12000.00, NOW(), NOW());

-- DOT DANG KY
-- Dot 1 da ket thuc ngay 15/09/2026 nen chuyen sang Dong.
-- Dot 2 dang mo.
INSERT INTO dot_dang_ky
(id, ma_dot, ten_dot, ngay_bat_dau, ngay_ket_thuc,
 chi_tieu, trang_thai, created_at, updated_at)
VALUES
(1, 'DOT_2026_1',
 'Đợt đăng ký ở KTX học kỳ 1 năm 2026',
 '2026-08-01', '2026-09-15',
 200, 'Dong', NOW(), NOW()),
(2, 'DOT_2026_2',
 'Đợt đăng ký ở KTX học kỳ 2 năm học 2026-2027',
 '2026-11-15', '2026-12-15',
 150, 'Mo', NOW(), NOW());

-- DON DANG KY
-- Don 1-6 : da duyet (da xep phong, co quan ly duyet)
-- Don 7   : bi tu choi (co ly do)
-- Don 8-9 : dang cho duyet (chua co phong, chua co quan ly)
INSERT INTO don_dang_ky
(id, ma_don, ngay_nop, loai_phong_id, trang_thai_duyet,
 ly_do_tu_choi, sinh_vien_id, dot_dang_ky_id, phong_id,
 quan_ly_id, created_at, updated_at)
VALUES
(1, 'DDK2026001', '2026-08-01 07:45:00', 1, 'Da duyet',
 NULL, 1, 1, 1, 1, NOW(), NOW()),
(2, 'DDK2026002', '2026-08-02 09:10:00', 1, 'Da duyet',
 NULL, 2, 1, 3, 1, NOW(), NOW()),
(3, 'DDK2026003', '2026-08-02 10:25:00', 1, 'Da duyet',
 NULL, 3, 1, 3, 1, NOW(), NOW()),
(4, 'DDK2026004', '2026-08-03 08:30:00', 3, 'Da duyet',
 NULL, 4, 1, 4, 2, NOW(), NOW()),
(5, 'DDK2026005', '2026-08-03 14:20:00', 3, 'Da duyet',
 NULL, 5, 1, 4, 2, NOW(), NOW()),
(6, 'DDK2026006', '2026-08-02 15:40:00', 2, 'Da duyet',
 NULL, 8, 1, 2, 1, NOW(), NOW()),
(7, 'DDK2026007', '2026-08-05 11:00:00', 2, 'Tu choi',
 'Hồ sơ chưa đầy đủ: thiếu ảnh CCCD và giấy xác nhận nhân khẩu.',
 7, 1, NULL, 1, NOW(), NOW()),
(8, 'DDK2026008', '2026-11-20 14:05:00', 2, 'Cho duyet',
 NULL, 6, 2, NULL, NULL, NOW(), NOW()),
(9, 'DDK2026009', '2026-11-22 09:30:00', 1, 'Cho duyet',
 NULL, 7, 2, NULL, NULL, NOW(), NOW());

-- HOP DONG: chen sau khi sinh_vien, phong, quan_ly va don_dang_ky da co du lieu.
-- Moi don da duyet tuong ung 1 hop dong (don_dang_ky_id la UNIQUE).
-- Hop dong 6 da thanh ly (sinh vien SV2025012 roi KTX ngay 15/09/2026).
INSERT INTO hop_dong (
    id,
    ma_hop_dong,
    ngay_ky,
    ngay_bat_dau,
    ngay_ket_thuc,
    ngay_thanh_ly,
    tien_coc,
    gia_phong,
    trang_thai,
    file_hop_dong,
    ghi_chu,
    sinh_vien_id,
    phong_id,
    quan_ly_id,
    don_dang_ky_id,
    created_at,
    updated_at
)
VALUES
(
    1,
    'HDKTX2026001',
    '2026-08-01',
    '2026-08-01',
    '2027-01-31',
    NULL,
    1200000.00,
    1200000.00,
    'Dang hieu luc',
    NULL,
    'Hợp đồng lưu trú học kỳ 1 năm học 2026-2027',
    1,
    1,
    1,
    1,
    NOW(),
    NOW()
),
(
    2,
    'HDKTX2026002',
    '2026-08-05',
    '2026-08-05',
    '2027-01-31',
    NULL,
    1200000.00,
    1200000.00,
    'Dang hieu luc',
    NULL,
    'Hợp đồng lưu trú học kỳ 1 năm học 2026-2027',
    2,
    3,
    1,
    2,
    NOW(),
    NOW()
),
(
    3,
    'HDKTX2026003',
    '2026-08-05',
    '2026-08-05',
    '2027-01-31',
    NULL,
    1200000.00,
    1200000.00,
    'Dang hieu luc',
    NULL,
    'Hợp đồng lưu trú học kỳ 1 năm học 2026-2027',
    3,
    3,
    1,
    3,
    NOW(),
    NOW()
),
(
    4,
    'HDKTX2026004',
    '2026-08-06',
    '2026-08-06',
    '2027-01-31',
    NULL,
    1800000.00,
    1800000.00,
    'Dang hieu luc',
    NULL,
    'Hợp đồng lưu trú học kỳ 1 năm học 2026-2027',
    4,
    4,
    2,
    4,
    NOW(),
    NOW()
),
(
    5,
    'HDKTX2026005',
    '2026-08-06',
    '2026-08-06',
    '2027-01-31',
    NULL,
    1800000.00,
    1800000.00,
    'Dang hieu luc',
    NULL,
    'Hợp đồng lưu trú học kỳ 1 năm học 2026-2027',
    5,
    4,
    2,
    5,
    NOW(),
    NOW()
),
(
    6,
    'HDKTX2026006',
    '2026-08-03',
    '2026-08-03',
    '2027-01-31',
    '2026-09-15',
    900000.00,
    900000.00,
    'Da thanh ly',
    NULL,
    'Đã thanh lý ngày 15/09/2026 theo yêu cầu của sinh viên, đã hoàn trả tiền cọc.',
    8,
    2,
    1,
    6,
    NOW(),
    NOW()
);

-- YEU CAU ROI KTX
-- nguoi_tao_id la tai_khoan.id cua sinh vien gui yeu cau
-- nguoi_xac_nhan_id la quan_ly.id (de NULL khi con cho xu ly)
INSERT INTO yeu_cau_roi_ktx
(id, ma_yeu_cau, ngay_gui_yeu_cau_roi, ly_do, trang_thai,
 nguoi_tao_id, nguoi_xac_nhan_id, sinh_vien_id,
 created_at, updated_at)
VALUES
(1, 'YCR2026001', '2026-09-05',
 'Chuyển ra ngoài thuê trọ gần nơi thực tập.',
 'Da xac nhan', 10, 1, 8, NOW(), NOW()),
(2, 'YCR2026002', '2026-10-12',
 'Muốn chuyển ra ngoài ở cùng người thân.',
 'Tu choi', 7, 2, 5, NOW(), NOW()),
(3, 'YCR2026003', '2026-11-18',
 'Xin tạm rời KTX hết học kỳ để về quê điều trị bệnh.',
 'Cho xu ly', 5, NULL, 3, NOW(), NOW());

-- KY LUAT
INSERT INTO ky_luat
(id, ma_vi_pham, ten_vi_pham, ngay_vi_pham, hinh_thuc_xu_ly,
 muc_phat, minh_chung, trang_thai,
 sinh_vien_id, quan_ly_id, created_at, updated_at)
VALUES
(1, 'VP2026001', 'Hút thuốc lá trong phòng ở', '2026-08-25',
 'Phạt tiền', 300000.00, NULL, 'Da xu ly',
 8, 1, NOW(), NOW()),
(2, 'VP2026002', 'Về KTX sau giờ giới nghiêm', '2026-09-12',
 'Nhắc nhở bằng văn bản', 0.00, NULL, 'Da xu ly',
 3, 1, NOW(), NOW()),
(3, 'VP2026003', 'Sử dụng bếp điện trong phòng', '2026-10-03',
 'Phạt tiền và thu giữ thiết bị', 200000.00, NULL, 'Da xu ly',
 2, 1, NOW(), NOW()),
(4, 'VP2026004', 'Gây mất trật tự sau 23h00', '2026-11-07',
 'Khiển trách trước toàn phòng', 0.00, NULL, 'Da ghi nhan',
 5, 2, NOW(), NOW());

-- THONG BAO
INSERT INTO thong_bao
(id, ma_thong_bao, tieu_de, noi_dung, doi_tuong_nhan,
 ngay_tao, trang_thai, quan_ly_id, created_at, updated_at)
VALUES
(1, 'TB001',
 'Thông báo đóng tiền phòng và điện nước',
 'Sinh viên vui lòng thanh toán hóa đơn trước ngày 10 hàng tháng.',
 'Sinh vien', NOW(), 'Hien thi', 1, NOW(), NOW()),
(2, 'TB002',
 'Lịch ghi chỉ số điện nước hằng tháng',
 'Ban quản lý ghi chỉ số điện, nước vào sáng ngày 01 hằng tháng. Sinh viên vui lòng để phòng mở hoặc có mặt để nhân viên ghi chỉ số.',
 'Sinh vien', '2026-09-28 08:00:00', 'Hien thi', 1, NOW(), NOW()),
(3, 'TB003',
 'Thông báo bảo trì Phòng B201',
 'Phòng B201 tạm ngừng sử dụng để sửa chữa trần nhà. Thời gian hoàn thành dự kiến sẽ được thông báo sau.',
 'Sinh vien', '2026-11-10 14:00:00', 'Hien thi', 2, NOW(), NOW()),
(4, 'TB004',
 'Mở đợt đăng ký ở KTX học kỳ 2 năm học 2026-2027',
 'Đợt đăng ký mở từ ngày 15/11/2026 đến hết ngày 15/12/2026. Sinh viên có nhu cầu vui lòng nộp đơn trực tuyến trên hệ thống.',
 'Tat ca', '2026-11-14 09:00:00', 'Hien thi', 1, NOW(), NOW()),
(5, 'TB005',
 'Kế hoạch kiểm tra an toàn phòng cháy chữa cháy',
 'Ban quản lý sẽ kiểm tra thiết bị phòng cháy chữa cháy tại các tòa nhà. Lịch cụ thể sẽ được thông báo sau.',
 'Tat ca', '2026-11-25 16:00:00', 'An', 1, NOW(), NOW());

-- SU CO
-- Du 4 trang thai: Chua xu ly / Da tiep nhan / Dang xu ly / Da hoan thanh
-- sinh_vien_id = NULL khi su co do quan ly tu phat hien.
INSERT INTO su_co
(id, ma_su_co, loai_su_co, vi_tri, mo_ta, muc_do_uu_tien,
 anh_minh_hoa, ghi_chu_xu_ly, ngay_bao_cao, ngay_hoan_thanh,
 trang_thai, phong_id, sinh_vien_id, quan_ly_id,
 created_at, updated_at)
VALUES
(1, 'SC2026001', 'Điện', 'Phòng 303 - ổ cắm cạnh giường',
 'Ổ cắm bị chập cháy, không có điện sử dụng.', 'Cao',
 NULL, 'Đã thay ổ cắm mới và kiểm tra an toàn điện.',
 '2026-09-10 20:15:00', '2026-09-11 09:30:00',
 'Da hoan thanh', 1, 1, 1, NOW(), NOW()),
(2, 'SC2026002', 'Cơ sở vật chất', 'Phòng B201 - trần nhà',
 'Trần nhà bị thấm dột khi trời mưa, sơn bong tróc.', 'Cao',
 NULL, 'Đã đóng phòng để sửa chữa, chưa bố trí sinh viên vào ở.',
 '2026-11-10 10:00:00', NULL,
 'Dang xu ly', 5, NULL, 2, NOW(), NOW()),
(3, 'SC2026003', 'Nước', 'Phòng 201 - nhà vệ sinh',
 'Vòi nước rò rỉ liên tục.', 'Trung binh',
 NULL, 'Kỹ thuật đã kiểm tra, đang chờ thay linh kiện.',
 '2026-11-20 08:40:00', NULL,
 'Dang xu ly', 3, 2, 1, NOW(), NOW()),
(4, 'SC2026004', 'Nội thất', 'Phòng B101 - giường tầng',
 'Giường tầng trên bị lỏng chân, rung lắc khi nằm.', 'Cao',
 NULL, 'Đã tiếp nhận, dự kiến sửa trong tuần.',
 '2026-11-23 19:05:00', NULL,
 'Da tiep nhan', 4, 4, 2, NOW(), NOW()),
(5, 'SC2026005', 'Internet', 'Phòng 303',
 'Wifi chập chờn, thường xuyên mất kết nối vào buổi tối.', 'Thap',
 NULL, NULL,
 '2026-11-25 21:10:00', NULL,
 'Chua xu ly', 1, 1, NULL, NOW(), NOW());

-- CHI SO DIEN NUOC
-- Ghi vao sang ngay 01 hang thang, dung de lap hoa don cung ngay.
-- Chi so cu cua ky sau = chi so moi cua ky truoc.
INSERT INTO chi_so_dien_nuoc
(id, ma_chi_so, ngay_ghi,
 chi_so_dien_cu, chi_so_dien_moi,
 chi_so_nuoc_cu, chi_so_nuoc_moi,
 ma_phong, nguoi_cap_nhat, phong_id,
 created_at, updated_at)
VALUES
(1, 'CS202610_303', '2026-10-01 08:00:00',
 1236, 1282, 89, 94,
 'P303', 'Trần Minh Quân', 1, NOW(), NOW()),
(2, 'CS202611_303', '2026-11-01 08:00:00',
 1282, 1322, 94, 99,
 'P303', 'Trần Minh Quân', 1, NOW(), NOW()),
(3, 'CS202610_201', '2026-10-01 08:20:00',
 560, 650, 20, 28,
 'P201', 'Trần Minh Quân', 3, NOW(), NOW()),
(4, 'CS202611_201', '2026-11-01 08:20:00',
 650, 725, 28, 35,
 'P201', 'Trần Minh Quân', 3, NOW(), NOW()),
(5, 'CS202610_B101', '2026-10-01 08:40:00',
 300, 375, 10, 15,
 'PB101', 'Lê Thị Hương', 4, NOW(), NOW()),
(6, 'CS202611_B101', '2026-11-01 08:40:00',
 375, 460, 15, 21,
 'PB101', 'Lê Thị Hương', 4, NOW(), NOW());

-- HOA DON
-- Moi phong 1 hoa don / thang, xuat cho truong phong.
-- tien_dien = (chi_so_dien_moi - chi_so_dien_cu) x 3500
-- tien_nuoc = (chi_so_nuoc_moi - chi_so_nuoc_cu) x 12000
-- tong_tien = tien_dien + tien_nuoc + tien_phong
INSERT INTO hoa_don
(id, ma_hoa_don, loai_hoa_don, ky_thanh_toan,
 tien_dien, tien_nuoc, tien_phong, tong_tien,
 ngay_phat_hanh, han_thanh_toan, trang_thai,
 ma_giao_dich, so_tien, phuong_thuc, ngay_thanh_toan,
 anh_chung_tu, sinh_vien_id, phong_id,
 created_at, updated_at)
VALUES
(1, 'HD202611_303', 'Tong hop', '11/2026',
 140000.00, 60000.00, 1200000.00, 1400000.00,
 '2026-11-01', '2026-11-10', 'Chua thanh toan',
 NULL, 1400000.00, NULL, NULL, NULL,
 1, 1, NOW(), NOW()),
(2, 'HD202610_303', 'Tong hop', '10/2026',
 161000.00, 60000.00, 1200000.00, 1421000.00,
 '2026-10-01', '2026-10-10', 'Da thanh toan',
 'FT26100500123', 1421000.00, 'Chuyen khoan', '2026-10-05 19:30:00', NULL,
 1, 1, NOW(), NOW()),
(3, 'HD202610_201', 'Tong hop', '10/2026',
 315000.00, 96000.00, 1200000.00, 1611000.00,
 '2026-10-01', '2026-10-10', 'Da thanh toan',
 NULL, 1611000.00, 'Tien mat', '2026-10-08 10:15:00', NULL,
 2, 3, NOW(), NOW()),
(4, 'HD202611_201', 'Tong hop', '11/2026',
 262500.00, 84000.00, 1200000.00, 1546500.00,
 '2026-11-01', '2026-11-10', 'Chua thanh toan',
 NULL, 1546500.00, NULL, NULL, NULL,
 2, 3, NOW(), NOW()),
(5, 'HD202610_B101', 'Tong hop', '10/2026',
 262500.00, 60000.00, 1800000.00, 2122500.00,
 '2026-10-01', '2026-10-10', 'Da thanh toan',
 'FT26100900456', 2122500.00, 'Chuyen khoan', '2026-10-09 08:45:00', NULL,
 4, 4, NOW(), NOW()),
(6, 'HD202611_B101', 'Tong hop', '11/2026',
 297500.00, 72000.00, 1800000.00, 2169500.00,
 '2026-11-01', '2026-11-10', 'Da thanh toan',
 'FT26110600789', 2169500.00, 'Chuyen khoan', '2026-11-06 20:10:00', NULL,
 4, 4, NOW(), NOW());

-- =====================================================
-- 19. KIEM TRA DU LIEU
-- =====================================================

-- SELECT * FROM toa_nha;
-- SELECT * FROM tang;
-- SELECT * FROM loai_phong;
-- SELECT * FROM phong;
-- SELECT * FROM sinh_vien;
-- SELECT * FROM quan_ly;
-- SELECT * FROM tai_khoan;
-- SELECT * FROM dot_dang_ky;
-- SELECT * FROM don_dang_ky;
-- SELECT * FROM hop_dong;
-- SELECT * FROM yeu_cau_roi_ktx;
-- SELECT * FROM ky_luat;
-- SELECT * FROM thong_bao;
-- SELECT * FROM su_co;
-- SELECT * FROM chi_so_dien_nuoc;
-- SELECT * FROM gia_tien;
-- SELECT * FROM hoa_don;

-- Kiem tra so_nguoi_hien_tai co khop so sinh vien thuc te trong phong:
-- SELECT p.ma_phong, p.suc_chua, p.so_nguoi_hien_tai,
--        COUNT(s.id) AS so_sv_thuc_te, p.trang_thai
-- FROM phong p
-- LEFT JOIN sinh_vien s ON s.phong_id = p.id
-- GROUP BY p.id, p.ma_phong, p.suc_chua, p.so_nguoi_hien_tai, p.trang_thai;

-- Xem hop dong kem sinh vien, phong va don dang ky:
-- SELECT h.ma_hop_dong, sv.ho_va_ten, p.ma_phong, d.ma_don, h.trang_thai
-- FROM hop_dong h
-- LEFT JOIN sinh_vien sv ON sv.id = h.sinh_vien_id
-- LEFT JOIN phong p ON p.id = h.phong_id
-- LEFT JOIN don_dang_ky d ON d.id = h.don_dang_ky_id;
