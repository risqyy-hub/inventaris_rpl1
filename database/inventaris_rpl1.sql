DROP DATABASE IF EXISTS inventaris_rpl1;
CREATE DATABASE inventaris_rpl1;
USE inventaris_rpl1;

-- =====================================
-- TABEL USER
-- =====================================

CREATE TABLE user (

    id_user INT AUTO_INCREMENT PRIMARY KEY,

    nama VARCHAR(100) NOT NULL,

    username VARCHAR(50) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    role ENUM(
        'admin',
        'user'
    ) NOT NULL

);

-- =====================================
-- TABEL BARANG
-- =====================================

CREATE TABLE barang (

    id_barang INT AUTO_INCREMENT PRIMARY KEY,

    nama_barang VARCHAR(100) NOT NULL,

    jumlah INT NOT NULL,

    kondisi_barang ENUM(
        'Baik',
        'Rusak'
    ) DEFAULT 'Baik',

    foto VARCHAR(255)

);

-- =====================================
-- TABEL PEMINJAMAN
-- =====================================

CREATE TABLE peminjaman (

    id_pinjam INT AUTO_INCREMENT PRIMARY KEY,

    id_user INT,

    id_barang INT,

    jumlah_pinjam INT,

    tanggal_pinjam DATE,

    jam_pinjam TIME,

    status_pinjam ENUM(
        'Dipinjam',
        'Dikembalikan'
    ) DEFAULT 'Dipinjam',

    status_admin ENUM(
        'Menunggu',
        'Disetujui',
        'Ditolak'
    ) DEFAULT 'Menunggu',

    tanggal_kembali DATE NULL,

    jam_kembali TIME NULL,

    FOREIGN KEY (id_user)
    REFERENCES user(id_user)
    ON DELETE CASCADE,

    FOREIGN KEY (id_barang)
    REFERENCES barang(id_barang)
    ON DELETE CASCADE

);

-- =====================================
-- TABEL PENGEMBALIAN
-- =====================================

CREATE TABLE pengembalian (

    id_kembali INT AUTO_INCREMENT PRIMARY KEY,

    id_pinjam INT,

    tanggal_kembali DATE,

    jam_kembali TIME,

    FOREIGN KEY (id_pinjam)
    REFERENCES peminjaman(id_pinjam)
    ON DELETE CASCADE

);

-- =====================================
-- TABEL REQUEST PENGEMBALIAN
-- =====================================

CREATE TABLE pengembalian_request (

    id_request INT AUTO_INCREMENT PRIMARY KEY,

    id_pinjam INT,

    tanggal_request DATE,

    jam_request TIME,

    status ENUM(
        'Menunggu',
        'Disetujui',
        'Ditolak'
    ) DEFAULT 'Menunggu',

    FOREIGN KEY (id_pinjam)
    REFERENCES peminjaman(id_pinjam)
    ON DELETE CASCADE

);

-- =====================================
-- STORED PROCEDURE PINJAM BARANG
-- =====================================

DELIMITER //

CREATE PROCEDURE pinjam_barang(

    IN p_id_user INT,
    IN p_id_barang INT,
    IN p_jumlah INT

)

BEGIN

    INSERT INTO peminjaman(

        id_user,
        id_barang,
        jumlah_pinjam,
        tanggal_pinjam,
        jam_pinjam

    )

    VALUES(

        p_id_user,
        p_id_barang,
        p_jumlah,
        CURDATE(),
        CURTIME()

    );

END //

DELIMITER ;

-- =====================================
-- FUNCTION STATUS BARANG
-- =====================================

DELIMITER //

CREATE FUNCTION status_barang(

    jumlah INT

)

RETURNS VARCHAR(20)

DETERMINISTIC

BEGIN

    DECLARE hasil VARCHAR(20);

    IF jumlah <= 0 THEN

        SET hasil = 'Habis';

    ELSE

        SET hasil = 'Tersedia';

    END IF;

    RETURN hasil;

END //

DELIMITER ;

-- =====================================
-- DATA ADMIN
-- username : admin
-- password : admin123
-- =====================================

INSERT INTO user(

    nama,
    username,
    password,
    role

)

VALUES(

    'Administrator',
    'admin',
    MD5('admin123'),
    'admin'

);

-- =====================================
-- DATA USER
-- username : user
-- password : user123
-- =====================================

INSERT INTO user(

    nama,
    username,
    password,
    role

)

VALUES(

    'Siswa',
    'user',
    MD5('user123'),
    'user'

);

-- =====================================
-- DATA BARANG AWAL
-- =====================================

INSERT INTO barang(

    nama_barang,
    jumlah,
    kondisi_barang,
    foto

)

VALUES

(
    'Laptop ASUS',
    10,
    'Baik',
    'laptop.jpg'
),

(
    'Proyektor Epson',
    5,
    'Baik',
    'proyektor.jpg'
),

(
    'Printer Canon',
    3,
    'Baik',
    'printer.jpg'
),

(
    'Handphone Samsung',
    8,
    'Baik',
    'handphone.jpg'
),

(
    'Speaker Aktif',
    6,
    'Baik',
    'speaker.jpg'
);

-- =====================================
-- VIEW LAPORAN PEMINJAMAN
-- =====================================

CREATE VIEW laporan_peminjaman AS

SELECT

    p.id_pinjam,

    u.nama,

    b.nama_barang,

    p.jumlah_pinjam,

    p.tanggal_pinjam,

    p.jam_pinjam,

    p.status_pinjam,

    p.status_admin,

    p.tanggal_kembali,

    p.jam_kembali

FROM peminjaman p

JOIN user u
ON p.id_user = u.id_user

JOIN barang b
ON p.id_barang = b.id_barang;

-- =====================================
-- SELESAI
-- =====================================