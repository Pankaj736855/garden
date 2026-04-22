<?php
include "config/config.php";
if(isset($_GET)){
    $t=base64_decode($_GET['t']);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="export.csv"');
    // SQL query
    $sql = "SELECT * FROM `$t`";
    $result = $conobj->query($sql);
    // Output to CSV
    $output = fopen('php://output', 'w');
    // Output column headings
    $fields = $result->fetch_fields();
    $headers = [];
    foreach ($fields as $field) {
        $headers[] = $field->name;
    }
    fputcsv($output, $headers);
    // Output data rows
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    // Close connection
    fclose($output);
    $conobj->close();
}
?>
