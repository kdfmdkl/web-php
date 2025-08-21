<?php
include_once __DIR__ . '/../Model/model_category.php';

$get_data = new data_category();

// Thêm chuyên mục
if (isset($_POST['txtsub_send'])) {
    if (empty($_POST['txtname'])) {
        echo "<script>alert('Tên chuyên mục không được để trống'); window.location='../admin.php?tab=add_category'</script>";
    } else {
        $name = $_POST['txtname'];
        $description = $_POST['txtdescription'];

        $insert = $get_data->insert_category($name, $description);
        if ($insert) {
            echo "<script>alert('Thêm chuyên mục thành công'); window.location='../post.php?tab=categories'</script>";
        } else {
            echo "<script>alert('Không thực thi được'); window.location='../admin.php?tab=add_category'</script>";
        }
    }
}

// Xóa chuyên mục
if (isset($_GET['del'])) {
    $delete = $get_data->delete_category($_GET['del']);
    if ($delete) {
        header('Location: ../admin.php?tab=categories');
        exit;
    } else {
        echo "<script>alert('Không xóa được'); window.location='../admin.php?tab=categories'</script>";
    }
}

// Cập nhật chuyên mục
if (isset($_POST['txtsub_update'])) {
    if (empty($_POST['txtname'])) {
        echo "<script>alert('Tên chuyên mục không được để trống'); window.location='../admin.php?tab=edit_category&id={$_GET['up']}'</script>";
    } else {
        $name = $_POST['txtname'];
        $description = $_POST['txtdescription'];
        $id = $_GET['up'];

        $update = $get_data->update_category_id($name, $description, $id);
        if ($update) {
            echo "<script>alert('Cập nhật thành công'); window.location='../admin.php?tab=categories'</script>";
        } else {
            echo "<script>alert('Không cập nhật được'); window.location='../admin.php?tab=edit_category&id={$_GET['up']}'</script>";
        }
    }
}
?>
