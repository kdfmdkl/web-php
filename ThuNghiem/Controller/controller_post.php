<?php
require_once(__DIR__ . '/../Model/model_post.php');
$get_data = new data_post();

// Thêm bài viết
if (isset($_POST['txtsub_send'])) {
    if (empty($_POST['txttitle']) || empty($_POST['txtauthor'])) {
        echo "<script>alert('Tiêu đề và Tác giả không được để trống'); window.location='../post.php?tab=add_post'</script>";
    } else {
        $title = $_POST['txttitle'];
        $author = $_POST['txtauthor'];
        $summary = $_POST['txtsummary'];
        $content = $_POST['txtcontent'];
        $category = $_POST['txtcategory'];
        $image = $_FILES['txtimage']['name'];

        if ($image) {
            $upload_dir = 'img/';
            $upload_file = $upload_dir . basename($image);
            if (!move_uploaded_file($_FILES['txtimage']['tmp_name'], $upload_file)) {
                echo "<script>alert('Lỗi khi tải lên ảnh'); window.location='../post.php?tab=add_post'</script>";
                exit;
            }
        } else {
            $image = '';
        }

        $insert = $get_data->insert_post($title, $author, $summary, $content, $image, $category);
        if ($insert) {
            echo "<script>alert('Thêm bài viết thành công'); window.location='../post.php?tab=posts'</script>";
        } else {
            echo "<script>alert('Không thực thi được'); window.location='../post.php?tab=add_post'</script>";
        }
    }
}

// Xóa bài viết
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $delete = $get_data->delete_post($_GET['del']);
    if ($delete) {
        header('Location: ../post.php?tab=posts');
        exit;
    } else {
        echo "<script>alert('Không xóa được'); window.location='../post.php?tab=posts'</script>";
    }
}

// Cập nhật bài viết
if (isset($_POST['txtsub_update'])) {
    if (empty($_POST['txttitle']) || empty($_POST['txtauthor'])) {
        echo "<script>alert('Tiêu đề và Tác giả không được để trống'); window.location='../post.php?tab=edit_post&id={$_GET['up']}'</script>";
    } else {
        $title = $_POST['txttitle'];
        $author = $_POST['txtauthor'];
        $summary = $_POST['txtsummary'];
        $content = $_POST['txtcontent'];
        $category_id = $_POST['txtcategory'];
        $image = $_FILES['txtimage']['name'];
        $id = $_GET['up'];

        if ($image) {
            $upload_dir = 'img/';
            $upload_file = $upload_dir . basename($image);
            if (!move_uploaded_file($_FILES['txtimage']['tmp_name'], $upload_file)) {
                echo "<script>alert('Lỗi khi tải lên ảnh'); window.location='../post.php?tab=edit_post&id={$_GET['up']}'</script>";
                exit;
            }
        } else {
            $post_result = $get_data->select_post_id($id);
            $post = mysqli_fetch_assoc($post_result);
            $image = $post['Image'];
        }

        $update = $get_data->update_post_id($title, $author, $summary, $content, $image, $category_id, $id);
        if ($update) {
            echo "<script>alert('Cập nhật thành công'); window.location='../post.php?tab=posts'</script>";
        } else {
            echo "<script>alert('Không cập nhật được'); window.location='../post.php?tab=edit_post&id={$_GET['up']}'</script>";
        }
    }
}
