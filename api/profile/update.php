<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/user-validation.php';
if(empty($_SESSION['user_id'])) json_response(['success'=>false,'message'=>'Please log in.'],401);
if($_SERVER['REQUEST_METHOD']!=='POST') json_response(['success'=>false,'message'=>'Method not allowed.'],405);
$name=trim($_POST['name']??''); $branch=trim($_POST['branch']??''); $year=($_POST['year']??'')!==''?(int)$_POST['year']:null;
if($name==='') json_response(['success'=>false,'message'=>'Name is required.'],422);

[$gender, $error] = parse_gender($_POST['gender'] ?? '');
if ($error) json_response(['success'=>false,'message'=>$error],422);
[$phone, $error] = parse_phone($_POST['phone'] ?? '');
if ($error) json_response(['success'=>false,'message'=>$error],422);

$stmt=$pdo->prepare('UPDATE users SET name=?,branch=?,year=?,gender=?,phone=? WHERE user_id=?');
$stmt->execute([$name,$branch?:null,$year,$gender,$phone,$_SESSION['user_id']]);
json_response(['success'=>true,'message'=>'Profile updated.','redirect'=>BASE_URL.'/profile.php']);