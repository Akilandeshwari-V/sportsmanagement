<?php
// show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// DELETE player
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM players WHERE player_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: players.php");
    exit;
}

// LOAD player to edit (for form)
$edit_player = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    if ($id > 0) {
        $stmt = $conn->prepare(
            "SELECT player_id, player_name, position, jersey_no, team_id
             FROM players WHERE player_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $edit_player = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// HANDLE Add / Update submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = isset($_POST['player_id']) ? (int)$_POST['player_id'] : 0;
    $player_name = trim($_POST['player_name'] ?? '');
    $position    = trim($_POST['position'] ?? '');
    $jersey_no   = (int)($_POST['jersey_no'] ?? 0);
    $team_id     = (int)($_POST['team_id'] ?? 0);

    if ($player_name !== '') {
        if ($id > 0) {
            // update existing player (no duplicate check here, you can add if you want)
            $stmt = $conn->prepare(
                "UPDATE players
                 SET player_name = ?, position = ?, jersey_no = ?, team_id = ?
                 WHERE player_id = ?"
            );
            $stmt->bind_param("ssiii", $player_name, $position, $jersey_no, $team_id, $id);
            $stmt->execute();
            $stmt->close();

        } else {
            // check duplicate: same name + jersey + team
            $check = $conn->prepare(
                "SELECT COUNT(*) AS c
                 FROM players
                 WHERE player_name = ? AND jersey_no = ? AND team_id = ?"
            );
            $check->bind_param("sii", $player_name, $jersey_no, $team_id);
            $check->execute();
            $dup = $check->get_result()->fetch_assoc()['c'] ?? 0;
            $check->close();

            if ($dup > 0) {
                header("Location: players.php?error=exists");
                exit;
            }

            // insert new player
            $stmt = $conn->prepare(
                "INSERT INTO players (player_name, position, jersey_no, team_id)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssii", $player_name, $position, $jersey_no, $team_id);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: players.php");
    exit;
}

// Load teams for the dropdown
$teams = $conn->query("SELECT team_id, team_name FROM teams ORDER BY team_name ASC");

// Read players with team name
$result = $conn->query(
    "SELECT p.player_id, p.player_name, p.position, p.jersey_no,
            t.team_name
     FROM players p
     LEFT JOIN teams t ON p.team_id = t.team_id
     ORDER BY p.player_id DESC"
);

include "../../includes/header.php";
?>

<h2>Players</h2>
<p>Manage players (Module 1, Page 2).</p>

<div class="card-grid">
  <div class="panel-card">
    <h3><?= $edit_player ? 'Edit Player' : 'Add Player'; ?></h3>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'exists'): ?>
      <div class="alert alert-warning">
        Player with same name, jersey number and team already exists.
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <input type="hidden" name="player_id"
             value="<?= $edit_player['player_id'] ?? ''; ?>">

      <div class="mb-3">
        <label class="form-label">Player Name</label>
        <input type="text" name="player_name" class="form-control" required
               value="<?= htmlspecialchars($edit_player['player_name'] ?? '', ENT_QUOTES); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Position</label>
        <input type="text" name="position" class="form-control"
               value="<?= htmlspecialchars($edit_player['position'] ?? '', ENT_QUOTES); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Jersey Number</label>
        <input type="number" name="jersey_no" class="form-control"
               value="<?= $edit_player['jersey_no'] ?? ''; ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Team</label>
        <select name="team_id" class="form-select">
          <option value="0">No team</option>
          <?php while ($t = $teams->fetch_assoc()): ?>
            <option value="<?= $t['team_id']; ?>"
              <?= isset($edit_player['team_id']) && $edit_player['team_id'] == $t['team_id'] ? 'selected' : ''; ?>>
              <?= htmlspecialchars($t['team_name'], ENT_QUOTES); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-blue btn-block">
        <?= $edit_player ? 'Update Player' : 'Save Player'; ?>
      </button>
    </form>
  </div>

  <div class="panel-card">
    <h3>Existing Players</h3>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Position</th><th>Jersey</th><th>Team</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['player_id']; ?></td>
            <td><?= htmlspecialchars($row['player_name'], ENT_QUOTES); ?></td>
            <td><?= htmlspecialchars($row['position'], ENT_QUOTES); ?></td>
            <td><?= $row['jersey_no']; ?></td>
            <td><?= htmlspecialchars($row['team_name'] ?? '', ENT_QUOTES); ?></td>
            <td>
              <a href="players.php?edit=<?= $row['player_id']; ?>">Edit</a> |
              <a href="players.php?delete=<?= $row['player_id']; ?>"
                 onclick="return confirm('Delete this player?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
