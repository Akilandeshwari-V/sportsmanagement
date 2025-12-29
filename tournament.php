Here is the **full `modules/module2/tournament.php`** with the Info box working:

```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// Calculate points per team (same logic as rankings)
$sql = "
    SELECT
        t.team_id,
        t.team_name,
        SUM(
            CASE
                WHEN (m.home_team_id = t.team_id AND m.home_score > m.away_score) OR
                     (m.away_team_id = t.team_id AND m.away_score > m.home_score)
                THEN 1 ELSE 0
            END
        ) AS W,
        SUM(
            CASE WHEN m.home_score = m.away_score AND m.match_id IS NOT NULL THEN 1 ELSE 0 END
        ) AS D
    FROM teams t
    LEFT JOIN matches m
      ON m.home_team_id = t.team_id OR m.away_team_id = t.team_id
    GROUP BY t.team_id, t.team_name
    ORDER BY t.team_name ASC
";

$res = $conn->query($sql);

$labels = [];
$points = [];

while ($row = $res->fetch_assoc()) {
    $labels[] = $row['team_name'];
    $pts = (int)$row['W'] * 3 + (int)$row['D'] * 1;
    $points[] = $pts;
}

// overall tournament stats for Info box
$totalTeams   = count($labels);
$maxPoints    = $points ? max($points) : 0;
$totalMatches = $conn->query("SELECT COUNT(*) AS c FROM matches")->fetch_assoc()['c'];

$labels_json = json_encode($labels);
$points_json = json_encode($points);

include "../../includes/header.php";
?>

<h2>Tournament Overview</h2>
<p>Points chart of all teams.</p>

<div class="card-grid">
  <div class="panel-card">
    <h3>Points Chart</h3>
    <canvas id="pointsChart" height="140"></canvas>
  </div>
  <div class="panel-card">
    <h3>Info</h3>
    <p>Total teams: <?= $totalTeams; ?></p>
    <p>Total matches played: <?= $totalMatches; ?></p>
    <p>Highest points: <?= $maxPoints; ?></p>
    <p>This chart shows current points from the standings table.</p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = <?= $labels_json ?>;
const dataPoints = <?= $points_json ?>;

const ctx = document.getElementById('pointsChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Points',
            data: dataPoints,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
</script>

<?php include "../../includes/footer.php"; ?>
```