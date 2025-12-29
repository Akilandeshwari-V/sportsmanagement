<?php
// show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// DELETE match (optional, for cleanup)
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM matches WHERE match_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: match_stats.php");
    exit;
}

// LOAD teams for dropdowns
$teams = $conn->query("SELECT team_id, team_name FROM teams ORDER BY team_name ASC");

// HANDLE Save Match
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $home_team = (int) ($_POST['home_team'] ?? 0);
    $away_team = (int) ($_POST['away_team'] ?? 0);
    $home_score = (int) ($_POST['home_score'] ?? 0);
    $away_score = (int) ($_POST['away_score'] ?? 0);
    $match_date = $_POST['match_date'] ?? date('Y-m-d');

    // basic validation: two different teams
    if ($home_team > 0 && $away_team > 0 && $home_team !== $away_team) {
        $stmt = $conn->prepare(
            "INSERT INTO matches (home_team_id, away_team_id, home_score, away_score, match_date)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iiiis", $home_team, $away_team, $home_score, $away_score, $match_date);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: match_stats.php");
    exit;
}

// LOAD recent matches
$matches = $conn->query(
    "SELECT m.match_id, m.match_date,
            th.team_name AS home_name,
            ta.team_name AS away_name,
            m.home_score, m.away_score
     FROM matches m
     JOIN teams th ON m.home_team_id = th.team_id
     JOIN teams ta ON m.away_team_id = ta.team_id
     ORDER BY m.match_date DESC, m.match_id DESC"
);

include "../../includes/header.php";
?>

<h2>Match Stats</h2>
<p>Record and view match results (Module 1, Page 4).</p>

<div class="card-grid">
  <div class="panel-card">
    <h3>Record Match</h3>
    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label">Home Team</label>
        <select name="home_team" class="form-select" required>
          <option value="">Select home team</option>
          <?php while ($t = $teams->fetch_assoc()): ?>
            <option value="<?= $t['team_id']; ?>">
              <?= htmlspecialchars($t['team_name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <?php
      // reload teams result for away dropdown
      $teams = $conn->query("SELECT team_id, team_name FROM teams ORDER BY team_name ASC");
      ?>

      <div class="mb-3">
        <label class="form-label">Away Team</label>
        <select name="away_team" class="form-select" required>
          <option value="">Select away team</option>
          <?php while ($t = $teams->fetch_assoc()): ?>
            <option value="<?= $t['team_id']; ?>">
              <?= htmlspecialchars($t['team_name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Home Score</label>
        <input type="number" name="home_score" class="form-control" value="0" min="0">
      </div>

      <div class="mb-3">
        <label class="form-label">Away Score</label>
        <input type="number" name="away_score" class="form-control" value="0" min="0">
      </div>

      <div class="mb-3">
        <label class="form-label">Match Date</label>
        <input type="date" name="match_date" class="form-control"
               value="<?= date('Y-m-d'); ?>">
      </div>

      <button type="submit" class="btn btn-green btn-block">Save Match</button>
    </form>
  </div>

  <div class="panel-card">
    <h3>Recent Matches</h3>
    <table class="table">
      <thead>
        <tr>
          <th>Date</th><th>Home</th><th>Score</th><th>Away</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($matches->num_rows === 0): ?>
          <tr>
            <td colspan="5" class="text-muted">No matches recorded yet.</td>
          </tr>
        <?php else: ?>
          <?php while ($m = $matches->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($m['match_date']); ?></td>
              <td><?= htmlspecialchars($m['home_name']); ?></td>
              <td><?= (int)$m['home_score']; ?> - <?= (int)$m['away_score']; ?></td>
              <td><?= htmlspecialchars($m['away_name']); ?></td>
              <td>
                <a href="match_stats.php?delete=<?= $m['match_id']; ?>"
                   onclick="return confirm('Delete this match?');">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
