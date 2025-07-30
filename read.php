<?php
include "conn.php";

header("Content-Type: application/json");

$sql = "SELECT * FROM [user]";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    echo json_encode([
        "error" => "Query failed",
        "details" => sqlsrv_errors()
    ]);
    exit;
}

$UserMg = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

    // Format DOB if it exists and is DateTime
    if (isset($row['DOB']) && $row['DOB'] instanceof DateTime) {
        $row['DOB'] = $row['DOB']->format('Y-m-d');
    }

    // Format LastSeenDate, CreatedDate, UpdatedDate if they exist
    foreach (['LastSeenDate', 'CreatedDate', 'UpdatedDate'] as $dateField) {
        if (isset($row[$dateField]) && $row[$dateField] instanceof DateTime) {
            $row[$dateField] = $row[$dateField]->format('Y-m-d H:i:s');
        }
    }

    $UserMg[] = $row;
}

echo json_encode($UserMg, JSON_UNESCAPED_UNICODE);
?>
