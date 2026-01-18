<?php
session_start();
require_once __DIR__ . "/model/database/database.php";
require_once __DIR__ . "/model/Users.php";
require_once __DIR__ . "/controler/authologin.php";




switch($_SERVER["REQUEST_URI"]){
    case "/register":
        $user = new Authologin();
        $user->create();
        break;
    case "/login":
        $user = new Authologin();
        $user->login();
        echo "yesss";
        echo $user->findAll();
        break;
    case "/client":
        echo "heee";
}