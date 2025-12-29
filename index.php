<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/config/db.php";

// totals
$players_count = $conn->query("SELECT COUNT(*) AS c FROM players")->fetch_assoc()['c'];
$teams_count   = $conn->query("SELECT COUNT(*) AS c FROM teams")->fetch_assoc()['c'];
$matches_count = $conn->query("SELECT COUNT(*) AS c FROM matches")->fetch_assoc()['c'];

// recent matches (last 5)
$recent = $conn->query("
    SELECT m.match_date,
           th.team_name AS home_name,
           ta.team_name AS away_name,
           m.home_score,
           m.away_score
    FROM matches m
    JOIN teams th ON m.home_team_id = th.team_id
    JOIN teams ta ON m.away_team_id = ta.team_id
    ORDER BY m.match_date DESC, m.match_id DESC
    LIMIT 5
");

include "includes/header.php";
?>

<div class="card-grid mb-4">
  <div class="stat-card">
    <div class="stat-label">Total Players</div>
    <div class="stat-value"><?= (int)$players_count; ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Teams</div>
    <div class="stat-value"><?= (int)$teams_count; ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Matches</div>
    <div class="stat-value"><?= (int)$matches_count; ?></div>
  </div>
</div>

<div class="card-grid">
  <div class="panel-card">
    <h3>Quick Actions</h3>
    <div class="quick-actions mt-3">
      <a href="modules/module1/players.php" class="btn-block btn-blue text-center text-decoration-none">
        Add Player
      </a>
      <a href="modules/module1/teams.php" class="btn-block btn-orange text-center text-decoration-none">
        Add Team
      </a>
      <a href="modules/module1/match_stats.php" class="btn-block btn-green text-center text-decoration-none">
        Record Match
      </a>
      <a href="modules/module2/team_analytics.php" class="btn-block btn-gray text-center text-decoration-none">
        View Analytics
      </a>
    </div>
  </div>

  <div class="panel-card">
    <h3>Recent Matches</h3>
    <?php if ($recent->num_rows === 0): ?>
      <p class="mt-3 text-muted">No matches recorded yet.</p>
    <?php else: ?>
      <table class="table mt-3">
        <thead>
          <tr>
            <th>Date</th><th>Home</th><th>Score</th><th>Away</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($m = $recent->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($m['match_date']); ?></td>
              <td><?= htmlspecialchars($m['home_name']); ?></td>
              <td><?= (int)$m['home_score']; ?> - <?= (int)$m['away_score']; ?></td>
              <td><?= htmlspecialchars($m['away_name']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php include "includes/footer.php"; ?>
