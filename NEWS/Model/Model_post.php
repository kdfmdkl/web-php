<?php
include(__DIR__ . '/../connect.php');

class data_post {
    // Lấy bài viết theo Category_id
    public function get_posts_by_category($id_category) {
        global $conn;
        $sql = "SELECT * FROM posts WHERE Category_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_category);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Lấy tất cả bài viết (nếu không chọn chuyên mục)
    public function get_all_posts() {
        global $conn;
        $sql = "SELECT * FROM posts ORDER BY Created_at DESC";
        return mysqli_query($conn, $sql);
    }
}
?>
