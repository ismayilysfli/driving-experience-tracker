<?php
require_once "includeDB.inc.php";
ensure_logged_in();

$where = [];
$params = [];

if (!empty($_GET['from_date'])) {
    $where[] = "de.date_of_drive >= :from_date";
    $params[':from_date'] = $_GET['from_date'];
}

if (!empty($_GET['to_date'])) {
    $where[] = "de.date_of_drive <= :to_date";
    $params[':to_date'] = $_GET['to_date'];
}

if (!empty($_GET['traffic_id'])) {
    $where[] = "de.traffic_id = :traffic_id";
    $params[':traffic_id'] = $_GET['traffic_id'];
}

if (!empty($_GET['visibility_id'])) {
    $where[] = "de.visibility_id = :visibility_id";
    $params[':visibility_id'] = $_GET['visibility_id'];
}

if (!empty($_GET['weather_ids']) && is_array($_GET['weather_ids'])) {
    $in = [];
    foreach ($_GET['weather_ids'] as $i => $wid) {
        $key = ":weather_$i";
        $in[] = $key;
        $params[$key] = $wid;
    }
    $where[] = "ew.weather_id IN (" . implode(",", $in) . ")";
}

$sql = "
    SELECT 
        de.experience_id,
        de.date_of_drive,
        de.start_time,
        de.end_time,
        de.distance_km,
        t.traffic_name,
        v.visibility_name,
        f.fatigue_level,
        GROUP_CONCAT(DISTINCT w.weather_name SEPARATOR ', ') AS weather_names
    FROM driving_experiences de
    JOIN traffic_conditions t ON de.traffic_id = t.traffic_id
    JOIN visibility_conditions v ON de.visibility_id = v.visibility_id
    JOIN fatigue_levels f ON de.fatigue_id = f.fatigue_id
    JOIN experience_weather ew ON de.experience_id = ew.experience_id
    JOIN weather_conditions w ON ew.weather_id = w.weather_id
";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " GROUP BY de.experience_id ORDER BY de.date_of_drive ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_km = 0;
$total_hours = 0;
$dates = [];
$km_values = [];
$hour_values = [];

foreach ($experiences as $exp) {
    $total_km += $exp['distance_km'];
    $start = strtotime($exp['start_time']);
    $end = strtotime($exp['end_time']);
    $hours = max(0, round(($end - $start) / 3600, 2));
    $total_hours += $hours;
    $dates[] = $exp['date_of_drive'];
    $km_values[] = $exp['distance_km'];
    $hour_values[] = $hours;
}

function countValues($rows, $field) {
    $counts = [];
    foreach ($rows as $r) {
        $values = explode(", ", $r[$field]);
        foreach ($values as $v) {
            if ($v === '') continue;
            if (!isset($counts[$v])) $counts[$v] = 0;
            $counts[$v]++;
        }
    }
    return $counts;
}

$weatherCounts = $experiences ? countValues($experiences, "weather_names") : [];
$trafficCounts = $experiences ? countValues($experiences, "traffic_name") : [];
$visibilityCounts = $experiences ? countValues($experiences, "visibility_name") : [];
$fatigueCounts = $experiences ? countValues($experiences, "fatigue_level") : [];

