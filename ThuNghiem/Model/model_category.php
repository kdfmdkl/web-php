<?php
include('connect.php');

class data_category {
    // Thêm chuyên mục
    public function insert_category($name, $description) {
        global $conn;
        $sql = "INSERT INTO categories (Name, Description) VALUES ('$name', '$description')";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Hiển thị tất cả chuyên mục
    public function select_all() {
        global $conn;
        $sql = "SELECT * FROM categories";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Lấy chuyên mục theo ID
    public function select_category_id($id) {
        global $conn;
        $sql = "SELECT * FROM categories WHERE ID_category='$id'";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Cập nhật chuyên mục
    public function update_category_id($name, $description, $id) {
        global $conn;
        $sql = "UPDATE categories SET Name='$name', Description='$description' WHERE ID_category='$id'";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Xóa chuyên mục
    public function delete_category($id) {
        global $conn;
        $sql = "DELETE FROM categories WHERE ID_category='$id'";
        $run = mysqli_query($conn, $sql);
        return $run;
    }
}
?>