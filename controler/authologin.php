<?php

class Authologin{
 

    public function create(){
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $name =$_POST['name'];
            $email =$_POST['email'];
            $password =$_POST['password'];
            $role_id =$_POST['role'];
            $user = new Users();
            // echo "<pre>";
            // var_dump($user);
            // echo "</pre>";
            $user->create($name,$email,$password,$role_id);
           header("Location: /login");
        //    exit();
        }

       // require __DIR__ . "../views/login.php";
       // require_once "../views/login.php";
       require_once __DIR__ . "/../views/register.php";
    }

    public function login(){
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $email =$_POST['email'];
            $password =$_POST['password'];
            $user =new Users();
            $result= $user->login($email,$password);
            return $result;
        }

        // if($_SESSION['role_id'] ==1){
        //     header("Location: /clien");
        // }else if($_SESSION['role_id'] ==2){
        //      header("Location: /admin");
        // }
        

        require_once __DIR__ . "/../views/login.php";
    }



    public function findAll(){
        $user = new Users();
        $userse =$user->findAll();
        require_once __DIR__ . "/../views/home.php";
    }
 

    
}