$trafficList = $pdo->query("SELECT traffic_id, traffic_name FROM traffic_conditions")->fetchAll();
$visibilityList = $pdo->query("SELECT visibility_id, visibility_name FROM visibility_conditions")->fetchAll();
$weatherList = $pdo->query("SELECT weather_id, weather_name FROM weather_conditions")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{font-family:Arial;background:linear-gradient(135deg,#6a11cb,#2575fc);padding:30px;margin:0}
.container{max-width:1200px;margin:auto;background:#fff;padding:24px;border-radius:14px;box-shadow:0 20px 60px rgba(0,0,0,.2)}
.topbar{display:flex;gap:12px;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:14px}
h2{margin:0}
.nav{display:flex;gap:10px;flex-wrap:wrap}
.btn{display:inline-block;padding:10px 12px;border-radius:10px;background:#2563eb;color:#fff;text-decoration:none;font-weight:800}
.btn.secondary{background:#ff5722}
.btn.ghost{background:#e2e8f0;color:#0f172a}
.btn:hover{filter:brightness(.96)}
.filters{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin:16px 0 18px}
.filters label{display:block;font-weight:800;margin-bottom:6px}
.filters input,.filters select{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:10px}
.filters .actions{display:flex;gap:10px;align-items:end}
.cards{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin:10px 0 18px}
.card{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:16px}
.card h3{margin:0 0 6px 0}
.big{font-size:26px;font-weight:900;margin:0}
.grid2{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin-top:14px}
.chartbox{height:320px}
.chartbox canvas{width:100% !important;height:100% !important}
.tablewrap{overflow:auto;margin-top:18px;border:1px solid #e2e8f0;border-radius:12px}
table{width:100%;border-collapse:collapse;min-width:900px}
th,td{padding:10px;border-bottom:1px solid #e2e8f0;text-align:center}
th{background:#2563eb;color:#fff;position:sticky;top:0}
.empty{background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;padding:12px;border-radius:12px;margin-top:16px;font-weight:800}
@media (max-width:900px){
  .cards{grid-template-columns:1fr}
  .grid2{grid-template-columns:1fr}
}
</style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h2>Driving Experiences Dashboard</h2>
        <div class="nav">
            <a class="btn ghost" href="landingPage.php">Home</a>
            <a class="btn secondary" href="driving_experience.php">Add Experience</a>
            <a class="btn ghost" href="<?= strtok($_SERVER['REQUEST_URI'], '?') ?>">Reset</a>

        </div>
    </div>

    <form method="get" class="filters">
        <div>
            <label>From</label>
            <input type="date" name="from_date" value="<?= $_GET['from_date'] ?? '' ?>">
        </div>
        <div>
            <label>To</label>
            <input type="date" name="to_date" value="<?= $_GET['to_date'] ?? '' ?>">
        </div>
        <div>
            <label>Traffic</label>
            <select name="traffic_id">
                <option value="">All</option>
                <?php foreach ($trafficList as $t): ?>
                    <option value="<?= $t['traffic_id'] ?>" <?= ($_GET['traffic_id'] ?? '') == $t['traffic_id'] ? 'selected' : '' ?>>
                        <?= $t['traffic_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Visibility</label>
            <select name="visibility_id">
                <option value="">All</option>
                <?php foreach ($visibilityList as $v): ?>
                    <option value="<?= $v['visibility_id'] ?>" <?= ($_GET['visibility_id'] ?? '') == $v['visibility_id'] ? 'selected' : '' ?>>
                        <?= $v['visibility_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Weather (multi)</label>
            <select name="weather_ids[]" multiple size="4">
                <?php foreach ($weatherList as $w): ?>
                    <option value="<?= $w['weather_id'] ?>" <?= in_array($w['weather_id'], $_GET['weather_ids'] ?? []) ? 'selected' : '' ?>>
                        <?= $w['weather_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="actions">
            <button class="btn" type="submit">Apply</button>
        </div>
    </form>

    <div class="cards">
        <div class="card">
            <h3>Total Kilometers</h3>
            <p class="big"><?= number_format($total_km, 2) ?></p>
        </div>
        <div class="card">
            <h3>Total Hours</h3>
            <p class="big"><?= number_format($total_hours, 2) ?></p>
        </div>
    </div>

    <?php if (!$experiences): ?>
        <div class="empty">No experiences found for the selected filters.</div>
    <?php else: ?>
        <div class="grid2">
            <div class="card chartbox"><canvas id="kmChart"></canvas></div>
            <div class="card chartbox"><canvas id="hourChart"></canvas></div>
        </div>

        <div class="grid2">
            <div class="card chartbox"><canvas id="weatherChart"></canvas></div>
            <div class="card chartbox"><canvas id="trafficChart"></canvas></div>
            <div class="card chartbox"><canvas id="visibilityChart"></canvas></div>
            <div class="card chartbox"><canvas id="fatigueChart"></canvas></div>
        </div>

        <div class="tablewrap">
            <table>
                <tr>
                    <th>Date</th><th>Start</th><th>End</th><th>Weather</th>
                    <th>Traffic</th><th>Visibility</th><th>Fatigue</th><th>Km</th>
                </tr>
                <?php foreach ($experiences as $e): ?>
                <tr>
                    <td><?= $e['date_of_drive'] ?></td>
                    <td><?= $e['start_time'] ?></td>
                    <td><?= $e['end_time'] ?></td>
                    <td><?= $e['weather_names'] ?></td>
                    <td><?= $e['traffic_name'] ?></td>
                    <td><?= $e['visibility_name'] ?></td>
                    <td><?= $e['fatigue_level'] ?></td>
                    <td><?= $e['distance_km'] ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
const chartBase = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: true } }
};

const labels = <?= json_encode($dates) ?>;
const kmValues = <?= json_encode($km_values) ?>;
const hourValues = <?= json_encode($hour_values) ?>;

<?php if ($experiences): ?>
new Chart(document.getElementById("kmChart"), {
  type: "line",
  data: { labels, datasets: [{ label: "Kilometers", data: kmValues }] },
  options: chartBase
});

new Chart(document.getElementById("hourChart"), {
  type: "line",
  data: { labels, datasets: [{ label: "Hours", data: hourValues }] },
  options: chartBase
});

function pie(id, data, title){
  new Chart(document.getElementById(id), {
    type: "pie",
    data: { labels: Object.keys(data), datasets: [{ data: Object.values(data) }] },
    options: { ...chartBase, plugins: { legend: { display: true }, title: { display: true, text: title } } }
  });
}

pie("weatherChart", <?= json_encode($weatherCounts) ?>, "Weather");
pie("trafficChart", <?= json_encode($trafficCounts) ?>, "Traffic");
pie("visibilityChart", <?= json_encode($visibilityCounts) ?>, "Visibility");
pie("fatigueChart", <?= json_encode($fatigueCounts) ?>, "Fatigue");
<?php endif; ?>
</script>
</body>
</html>
