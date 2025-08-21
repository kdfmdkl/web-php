<?php

include_once(__DIR__ . '/../Model/model_post.php');


$get_data_post = new data_post();


if (isset($_GET['id'])) {
    $id_category = intval($_GET['id']);
    $posts = $get_data_post->get_posts_by_category($id_category);
} else {
    $posts = $get_data_post->get_all_posts();
}
?>
