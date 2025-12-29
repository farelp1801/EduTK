-- =========================================================
-- EduTK Learning Platform schema & seed data
-- =========================================================

CREATE DATABASE IF NOT EXISTS edutk
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE edutk;

SET NAMES utf8mb4;
SET time_zone = '+07:00';

-- ------------------------------
-- Users
-- ------------------------------

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('learner', 'admin') NOT NULL DEFAULT 'learner',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (username, password_hash, role) VALUES
    ('admin', '$2y$10$k2ozshOMQRx2fdRBfzhGPeOUfOWlc7cHG7qHovjGWGwZVbqE8/xSq', 'admin');

-- Default admin password: Admin123!

-- ------------------------------
-- Categories
-- ------------------------------

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name, slug) VALUES
    ('Rangkaian Listrik', 'rangkaian-listrik'),
    ('Sistem Operasi', 'sistem-operasi'),
    ('Jaringan Komputer', 'jaringan-komputer'),
    ('Struktur Data', 'struktur-data');

-- ------------------------------
-- Videos / Learning modules
-- ------------------------------

CREATE TABLE IF NOT EXISTS videos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    embed_url VARCHAR(255) NOT NULL,
    thumbnail_url VARCHAR(255) NULL,
    duration_minutes TINYINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_videos_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO videos (category_id, title, slug, description, embed_url, thumbnail_url, duration_minutes) VALUES
    (
        (SELECT id FROM categories WHERE slug = 'rangkaian-listrik'),
        'Rangkaian Listrik: Pengantar Hukum Ohm',
        'rangkaian-listrik-hukum-ohm',
        'Memahami hubungan tegangan, arus, dan resistansi serta penerapannya pada rangkaian seri dan paralel.',
        'https://www.youtube.com/embed/W6TvgjUCeug',
        'assets/images/Rangkaian Listrik Dinamis.JPG',
        18
    ),
    (
        (SELECT id FROM categories WHERE slug = 'sistem-operasi'),
        'Sistem Operasi: Strategi CPU Scheduling',
        'sistem-operasi-cpu-scheduling',
        'Menjelaskan algoritma penjadwalan CPU seperti FCFS, SJF, Priority, dan Round Robin beserta studi kasusnya.',
        'https://www.youtube.com/embed/JDpLQeVivo0',
        'assets/images/scheduling_cpu.jpg',
        22
    ),
    (
        (SELECT id FROM categories WHERE slug = 'jaringan-komputer'),
        'Jaringan Komputer: Dasar Model TCP/IP',
        'jaringan-komputer-dasar-tcpip',
        'Menelusuri lima lapisan utama model TCP/IP dan fungsi protokol yang berjalan pada masing-masing lapisan.',
        'https://www.youtube.com/embed/lskz_ZUO61E',
        'assets/images/tcpip.jpg',
        16
    ),
    (
        (SELECT id FROM categories WHERE slug = 'struktur-data'),
        'Struktur Data: Algoritma Sorting Populer',
        'struktur-data-algoritma-sorting',
        'Membandingkan algoritma sorting (Bubble, Insertion, Merge, Quick) dan pemilihan algoritma yang tepat.',
        'https://www.youtube.com/embed/ZZuD6iUe3Pc',
        'assets/images/struktur data 1.JPG',
        20
    );

-- ------------------------------
-- Quiz Questions
-- ------------------------------

CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    video_id INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    question_order TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_questions_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Video 1 questions
INSERT INTO quiz_questions (video_id, question_text, question_order) VALUES
    ((SELECT id FROM videos WHERE slug = 'rangkaian-listrik-hukum-ohm'), 'Hukum Ohm menyatakan hubungan antara besaran apa saja?', 1),
    ((SELECT id FROM videos WHERE slug = 'rangkaian-listrik-hukum-ohm'), 'Simbol apa yang lazim digunakan untuk menyatakan resistansi?', 2),
    ((SELECT id FROM videos WHERE slug = 'rangkaian-listrik-hukum-ohm'), 'Bagaimana arus total pada rangkaian seri dengan dua resistor identik?', 3),
    ((SELECT id FROM videos WHERE slug = 'rangkaian-listrik-hukum-ohm'), 'Apa yang terjadi pada tegangan setiap resistor pada rangkaian paralel?', 4),
    ((SELECT id FROM videos WHERE slug = 'rangkaian-listrik-hukum-ohm'), 'Satuan SI untuk arus listrik adalah?', 5);

