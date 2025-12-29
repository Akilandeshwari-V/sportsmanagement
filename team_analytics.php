<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// Teams for dropdown
$teams = $conn->query("SELECT team_id, team_name FROM teams ORDER BY team_name ASC");

$selected_id = isset($_GET['team_id']) ? (int)$_GET['team_id'] : 0;
$summary = null;
$matches = null;

if ($selected_id > 0) {
    // Summary (W/D/L)
    $sqlSummary = "
        SELECT
            SUM(
                CASE
                    WHEN (m.home_team_id = ? AND m.home_score > m.away_score) OR
                         (m.away_team_id = ? AND m.away_score > m.home_score)
                    THEN 1 ELSE 0
                END
            ) AS W,
            SUM(
                CASE WHEN m.home_score = m.away_score THEN 1 ELSE 0 END
            ) AS D,
            SUM(
                CASE
                    WHEN (m.home_team_id = ? AND m.home_score < m.away_score) OR
                         (m.away_team_id = ? AND m.away_score < m.home_score)
                    THEN 1 ELSE 0
                END
            ) AS L
        FROM matches m
        WHERE m.home_team_id = ? OR m.away_team_id = ?
    ";
    $stmt = $conn->prepare($sqlSummary);
    $stmt->bind_param(
        "iiiiii",
        $selected_id, $selected_id,
        $selected_id, $selected_id,
        $selected_id, $selected_id
    );
    $stmt->execute();
    $summary = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Match list
    $sqlMatches = "
        SELECT m.match_date,
               th.team_name AS home_name,
               ta.team_name AS away_name,
               m.home_score, m.away_score
        FROM matches m
        JOIN teams th ON m.home_team_id = th.team_id
        JOIN teams ta ON m.away_team_id = ta.team_id
        WHERE m.home_team_id = ? OR m.away_team_id = ?
        ORDER BY m.match_date DESC, m.match_id DESC
    ";
    $stmt = $conn->prepare($sqlMatches);
    $stmt->bind_param("ii", $selected_id, $selected_id);
    $stmt->execute();
    $matches = $stmt->get_result();
    $stmt->close();
}

include "../../includes/header.php";
?>

<h2>Team Analytics</h2>
<p>View performance of a single team (Module 2, Page 2).</p>

<div class="panel-card">
  <form method="get" action="">
    <div class="mb-3">
      <label class="form-label">Select Team</label>
      <select name="team_id" class="form-select" onchange="this.form.submit()">
        <option value="">Choose a team</option>
        <?php while ($t = $teams->fetch_assoc()): ?>
          <option value="<?= $t['team_id']; ?>"
            <?= $selected_id == $t['team_id'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($t['team_name']); ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </form>
</div>

<?php if ($selected_id > 0): ?>
  <div class="card-grid">
    <div class="panel-card">
      <h3>Summary</h3>
      <p>Wins: <?= (int)$summary['W']; ?></p>
      <p>Draws: <?= (int)$summary['D']; ?></p>
      <p>Losses: <?= (int)$summary['L']; ?></p>
    </div>

    <div class="panel-card">
      <h3>Matches</h3>
      <table class="table">
        <thead>
          <tr>
            <th>Date</th><th>Home</th><th>Score</th><th>Away</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($m = $matches->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($m['match_date']); ?></td>
              <td><?= htmlspecialchars($m['home_name']); ?></td>
              <td><?= (int)$m['home_score']; ?> - <?= (int)$m['away_score']; ?></td>
              <td><?= htmlspecialchars($m['away_name']); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php include "../../includes/footer.php"; ?>
