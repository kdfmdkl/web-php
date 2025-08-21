<?php
include('connect.php');

class data_post {
    // Thêm bài viết
    public function insert_post($title, $author, $summary, $content, $image, $category_id) {
        global $conn;
        $sql = "INSERT INTO posts (Title, Author, Summary, Content, Image, Category_id) 
                VALUES ('$title', '$author', '$summary', '$content', '$image', '$category_id')"; echo $sql;
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Hiển thị tất cả bài viết
    public function select_all() {
        global $conn;
        $sql = "SELECT p.*, c.Name AS Category_name 
                FROM posts p 
                LEFT JOIN categories c ON p.Category_id = c.ID_category";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Lấy bài viết theo ID
    public function select_post_id($id) {
        global $conn;
        $sql = "SELECT * FROM posts WHERE ID_post='$id'";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Cập nhật bài viết
    public function update_post_id($title, $author, $summary, $content, $image, $category_id, $id) {
        global $conn;
        $sql = "UPDATE posts 
                SET Title='$title', Author='$author', Summary='$summary', 
                    Content='$content', Image='$image', Category_id='$category_id' 
                WHERE ID_post='$id'";
        $run = mysqli_query($conn, $sql);
        return $run;
    }

    // Xóa bài viết
    public function delete_post($id) {
        global $conn;
        $sql = "DELETE FROM posts WHERE ID_post='$id'";
        $run = mysqli_query($conn, $sql);
        return $run;
    }
}
?>