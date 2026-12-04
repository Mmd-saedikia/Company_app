<?php
session_start();
require_once "../../../functions/helpers.php";
require_once "../../../functions/pdo.php";
if (isset($_GET["id"]) && $_GET["id"] > 0) {
    $id = (int)$_GET["id"];
    $products = $conn->query("SELECT * FROM `products` WHERE id=$id")->fetch();
    if ((int)$products['status'] === 0) {
        $on = 1;
        $query = "UPDATE `products` SET `status`= ? WHERE id=$id";
        $stm = $conn->prepare($query);
        $stm->execute([$on]);
        $_SESSION['success'] = "وضعیت کاربر به «فعال» تغییر یافت.";
    } else {
        $off = 0;
        $query = "UPDATE `products` SET `status`= ? WHERE id=$id";
        $stm = $conn->prepare($query);
        $stm->execute([$off]);
        $_SESSION['success'] = "وضعیت کاربر به «غیرفعال» تغییر یافت.";
    }
    Redirct("view/employe/prodocts/");
} else {
    $_SESSION['error'] = "شناسه نامعتبر است!";
    Redirct("view/employe/prodocts/");
}
