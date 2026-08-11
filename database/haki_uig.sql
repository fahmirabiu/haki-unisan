-- ============================================================
-- Database Schema: HAKI UIG
-- Universitas Ichsan Gorontalo
-- ============================================================

CREATE DATABASE IF NOT EXISTS haki_uig
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE haki_uig;

-- ------------------------------------------------------------
-- Tabel: faculties
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS faculties (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode        VARCHAR(10)  NOT NULL UNIQUE,
    nama        VARCHAR(150) NOT NULL,
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: study_programs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS study_programs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    faculty_id  INT UNSIGNED NOT NULL,
    kode        VARCHAR(15)  NOT NULL,
    nama        VARCHAR(150) NOT NULL,
    jenjang     ENUM('D3','D4','S1','S2','S3','Profesi') NOT NULL DEFAULT 'S1',
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL,
    UNIQUE KEY uk_faculty_kode (faculty_id, kode),
    CONSTRAINT study_programs_faculty_id_fk
        FOREIGN KEY (faculty_id) REFERENCES faculties(id)
        ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama               VARCHAR(100) NOT NULL,
    email              VARCHAR(100) NOT NULL UNIQUE,
    password           VARCHAR(255) NOT NULL,
    role               ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
    nim_nidn           VARCHAR(20) NULL,
    faculty_id         INT UNSIGNED NULL,
    study_program_id   INT UNSIGNED NULL,
    is_active          TINYINT(1) NOT NULL DEFAULT 1,
    created_at         DATETIME NULL,
    updated_at         DATETIME NULL,
    CONSTRAINT users_faculty_id_fk
        FOREIGN KEY (faculty_id) REFERENCES faculties(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT users_study_program_id_fk
        FOREIGN KEY (study_program_id) REFERENCES study_programs(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: submissions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS submissions (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id            INT UNSIGNED NOT NULL,
    advisor_id         INT UNSIGNED NULL,
    study_program_id   INT UNSIGNED NULL,
    nomor_pengajuan    VARCHAR(30)  NOT NULL UNIQUE,
    judul              VARCHAR(255) NOT NULL,
    jenis_haki         ENUM('hak_cipta','paten','merek_dagang','desain_industri','rahasia_dagang') NOT NULL,
    deskripsi          TEXT NULL,
    file_path          VARCHAR(255) NULL,
    image_path         VARCHAR(255) NULL,
    status             ENUM('draft','diajukan','review_dosen','review_admin','revisi','disetujui','ditolak') NOT NULL DEFAULT 'draft',
    catatan_revisi     TEXT NULL,
    submitted_at       DATETIME NULL,
    approved_at        DATETIME NULL,
    created_at         DATETIME NULL,
    updated_at         DATETIME NULL,
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    CONSTRAINT submissions_user_id_fk
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE RESTRICT,
    CONSTRAINT submissions_advisor_id_fk
        FOREIGN KEY (advisor_id) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT submissions_study_program_id_fk
        FOREIGN KEY (study_program_id) REFERENCES study_programs(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: notifications
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notifications (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    submission_id   INT UNSIGNED NULL,
    title           VARCHAR(150) NOT NULL,
    message         TEXT NOT NULL,
    type            ENUM('info','success','warning','error') NOT NULL DEFAULT 'info',
    is_read         TINYINT(1) NOT NULL DEFAULT 0,
    read_at         DATETIME NULL,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    INDEX idx_user_read (user_id, is_read),
    CONSTRAINT notifications_user_id_fk
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT notifications_submission_id_fk
        FOREIGN KEY (submission_id) REFERENCES submissions(id)
        ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: submission_logs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS submission_logs (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    submission_id   INT UNSIGNED NOT NULL,
    user_id         INT UNSIGNED NOT NULL,
    action          ENUM('created','updated','submitted','reviewed','revision_requested','approved','rejected') NOT NULL,
    old_status      VARCHAR(30) NULL,
    new_status      VARCHAR(30) NULL,
    keterangan      TEXT NULL,
    created_at      DATETIME NULL,
    INDEX idx_submission_id (submission_id),
    CONSTRAINT submission_logs_submission_id_fk
        FOREIGN KEY (submission_id) REFERENCES submissions(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT submission_logs_user_id_fk
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Seed data (opsional — gunakan CI4 seeder untuk data aman)
-- php spark migrate
-- php spark db:seed FacultySeeder
-- php spark db:seed StudyProgramSeeder
-- php spark db:seed UserSeeder
-- ------------------------------------------------------------
