<?php 



require 'functions.php';

if (!empty($_POST['data_type'])) {
    $info['data_type'] = $_POST['data_type'];
    $info['errors'] = [];
    $info['success'] = false;

    if ($_POST['data_type'] == "signup") {
        require 'includes/signup.php';
    } elseif ($_POST['data_type'] == "clientprofile" || $_POST['data_type'] == "profile-delete") {
        $id = user('id');
        $row = db_query("select * from client where id = :id limit 1", ['id' => $id]);
        if ($row) {
            $row = $row[0];
        }
        if ($_POST['data_type'] == "clientprofile") {
            require 'includes/clientprofile.php';
        } elseif ($_POST['data_type'] == "profile-delete") {
            require 'includes/profile-delete.php';
        }
    } elseif ($_POST['data_type'] == "login") {
        require 'includes/login-user.php';
    }

    echo json_encode($info);
}
