<?php
include_once(__DIR__ . '/../Model/Model_category.php');

$get_data = new data_category();
$select = $get_data->select_top5_category(); 
?>
