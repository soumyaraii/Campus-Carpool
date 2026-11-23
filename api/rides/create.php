<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/ride-validation.php';
require_once __DIR__ . '/../../includes/women-only.php';

if (empty($_SESSION['user_id'])) json_response(['success'=>false,'message'=>'Please log in.'],401);
if ($_SERVER['REQUEST_METHOD']!=='POST') json_response(['success'=>false,'message'=>'Method not allowed.'],405);

[$d, $error] = parse_ride_input($_POST);
if ($error) json_response(['success'=>false,'message'=>$error],422);
if ($d['women_only'] && !user_is_female($pdo,(int)$_SESSION['user_id'])) json_response(['success'=>false,'message'=>'Only female drivers can offer a women-only ride. Set your gender in your profile.'],403);

$stmt=$pdo->prepare("INSERT INTO rides (driver_id,source,destination,departure_time,total_seats,available_seats,fare,vehicle,description,preferences,women_only,car_name,car_number,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,'active')");
$stmt->execute([$_SESSION['user_id'],$d['source'],$d['destination'],$d['departure_time'],$d['total_seats'],$d['total_seats'],$d['fare'],$d['vehicle'],$d['description'],$d['preferences'],$d['women_only'],$d['car_name'],$d['car_number']]);
json_response(['success'=>true,'message'=>'Your ride is now published.','redirect'=>BASE_URL.'/my-rides.php']);