<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// DELETE team
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM teams WHERE team_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: teams.php");
    exit;
}

// LOAD team to edit
$edit_team = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    if ($id > 0) {
        $stmt = $conn->prepare(
            "SELECT team_id, team_name FROM teams WHERE team_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $edit_team = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// HANDLE Add / Update submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = isset($_POST['team_id']) ? (int)$_POST['team_id'] : 0;
    $team_name = $_POST['team_name'] ?? '';

    if ($team_name !== '') {
        if ($id > 0) {
            // update
            $stmt = $conn->prepare(
                "UPDATE teams SET team_name = ? WHERE team_id = ?"
            );
            $stmt->bind_param("si", $team_name, $id);
        } else {
            // insert
            $stmt = $conn->prepare(
                "INSERT INTO teams (team_name) VALUES (?)"
            );
            $stmt->bind_param("s", $team_name);
        }
        $stmt->execute();
        $stmt->close();
    }

    header("Location: teams.php");
    exit;
}

// Load teams
$result = $conn->query(
    "SELECT team_id, team_name
     FROM teams
     ORDER BY team_id DESC"
);

include "../../includes/header.php";
?>

<h2>Teams</h2>
<p>Manage teams (Module 1, Page 3).</p>

<div class="card-grid">
  <div class="panel-card">
    <h3><?= $edit_team ? 'Edit Team' : 'Add Team'; ?></h3>
    <form method="post" action="">
      <input type="hidden" name="team_id"
             value="<?= $edit_team['team_id'] ?? ''; ?>">

      <div class="mb-3">
        <label class="form-label">Team Name</label>
        <input type="text" name="team_name" class="form-control" required
               value="<?= $edit_team['team_name'] ?? ''; ?>">
      </div>

      <button type="submit" class="btn btn-orange btn-block">
        <?= $edit_team ? 'Update Team' : 'Save Team'; ?>
      </button>
    </form>
  </div>

  <div class="panel-card">
    <h3>Existing Teams</h3>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th><th>Team Name</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['team_id']; ?></td>
            <td><?= htmlspecialchars($row['team_name']); ?></td>
            <td>
              <a href="teams.php?edit=<?= $row['team_id']; ?>">Edit</a> |
              <a href="teams.php?delete=<?= $row['team_id']; ?>"
                 onclick="return confirm('Delete this team?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
