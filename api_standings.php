<?php
require_once "../../config/db.php";

$sql = "SELECT t.team_name, s.points
        FROM standings s
        JOIN teams t ON t.team_id = s.team_id
        ORDER BY s.points DESC, t.team_name ASC";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
