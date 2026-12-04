<?php
session_start();

if($_POST['user']=='francisco' && $_POST['password']=='1234') {
    $_SESSION['user']=$_POST['user'];
    header('Location: main.php');
}else{
    $_SESSION['message']='El usuario y/o la contraseña son erroneos';
    header('Location: index.php');
}