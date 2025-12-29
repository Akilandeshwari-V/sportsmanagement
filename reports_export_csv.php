<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../config/db.php";

// SAME QUERY AS reports.php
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

$result = $conn->query($sql);
if (!$result) {
    die("Query error: " . $conn->error);
}

// CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=standings.csv');

// open output
$out = fopen('php://output', 'w');

// header row
fputcsv($out, ['Team', 'Matches P', 'Wins', 'Draws', 'Losses', 'Points']);

// data rows
while ($row = $result->fetch_assoc()) {
    $mp  = (int)$row['MP'];
    $w   = (int)$row['W'];
    $d   = (int)$row['D'];
    $l   = (int)$row['L'];
    $pts = $w * 3 + $d * 1;

    fputcsv($out, [
        $row['team_name'],
        $mp,
        $w,
        $d,
        $l,
        $pts
    ]);
}

fclose($out);
exit;