-- Video 2 questions
INSERT INTO quiz_questions (video_id, question_text, question_order) VALUES
    ((SELECT id FROM videos WHERE slug = 'sistem-operasi-cpu-scheduling'), 'Tujuan utama CPU scheduling adalah?', 1),
    ((SELECT id FROM videos WHERE slug = 'sistem-operasi-cpu-scheduling'), 'Algoritma mana yang memilih proses dengan CPU burst tersingkat?', 2),
    ((SELECT id FROM videos WHERE slug = 'sistem-operasi-cpu-scheduling'), 'Round Robin identik dengan konsep?', 3),
    ((SELECT id FROM videos WHERE slug = 'sistem-operasi-cpu-scheduling'), 'Starvation paling sering terjadi pada algoritma?', 4),
    ((SELECT id FROM videos WHERE slug = 'sistem-operasi-cpu-scheduling'), 'Istilah context switch mengacu pada?', 5);

-- Video 3 questions
INSERT INTO quiz_questions (video_id, question_text, question_order) VALUES
    ((SELECT id FROM videos WHERE slug = 'jaringan-komputer-dasar-tcpip'), 'Lapisan teratas pada model TCP/IP adalah?', 1),
    ((SELECT id FROM videos WHERE slug = 'jaringan-komputer-dasar-tcpip'), 'Alamat IP berada pada lapisan?', 2),
    ((SELECT id FROM videos WHERE slug = 'jaringan-komputer-dasar-tcpip'), 'Protokol yang memastikan pengiriman paket berurutan adalah?', 3),
    ((SELECT id FROM videos WHERE slug = 'jaringan-komputer-dasar-tcpip'), 'HTTP bekerja pada lapisan?', 4),
    ((SELECT id FROM videos WHERE slug = 'jaringan-komputer-dasar-tcpip'), 'Perangkat yang bekerja pada lapisan network adalah?', 5);

-- Video 4 questions
INSERT INTO quiz_questions (video_id, question_text, question_order) VALUES
    ((SELECT id FROM videos WHERE slug = 'struktur-data-algoritma-sorting'), 'Algoritma sorting sederhana dengan perbandingan pasangan berurutan adalah?', 1),
    ((SELECT id FROM videos WHERE slug = 'struktur-data-algoritma-sorting'), 'Algoritma sorting divide and conquer berikut yang memisah array menjadi dua bagian seimbang?', 2),
    ((SELECT id FROM videos WHERE slug = 'struktur-data-algoritma-sorting'), 'Kompleksitas waktu terburuk Quick Sort adalah?', 3),
    ((SELECT id FROM videos WHERE slug = 'struktur-data-algoritma-sorting'), 'Algoritma sorting yang stabil di bawah ini adalah?', 4),
    ((SELECT id FROM videos WHERE slug = 'struktur-data-algoritma-sorting'), 'Teknik mana yang paling efisien untuk data hampir terurut?', 5);

-- ------------------------------
-- Quiz Options
-- ------------------------------

