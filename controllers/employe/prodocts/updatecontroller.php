<?php
session_start();
require_once "../../../functions/helpers.php";
require_once "../../../functions/pdo.php";

if (isset($_GET["id"]) && $_GET["id"] > 0) {
    $id = (int) $_GET["id"];
    $products = $conn->query("SELECT * FROM `products` WHERE id = '$id'")->fetch();
    if (!$products) {
        page404();
    }
} else {
    echo "error 401!";
    exit;
}
if (checkMethod("POST")) {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $category_id = $_POST["category_id"];
    $count = $_POST["count"];
    if ($name && $price && $category_id) {
        if (strlen($name) > 2) {
            $query = "UPDATE `products` SET `name`= ? ,`price`=? ,`category_id`= ? , `count`= ? ,`updated_at`=now() WHERE id='$id'";
            $stm = $conn->prepare($query);
            $stm->execute([$name, $price, $category_id , $count]);
            $_SESSION['success'] = "اطلاعات محصول با موفقیت به‌روزرسانی شد.";
            Redirct("view/employe/prodocts/");
        } else {
            $_SESSION['error'] = "نام باید بیشتر از ۲ کاراکتر باشند.";
            Redirct("view/employe/prodocts/update.php?id=" . $id);
        }
    } else {
        $_SESSION['error'] = "لطفاً همه فیلدها را پر کنید.";
        Redirct("view/employe/prodocts/update.php?id=" . $id);
    }
} else {
    echo "error5";
}