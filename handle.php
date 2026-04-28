<?php
session_start();

include 'validate.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    foreach ($validates as $key => $value) {
        $checkInput = filter_input(INPUT_POST, $key, $value['filter_type'], $value["myOptions"]);
        if (empty($_POST[$key])) {
            $errors[$key] = $key . ' should be exist';
        } elseif ($checkInput == false) {
            $errors[$key] = $value['error'];
        }
    }
    if ($errors) {
        $_SESSION['errors'] = $errors;
        header('location:form.php');
        exit();
    }
    $_SESSION['name'] = $_POST['username'];
    $_SESSION['email'] = $_POST['email'];
    header('location:welcome.php');
    exit();
} else {
    header('location:form.php');
    exit();
}
