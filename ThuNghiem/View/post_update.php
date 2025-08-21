<?php
include('../Model/model_post.php');
$get_data = new data_post();

if (!isset($_GET['up']) || !is_numeric($_GET['up'])) {
    echo "<script>alert('ID không hợp lệ'); window.location='post_select.php'</script>";
    exit;
}

$select_post = $get_data->select_post_id($_GET['up']);
$post_data = mysqli_fetch_assoc($select_post);

if (!$post_data) {
    echo "<script>alert('Bài viết không tồn tại'); window.location='post_select.php'</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bài viết</title>
    <style>
        h2 { text-align: center; }
        form { max-width: 600px; margin: 0 auto; padding: 20px; }
        label { display: block; margin: 10px 0; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; }
        textarea { height: 100px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .current-image { margin: 10px 0; }
        .nav-menu { background: #f8f9fa; padding: 10px; text-align: center; margin-bottom: 20px; }
        .nav-menu a { margin: 0 15px; font-weight: bold; color: #007bff; text-decoration: none; }
        .nav-menu a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <h2>Sửa bài viết</h2>
    <form method="POST" action="../Controller/controller_post.php?up=<?php echo htmlspecialchars($post_data['ID_post']); ?>" enctype="multipart/form-data">
        <label>Tiêu đề (*): <input type="text" name="txttitle" value="<?php echo htmlspecialchars($post_data['Title']); ?>" required></label>
        <label>Tác giả (*): <input type="text" name="txtauthor" value="<?php echo htmlspecialchars($post_data['Author']); ?>" required></label>
        <label>Tóm tắt: <textarea name="txtsummary"><?php echo htmlspecialchars($post_data['Summary']); ?></textarea></label>
        <label>Nội dung: <textarea name="txtcontent"><?php echo htmlspecialchars($post_data['Content']); ?></textarea></label>
        <label>Chuyên mục: 
            <select name="txtcategory">
                <?php
                include('../connect.php');
                $sql = "SELECT * FROM categories";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    $selected = ($row['ID_category'] == $post_data['Category_id']) ? 'selected' : '';
                    echo "<option value='{$row['ID_category']}' $selected>" . htmlspecialchars($row['Name']) . "</option>";
                }
                ?>
            </select>
        </label>
        <label>Ảnh hiện tại: 
            <?php if ($post_data['Image']) { ?>
                <div class="current-image"><img src="../Controller/img/<?php echo htmlspecialchars($post_data['Image']); ?>" alt="Ảnh bài viết" style="max-width: 100px;"></div>
            <?php } else { ?>
                <div class="current-image">Không có ảnh</div>
            <?php } ?>
        </label>
        <label>Thay ảnh mới: <input type="file" name="txtimage"></label>
        <button type="submit" name="txtsub_update">Cập nhật</button>
        <button type="button" onclick="window.location='../admin.php'">Hủy</button>
       
    </form>
</body>
</html>