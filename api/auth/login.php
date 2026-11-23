<?php
require_once __DIR__ . '/../../config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Method not allowed.'],405);
$email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
$stmt=$pdo->prepare('SELECT user_id,password FROM users WHERE email=?'); $stmt->execute([$email]); $user=$stmt->fetch();
if (!$user || !password_verify($password,$user['password'])) json_response(['success'=>false,'message'=>'Incorrect email or password.'],401);
session_regenerate_id(true); $_SESSION['user_id']=(int)$user['user_id'];
json_response(['success'=>true,'message'=>'Logged in.','redirect'=>BASE_URL.'/dashboard.php']);
