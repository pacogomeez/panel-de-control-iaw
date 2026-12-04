<?php 
session_start();
if (!isset($_SESSION['user'])) {
  $_SESSION['message'] = "No está logeado";
  header('Location: index.php');
}