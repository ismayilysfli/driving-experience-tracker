<?php
require_once "includeDB.inc.php";
ensure_logged_in();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$required = [
    "date_of_drive",
    "start_time",
    "end_time",
    "distance_km",
    "fatigue_id",
    "traffic_id",
    "visibility_id",
    "weather_ids"
];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || $_POST[$field] === "" || (is_array($_POST[$field]) && count($_POST[$field]) === 0)) {
        die("Missing field: " . $field);
    }
}

$date_of_drive = $_POST["date_of_drive"];
$start_time = $_POST["start_time"];
$end_time = $_POST["end_time"];
$distance_km = $_POST["distance_km"];
$fatigue_id = $_POST["fatigue_id"];
$traffic_id = $_POST["traffic_id"];
$visibility_id = $_POST["visibility_id"];
$weather_ids = $_POST["weather_ids"];

try {
    $pdo->beginTransaction();
    $sql = "
        INSERT INTO driving_experiences 
        (date_of_drive, start_time, end_time, distance_km, fatigue_id, traffic_id, visibility_id)
        VALUES 
        (:date_of_drive, :start_time, :end_time, :distance_km, :fatigue_id, :traffic_id, :visibility_id)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":date_of_drive" => $date_of_drive,
        ":start_time" => $start_time,
        ":end_time" => $end_time,
        ":distance_km" => $distance_km,
        ":fatigue_id" => $fatigue_id,
        ":traffic_id" => $traffic_id,
        ":visibility_id" => $visibility_id
    ]);
    $experience_id = $pdo->lastInsertId();
    $sqlWeather = "
        INSERT INTO experience_weather (experience_id, weather_id)
        VALUES (:experience_id, :weather_id)
    ";
    $stmtWeather = $pdo->prepare($sqlWeather);
    foreach ($weather_ids as $weather_id) {
        $stmtWeather->execute([
            ":experience_id" => $experience_id,
            ":weather_id" => $weather_id
        ]);
    }
    $pdo->commit();
    header("Location: dashboard.php");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Database Error: " . $e->getMessage());
}
?>
