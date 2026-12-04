<?php
session_start();
require_once "../../../functions/helpers.php";
require_once "../../../functions/pdo.php";
// unlink();
if (checkMethod("POST")) {
    $categoty_name = $_POST["categoty_name"];
    if ($categoty_name) {
        if (strlen($categoty_name) > 2) {
            $query = "INSERT INTO `category`(`categoty_name`) VALUES (?)";
            $stm = $conn->prepare($query);
            $stm->execute([$categoty_name]);
            $_SESSION['success'] = "دسته‌بندی با موفقیت ثبت شد.";
            header("Location: http://localhost/company_app/view/employe/prodocts/category/");
        } else {
            $_SESSION['error'] = "نام دسته‌بندی باید بیشتر از ۲ کاراکتر باشد.";
            header("Location: http://localhost/company_app/view/employe/prodocts/category/");
        }
    } else {
        $_SESSION['error'] = "لطفاً نام دسته‌بندی را وارد کنید.";
        header("Location: http://localhost/company_app/view/employe/prodocts/category/");
    }
} else {
    echo "error5";
}