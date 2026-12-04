<?php
require_once "../../functions/helpers.php";
require_once "../../functions/pdo.php";
session_start();
// unlink();
if (checkMethod("POST")) {
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $phone = $_POST["phone"];
    $employe_id = $_SESSION["employe_id"];
    if ($firstname && $lastname && $phone && $employe_id) {
        if (strlen($firstname) > 2 && strlen($lastname) > 2) {
            $query = "INSERT INTO `users`(`firstname`, `lastname`, `phone` , `employe_id`) VALUES (? , ? , ? , ?)";
            $stm = $conn->prepare($query);
            $stm->execute([$firstname, $lastname, $phone, $employe_id]);
            $_SESSION['success'] = "مشتری با موفقیت ثبت شد.";
            header("Location: http://localhost/company_app/view/employe/dashboard/add-user.php");
        } else {
            $_SESSION['error'] = "نام و نام خانوادگی باید بیشتر از ۲ کاراکتر باشند.";
            header("Location: http://localhost/company_app/view/employe/dashboard/add-user.php");
        }
    } else {
        $_SESSION['error'] = "لطفاً همه فیلدها را پر کنید.";
        header("Location: http://localhost/company_app/view/employe/dashboard/add-user.php");
    }
} else {
    echo "error5";
}
