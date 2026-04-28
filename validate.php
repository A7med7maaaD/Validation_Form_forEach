<?php
session_start();
$validates = [
    'username' => [
        "filter_type" => FILTER_VALIDATE_REGEXP,
        "myOptions" => ['options' => ['regexp' => '/^[a-zA-Z0-9]{3,10}$/']],
        "error" => 'username must be a-z A-Z 0-9'
    ],
    'email' => [
        "filter_type" => FILTER_VALIDATE_EMAIL,
        "myOptions" => null,
        "error" => 'email invalid'
    ],
    'password' => [
        "filter_type" => FILTER_VALIDATE_REGEXP,
        "myOptions" => ['options' => ['regexp' => '/^[a-zA-Z0-9]{3,10}$/']],
        "error" => 'password must be a-z A-Z 0-9 from 3 to 10 characters'
    ],
    'age' => [
        "filter_type" => FILTER_VALIDATE_INT,
        "myOptions" => ['options' => ['min_range' => 20, 'max_range' => 60]],
        "error" => 'age must be between 20 and 60'
    ],
];
// filter_var($variable,FILTER_VALIDATE_INT,['options'=>['regexp'=>'/^[a-zA-Z0-9]{3,10}$/']]);