<?php
include('Model/connect.php');
include('Controller/controller_category.php');
include('Controller/controller_post.php');

$get_category = new data_category();
$get_post = new data_post();

// Lấy dữ liệu
$categories = $get_category->select_all();
$posts = $get_post->select_all();
?>
<?php session_start(); ?>
<div style="position: absolute; top: 10px; right: 20px;">
    <?php if (isset($_SESSION['user'])): ?>
        👤 <?= htmlspecialchars($_SESSION['user']['username']) ?>
        <a href="View/logout.php" style="margin-left: 10px; color: red;">[Đăng xuất]</a>
    <?php else: ?>
        <a href="login.php">Đăng nhập</a>
    <?php endif; ?>
</div>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Quản Lý Bài Viết & Chuyên Mục</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; padding: 20px; }
        h1, h2 { text-align: center; }
        form, table { background: #fff; padding: 20px; margin: 20px auto; width: 90%; border-radius: 5px; box-shadow: 0 0 10px #ccc; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { padding: 10px 20px; margin-top: 10px; background: #007BFF; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #333; color: white; }
        img { width: 100px; }
        .actions a { margin: 0 5px; color: blue; text-decoration: none; }
    </style>
</head>
<body>

<h1>Quản Lý Bài Viết & Chuyên Mục</h1>

<!-- Form thêm chuyên mục -->
<h2>Thêm Chuyên Mục</h2>
<form action="Controller/controller_category.php" method="POST">
    <label for="txtname">Tên chuyên mục:</label>
    <input type="text" name="txtname" id="txtname" required>

    <label for="txtdescription">Mô tả:</label>
    <textarea name="txtdescription" id="txtdescription"></textarea>

    <button type="submit" name="txtsub_send">Thêm chuyên mục</button>
</form>

<!-- Danh sách chuyên mục -->
<h2>Danh Sách Chuyên Mục</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Mô tả</th>
            <th>Xóa</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($cat = mysqli_fetch_assoc($categories)) : ?>
            <tr>
                <td><?= $cat['ID_category'] ?></td>
                <td><?= htmlspecialchars($cat['Name']) ?></td>
                <td><?= htmlspecialchars($cat['Description']) ?></td>
                <td><a href="Controller/controller_category.php?del=<?= $cat['ID_category'] ?>" onclick="return confirm('Xóa chuyên mục này?')">Xóa</a></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Form thêm bài viết -->
<!-- <h2>Thêm Bài Viết</h2>
<form action="Controller/controller_post.php" method="POST" enctype="multipart/form-data">
    <label for="txttitle">Tiêu đề:</label>
    <input type="text" name="txttitle" id="txttitle" required>

    <label for="txtauthor">Tác giả:</label>
    <input type="text" name="txtauthor" id="txtauthor" required>

    <label for="txtsummary">Tóm tắt:</label>
    <textarea name="txtsummary" id="txtsummary"></textarea>

    <label for="txtcontent">Nội dung:</label>
    <textarea name="txtcontent" id="txtcontent" rows="5"></textarea>

    <label for="txtcategory">Chuyên mục:</label>
    <select name="txtcategory" id="txtcategory">
        <?php
        mysqli_data_seek($categories, 0);
        while ($cat = mysqli_fetch_assoc($categories)) :
        ?>
            <option value="<?= $cat['ID_category'] ?>"><?= htmlspecialchars($cat['Name']) ?></option>
        <?php endwhile; ?>
    </select>

    <label for="txtimage">Ảnh:</label>
    <input type="file" name="txtimage" id="txtimage">

    <button type="submit" name="txtsub_send">Thêm bài viết</button>
</form>

<!-- Danh sách bài viết -->
<!-- <h2>Danh Sách Bài Viết</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Tác giả</th>
            <th>Danh mục</th>
            <th>Ngày tạo</th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($post = mysqli_fetch_assoc($posts)) : 
            $cat_result = $get_category->select_category_id($post['Category_id']);
            $cat = mysqli_fetch_assoc($cat_result);
            $cat_name = $cat ? $cat['Name'] : 'Không xác định';
        ?>
            <tr>
                <td><?= $post['ID_post'] ?></td>
                <td><?= htmlspecialchars($post['Title']) ?></td>
                <td><?= htmlspecialchars($post['Author']) ?></td>
                <td><?= htmlspecialchars($cat_name) ?></td>
                <td><?= $post['Created_at'] ?></td>
                <td>
                    <?php 
                        $image_path = "Controller/img/" . $post['Image'];
                        if (!empty($post['Image']) && file_exists($image_path)): ?>
                    <img src="<?= $image_path ?>" alt="Ảnh" style="width:100px;">
                    <?php else: ?>
                        Không có ảnh
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a href="View/post_update.php?up=<?= $post['ID_post'] ?>">Sửa</a> |
                    <a href="Controller/controller_post.php?del=<?= $post['ID_post'] ?>" onclick="return confirm('Xóa bài viết này?')">Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html> --> -->
