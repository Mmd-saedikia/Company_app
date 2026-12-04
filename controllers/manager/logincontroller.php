<?php
session_start();
require_once "../../functions/helpers.php";
require_once "../../functions/pdo.php";

if (checkMethod("POST")) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username && $password) {
        if (strlen($username) > 2 && strlen($password) > 4) {

            $admins = $conn->prepare("SELECT * FROM `admins` WHERE `username` = ?");
            $admins->execute([$username]);
            $admin = $admins->fetch();

            if ($admin) {
                if ($password == $admin['password']) {
                    if ($admin['status'] == 1) {
                        $_SESSION["manager"] = $username;
                        session_regenerate_id(true);
                        header("Location: http://localhost/company_app/view/manager/dashboard/");
                        exit;
                    } else {
                        echo "حساب کاربری شما غیرفعال است.";
                    }
                } else {
                    echo "نام کاربری یا رمز عبور اشتباه است.";
                }
            } else {
                echo "نام کاربری یا رمز عبور اشتباه است.";
            }

        } else {
            echo "نام کاربری یا رمز عبور خیلی کوتاه است.";
        }
    } else {
        echo "نام کاربری و رمز عبور را وارد کنید.";
    }
} else {
    echo "درخواست نامعتبر است.";
}