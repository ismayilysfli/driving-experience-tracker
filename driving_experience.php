<?php 
require_once "includeDB.inc.php";
ensure_logged_in();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Driving Experience</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        select, input, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #aaa;
        }
        button {
            background: #ff5722;
            color: white;
            margin-top: 20px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #e64a19;
        }

        .weather-group {
            margin-top: 8px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            max-height: 160px;
            overflow-y: auto;
        }
        .weather-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 6px 0;
            font-weight: normal;
        }
        .weather-option input {
            width: auto;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Driving Experience</h2>

    <form action="driving_experience_process.php" method="post">

        <label>Date of Drive:</label>
        <input type="date" name="date_of_drive" value="<?= date('Y-m-d') ?>" required>

        <label>Start Time:</label>
        <input type="time" name="start_time" value="<?= date('H:i') ?>" required>

        <label>End Time:</label>
        <input type="time" name="end_time" required>

        <label>Distance (km):</label>
        <input type="number" step="0.1" min="0.1" inputmode="decimal" name="distance_km" required>

        <label>Fatigue Level:</label>
        <select name="fatigue_id" required>
            <option value="">Choose fatigue level</option>
            <?php
            $stmt = $pdo->query("SELECT fatigue_id, fatigue_level FROM fatigue_levels");
            while ($row = $stmt->fetch()) {
                echo "<option value='{$row['fatigue_id']}'>{$row['fatigue_level']}</option>";
            }
            ?>
        </select>

        <label>Traffic Condition:</label>
        <select name="traffic_id" required>
            <option value="">Choose traffic condition</option>
            <?php
            $stmt = $pdo->query("SELECT traffic_id, traffic_name FROM traffic_conditions");
            while ($row = $stmt->fetch()) {
                echo "<option value='{$row['traffic_id']}'>{$row['traffic_name']}</option>";
            }
            ?>
        </select>

        <label>Visibility Condition:</label>
        <select name="visibility_id" required>
            <option value="">Choose visibility condition</option>
            <?php
            $stmt = $pdo->query("SELECT visibility_id, visibility_name FROM visibility_conditions");
            while ($row = $stmt->fetch()) {
                echo "<option value='{$row['visibility_id']}'>{$row['visibility_name']}</option>";
            }
            ?>
        </select>

        <label>Weather Conditions:</label>
        <div class="weather-group">
            <?php
            $stmt = $pdo->query("SELECT weather_id, weather_name FROM weather_conditions");
            while ($row = $stmt->fetch()) {
                echo "
                    <label class='weather-option'>
                        <input type='checkbox' name='weather_ids[]' value='{$row['weather_id']}'>
                        {$row['weather_name']}
                    </label>
                ";
            }
            ?>
        </div>

        <button type="submit">Save Experience</button>
    </form>
</div>

</body>
</html>
