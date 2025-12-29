<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// Calculate standings from matches
$sql = "
    SELECT
        t.team_id,
        t.team_name,
        SUM(CASE WHEN m.home_team_id = t.team_id OR m.away_team_id = t.team_id THEN 1 ELSE 0 END) AS MP,
        SUM(
            CASE
                WHEN (m.home_team_id = t.team_id AND m.home_score > m.away_score) OR
                     (m.away_team_id = t.team_id AND m.away_score > m.home_score)
                THEN 1 ELSE 0
            END
        ) AS W,
        SUM(
            CASE WHEN m.home_score = m.away_score AND m.match_id IS NOT NULL THEN 1 ELSE 0 END
        ) AS D,
        SUM(
            CASE
                WHEN (m.home_team_id = t.team_id AND m.home_score < m.away_score) OR
                     (m.away_team_id = t.team_id AND m.away_score < m.home_score)
                THEN 1 ELSE 0
            END
        ) AS L
    FROM teams t
    LEFT JOIN matches m
      ON m.home_team_id = t.team_id OR m.away_team_id = t.team_id
    GROUP BY t.team_id, t.team_name
";

$standings = $conn->query($sql);

include "../../includes/header.php";
?>

<h2>Rankings</h2>
<p>Live league table based on match results.</p>

<div class="panel-card">
  <table class="table">
    <thead>
      <tr>
        <th>#</th><th>Team</th><th>MP</th><th>W</th><th>D</th><th>L</th><th>Pts</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $pos = 1;
      while ($row = $standings->fetch_assoc()):
        $mp  = (int)$row['MP'];
        $w   = (int)$row['W'];
        $d   = (int)$row['D'];
        $l   = (int)$row['L'];
        $pts = $w * 3 + $d * 1;
      ?>
        <tr>
          <td><?= $pos++; ?></td>
          <td><?= htmlspecialchars($row['team_name']); ?></td>
          <td><?= $mp; ?></td>
          <td><?= $w; ?></td>
          <td><?= $d; ?></td>
          <td><?= $l; ?></td>
          <td><?= $pts; ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include "../../includes/footer.php"; ?>
