<?php
AuthAdmin();
$posts=getTableData('post');
$publishposts=mysqli_query($conn,"SELECT * FROM post WHERE date <= CURDATE() AND `status`=1");
$scheduledposts=mysqli_query($conn,"SELECT * FROM post WHERE date > CURDATE() AND `status`=1");

// Get child to parent function
function getParentCategories($conn, $categoryId) {
    $categoryId = intval($categoryId);
    $categories = [];
    while ($categoryId > 0) {
        $query = "SELECT `id`, name, `parent_id` FROM `post_categories` WHERE `id` = " . $categoryId;
        $result = mysqli_query($conn, $query);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row) {
                $categories[] = $row;
                $categoryId = $row['parent_id'];
            } else {
                break;
            }
        }
    }
    return array_reverse($categories);
}
?>