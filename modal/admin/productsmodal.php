<?php
AuthAdmin();
$categories=getTableData('categories');
$products=getTableData('products');

// Get child to parent function
function getParentCategories($conn, $categoryId) {
    $categoryId = intval($categoryId);
    $categories = [];
    while ($categoryId > 0) {
        $query = "SELECT `id`, name, `parent_id` FROM `categories` WHERE `id` = " . $categoryId;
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