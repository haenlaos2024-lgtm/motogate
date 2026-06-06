<?php
require_once 'config/db.php';
$tables = ['insurance_sales', 'road_tax_payments', 'inspection_results', 'vehicle_fee_payments'];
foreach ($tables as $table) {
    try {
        $count = $conn->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "$table: $count records\n";
    } catch (Exception $e) {
        echo "$table: Error - " . $e->getMessage() . "\n";
    }
}
