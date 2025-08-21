<?php
include(__DIR__ . '/../connect.php');

class data_category {
    public function select_top5_category() {
        global $conn;
        $sql = "SELECT * FROM categories ORDER BY ID_category DESC LIMIT 5";
        $run = mysqli_query($conn, $sql);
        return $run;
    }
}
?>
