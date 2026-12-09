<?php
$host     = 'localhost';
$dbName   = 'jimenez2450362';
$username = 'jimenez2450362';
$password = 'jimenez2450362';

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        $pdoOptions
    );
} catch (PDOException $e) {
    try {
        $pdo = new PDO(
            "mysql:host=127.0.0.1;dbname=$dbName;charset=utf8mb4",
            $username,
            $password,
            $pdoOptions
        );
    } catch (PDOException $inner) {
        exit('Database connection failed. Check jimenez2450362 credentials in config.php.');
    }
}

// CREATE TABLE ONLY (No CREATE DATABASE / USE to avoid #1044 Access Denied)
$pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS permits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(20) NOT NULL,
    valid_from DATE NOT NULL,
    valid_until DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$rowCount = (int)$pdo->query("SELECT COUNT(*) FROM permits")->fetchColumn();
if ($rowCount === 0) {
    $pdo->exec(<<<'SQL'
INSERT INTO permits (owner_name, vehicle_plate, valid_from, valid_until) VALUES
('Quinn Navarro', 'GHI-2468', '2026-11-10', '2026-11-12'),
('Rafael Bautista', 'NAA-4821', '2026-12-01', '2026-12-15'),
('Clarissa Lim', 'ZXY-9034', '2026-12-05', '2027-01-05');
SQL);
}