CREATE TABLE IF NOT EXISTS quiz_options (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id INT UNSIGNED NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_options_question FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Prepare question references for readability
SET @video1 := (SELECT id FROM videos WHERE slug = 'rangkaian-listrik-hukum-ohm');
SET @video2 := (SELECT id FROM videos WHERE slug = 'sistem-operasi-cpu-scheduling');
SET @video3 := (SELECT id FROM videos WHERE slug = 'jaringan-komputer-dasar-tcpip');
SET @video4 := (SELECT id FROM videos WHERE slug = 'struktur-data-algoritma-sorting');

SET @video1_q1 := (SELECT id FROM quiz_questions WHERE video_id = @video1 AND question_order = 1);
SET @video1_q2 := (SELECT id FROM quiz_questions WHERE video_id = @video1 AND question_order = 2);
SET @video1_q3 := (SELECT id FROM quiz_questions WHERE video_id = @video1 AND question_order = 3);
SET @video1_q4 := (SELECT id FROM quiz_questions WHERE video_id = @video1 AND question_order = 4);
SET @video1_q5 := (SELECT id FROM quiz_questions WHERE video_id = @video1 AND question_order = 5);

SET @video2_q1 := (SELECT id FROM quiz_questions WHERE video_id = @video2 AND question_order = 1);
SET @video2_q2 := (SELECT id FROM quiz_questions WHERE video_id = @video2 AND question_order = 2);
SET @video2_q3 := (SELECT id FROM quiz_questions WHERE video_id = @video2 AND question_order = 3);
SET @video2_q4 := (SELECT id FROM quiz_questions WHERE video_id = @video2 AND question_order = 4);
SET @video2_q5 := (SELECT id FROM quiz_questions WHERE video_id = @video2 AND question_order = 5);

SET @video3_q1 := (SELECT id FROM quiz_questions WHERE video_id = @video3 AND question_order = 1);
SET @video3_q2 := (SELECT id FROM quiz_questions WHERE video_id = @video3 AND question_order = 2);
SET @video3_q3 := (SELECT id FROM quiz_questions WHERE video_id = @video3 AND question_order = 3);
SET @video3_q4 := (SELECT id FROM quiz_questions WHERE video_id = @video3 AND question_order = 4);
SET @video3_q5 := (SELECT id FROM quiz_questions WHERE video_id = @video3 AND question_order = 5);

SET @video4_q1 := (SELECT id FROM quiz_questions WHERE video_id = @video4 AND question_order = 1);
SET @video4_q2 := (SELECT id FROM quiz_questions WHERE video_id = @video4 AND question_order = 2);
SET @video4_q3 := (SELECT id FROM quiz_questions WHERE video_id = @video4 AND question_order = 3);
SET @video4_q4 := (SELECT id FROM quiz_questions WHERE video_id = @video4 AND question_order = 4);
SET @video4_q5 := (SELECT id FROM quiz_questions WHERE video_id = @video4 AND question_order = 5);

-- Video 1 options
INSERT INTO quiz_options (question_id, option_text, is_correct) VALUES
    (@video1_q1, 'Tegangan, arus, dan resistansi', 1),
    (@video1_q1, 'Daya, energi, dan tegangan', 0),
    (@video1_q1, 'Arus, daya, dan frekuensi', 0),
    (@video1_q1, 'Resistansi, induktansi, dan kapasitansi', 0),

    (@video1_q2, 'R', 1),
    (@video1_q2, 'I', 0),
    (@video1_q2, 'V', 0),
    (@video1_q2, 'P', 0),

    (@video1_q3, 'Arus sama di setiap titik rangkaian', 1),
    (@video1_q3, 'Arus terbagi rata di setiap cabang', 0),
    (@video1_q3, 'Arus lebih besar pada resistor terakhir', 0),
    (@video1_q3, 'Arus berubah sesuai tegangan', 0),

    (@video1_q4, 'Tegangan sama pada setiap cabang', 1),
    (@video1_q4, 'Tegangan bergantung pada resistansi', 0),
    (@video1_q4, 'Tegangan hanya muncul pada cabang terpendek', 0),
    (@video1_q4, 'Tegangan turun menjadi nol', 0),

    (@video1_q5, 'Ampere', 1),
    (@video1_q5, 'Volt', 0),
    (@video1_q5, 'Ohm', 0),
    (@video1_q5, 'Watt', 0);

-- Video 2 options
INSERT INTO quiz_options (question_id, option_text, is_correct) VALUES
    (@video2_q1, 'Mengoptimalkan penggunaan CPU', 1),
    (@video2_q1, 'Menambah jumlah CPU fisik', 0),
    (@video2_q1, 'Mengosongkan memori utama', 0),
    (@video2_q1, 'Mengendalikan perangkat I/O', 0),

    (@video2_q2, 'Shortest Job First', 1),
    (@video2_q2, 'First Come First Serve', 0),
    (@video2_q2, 'Priority Scheduling', 0),
    (@video2_q2, 'Multi-level Queue', 0),

    (@video2_q3, 'Time Quantum', 1),
    (@video2_q3, 'Prioritas statis', 0),
    (@video2_q3, 'Burst time terpanjang', 0),
    (@video2_q3, 'Penggunaan pointer eksekusi', 0),

    (@video2_q4, 'Priority Scheduling', 1),
    (@video2_q4, 'Round Robin', 0),
    (@video2_q4, 'FCFS', 0),
    (@video2_q4, 'Multilevel Feedback Queue', 0),

    (@video2_q5, 'Peralihan konteks CPU antar proses', 1),
    (@video2_q5, 'Penggantian halaman memori', 0),
    (@video2_q5, 'Proses menulis file', 0),
    (@video2_q5, 'Interupsi I/O berhasil', 0);

-- Video 3 options
INSERT INTO quiz_options (question_id, option_text, is_correct) VALUES
    (@video3_q1, 'Application layer', 1),
    (@video3_q1, 'Transport layer', 0),
    (@video3_q1, 'Network layer', 0),
    (@video3_q1, 'Link layer', 0),

    (@video3_q2, 'Network layer', 1),
    (@video3_q2, 'Transport layer', 0),
    (@video3_q2, 'Application layer', 0),
    (@video3_q2, 'Physical layer', 0),

    (@video3_q3, 'TCP', 1),
    (@video3_q3, 'UDP', 0),
    (@video3_q3, 'ICMP', 0),
    (@video3_q3, 'ARP', 0),

    (@video3_q4, 'Application layer', 1),
    (@video3_q4, 'Network layer', 0),
    (@video3_q4, 'Transport layer', 0),
    (@video3_q4, 'Link layer', 0),

    (@video3_q5, 'Router', 1),
    (@video3_q5, 'Switch Layer 2', 0),
    (@video3_q5, 'Repeater', 0),
    (@video3_q5, 'Access Point', 0);

-- Video 4 options
INSERT INTO quiz_options (question_id, option_text, is_correct) VALUES
    (@video4_q1, 'Bubble Sort', 1),
    (@video4_q1, 'Quick Sort', 0),
    (@video4_q1, 'Merge Sort', 0),
    (@video4_q1, 'Heap Sort', 0),

    (@video4_q2, 'Merge Sort', 1),
    (@video4_q2, 'Selection Sort', 0),
    (@video4_q2, 'Counting Sort', 0),
    (@video4_q2, 'Shell Sort', 0),

    (@video4_q3, 'O(n^2)', 1),
    (@video4_q3, 'O(n log n)', 0),
    (@video4_q3, 'O(n)', 0),
    (@video4_q3, 'O(1)', 0),

    (@video4_q4, 'Insertion Sort', 1),
    (@video4_q4, 'Quick Sort', 0),
    (@video4_q4, 'Heap Sort', 0),
    (@video4_q4, 'Selection Sort', 0),

    (@video4_q5, 'Insertion Sort', 1),
    (@video4_q5, 'Bubble Sort', 0),
    (@video4_q5, 'Merge Sort', 0),
    (@video4_q5, 'Heap Sort', 0);

-- ------------------------------
-- Quiz Attempts & Answers
-- ------------------------------

CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    video_id INT UNSIGNED NOT NULL,
    total_questions TINYINT UNSIGNED NOT NULL,
    correct_answers TINYINT UNSIGNED NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    duration_seconds INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_attempts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_attempts_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE,
    INDEX idx_attempts_user_created (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS quiz_attempt_answers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    selected_option_id INT UNSIGNED NULL,
    correct_option_id INT UNSIGNED NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_attempt_answers_attempt FOREIGN KEY (attempt_id) REFERENCES quiz_attempts(id) ON DELETE CASCADE,
    CONSTRAINT fk_attempt_answers_question FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE,
    CONSTRAINT fk_attempt_answers_selected FOREIGN KEY (selected_option_id) REFERENCES quiz_options(id) ON DELETE SET NULL,
    CONSTRAINT fk_attempt_answers_correct FOREIGN KEY (correct_option_id) REFERENCES quiz_options(id) ON DELETE SET NULL,
    INDEX idx_attempt_answers_attempt (attempt_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
