<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/user-validation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Method not allowed.'],405);
$name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
$branch=trim($_POST['branch']??''); $year=($_POST['year']??'')!==''?(int)$_POST['year']:null;
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) json_response(['success'=>false,'message'=>'Enter a valid name/email and a password of at least 8 characters.'],422);

[$gender, $error] = parse_gender($_POST['gender'] ?? '');
if ($error) json_response(['success'=>false,'message'=>$error],422);
[$phone, $error] = parse_phone($_POST['phone'] ?? '');
if ($error) json_response(['success'=>false,'message'=>$error],422);

try {
  $stmt=$pdo->prepare('INSERT INTO users (name,email,password,branch,year,gender,phone) VALUES (?,?,?,?,?,?,?)');
  $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$branch?:null,$year,$gender,$phone]);
  session_regenerate_id(true); $_SESSION['user_id']=(int)$pdo->lastInsertId();
  json_response(['success'=>true,'message'=>'Account created.','redirect'=>BASE_URL.'/dashboard.php']);
} catch(PDOException $e) {
  if ($e->getCode()==='23000') json_response(['success'=>false,'message'=>'An account with this email already exists.'],409);
  json_response(['success'=>false,'message'=>'Could not create account. Please try again.'],500);
}