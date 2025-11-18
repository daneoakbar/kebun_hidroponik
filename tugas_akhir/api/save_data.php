<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

// Terima data dari POST atau GET
$ph = null;
$tds = null;
$relay1 = 0;
$relay2 = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ph = isset($_POST['ph']) ? floatval($_POST['ph']) : null;
    $tds = isset($_POST['tds']) ? floatval($_POST['tds']) : null;
    $relay1 = isset($_POST['relay1']) ? (intval($_POST['relay1']) ? 1 : 0) : 0;
    $relay2 = isset($_POST['relay2']) ? (intval($_POST['relay2']) ? 1 : 0) : 0;
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $ph = isset($_GET['ph']) ? floatval($_GET['ph']) : null;
    $tds = isset($_GET['tds']) ? floatval($_GET['tds']) : null;
    $relay1 = isset($_GET['relay1']) ? (intval($_GET['relay1']) ? 1 : 0) : 0;
    $relay2 = isset($_GET['relay2']) ? (intval($_GET['relay2']) ? 1 : 0) : 0;
}

// Koneksi database
$conn = new mysqli("localhost", "root", "", "hidroponik_db");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB error"]);
    exit;
}

if ($ph === null || $tds === null) {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
    exit;
}

// Logika fuzzy output
$fuzzy_output = "Normal";
$tds_abnormal = ($tds < 550 || $tds > 1200);
$ph_abnormal = ($ph < 5.5 || $ph > 7.5);

if ($tds_abnormal && $ph_abnormal) {
    $fuzzy_output = "Kedua sensor tidak normal";
} elseif ($tds_abnormal) {
    $fuzzy_output = "TDS tidak normal";
} elseif ($ph_abnormal) {
    $fuzzy_output = "pH tidak normal";
}

// Simpan ke database — termasuk relay1 & relay2
$stmt = $conn->prepare("INSERT INTO sensor_data (tds, ph, relay1, relay2, fuzzy_output) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("dddds", $tds, $ph, $relay1, $relay2, $fuzzy_output);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Data tersimpan",
        "fuzzy" => $fuzzy_output,
        "relay1" => $relay1,
        "relay2" => $relay2
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal simpan data"]);
}

$stmt->close();
$conn->close();
?>