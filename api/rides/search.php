<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/women-only.php';
if (empty($_SESSION['user_id'])) json_response(['success'=>false,'message'=>'Please log in.'],401);
$isFemale=user_is_female($pdo,(int)$_SESSION['user_id']);
$source=trim($_GET['source']??''); $destination=trim($_GET['destination']??''); $date=trim($_GET['date']??'');
$sql="SELECT r.ride_id,r.source,r.destination,r.departure_time,r.available_seats,r.total_seats,r.fare,r.vehicle,r.description,r.women_only,u.name AS driver_name,u.gender AS driver_gender,(SELECT ROUND(AVG(rt.stars),1) FROM ratings rt WHERE rt.ratee_id=r.driver_id AND rt.ratee_role='driver') AS driver_rating,(SELECT COUNT(*) FROM ratings rt WHERE rt.ratee_id=r.driver_id AND rt.ratee_role='driver') AS driver_rating_count FROM rides r JOIN users u ON r.driver_id=u.user_id WHERE r.status='active' AND r.available_seats>0 AND r.departure_time>=NOW() AND r.driver_id<>?";
$params=[$_SESSION['user_id']];
// Women-only rides are invisible to everyone who is not a female user.
if(!$isFemale){ $sql.=' AND r.women_only=0'; }
else{
  if(!empty($_GET['women_only'])){ $sql.=' AND r.women_only=1'; }
  if(!empty($_GET['female_driver'])){ $sql.=" AND u.gender='female'"; }
}
if($source!==''){ $sql.=' AND r.source LIKE ?'; $params[]='%'.$source.'%'; }
if($destination!==''){ $sql.=' AND r.destination LIKE ?'; $params[]='%'.$destination.'%'; }
if($date!==''){ $sql.=' AND DATE(r.departure_time)=?'; $params[]=$date; }
$sql.=' ORDER BY r.departure_time ASC LIMIT 50';
$stmt=$pdo->prepare($sql); $stmt->execute($params);
json_response(['success'=>true,'rides'=>$stmt->fetchAll()]);