<?php
/* Template Name: Gold Price Only */
header('Content-Type: application/json');

$data = razak_calculate_region_price('PG');
echo json_encode($data);
exit;
