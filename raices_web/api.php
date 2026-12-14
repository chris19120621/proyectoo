<?php
declare(strict_types=1);
require __DIR__.'/db.php';
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');
function respond(array $data,int $code=200): never {http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;}
try {
 $action=$_GET['action']??'';$method=$_SERVER['REQUEST_METHOD'];
 if($action==='stories'&&$method==='GET'){respond(['stories'=>db()->query("SELECT name,occasion,story FROM stories WHERE status='approved' ORDER BY created_at DESC LIMIT 50")->fetchAll()]);}
 if($action==='lot'&&$method==='GET'){ $code=strtoupper(trim((string)($_GET['code']??'')));$s=db()->prepare('SELECT region,community,origin,production_date AS date,process,impact,lat,lon FROM lots WHERE code=?');$s->execute([$code]);$lot=$s->fetch();if(!$lot)respond(['error'=>'No encontramos ese lote. Revisa el código.'],404);respond(['lot'=>$lot]);}
 if($action==='submit'&&$method==='POST'){
  if((int)($_SERVER['CONTENT_LENGTH']??0)>10000)respond(['error'=>'Solicitud demasiado grande.'],413);
  $v=json_decode(file_get_contents('php://input'),true);if(!is_array($v))respond(['error'=>'Solicitud inválida.'],400);
  foreach(['name','occasion','story'] as $k)if(!isset($v[$k])||!is_string($v[$k]))respond(['error'=>'Completa todos los campos.'],400);
  $name=trim($v['name']);$occasion=$v['occasion'];$story=trim($v['story']);$options=['Un momento conmigo','En familia','Con amigos','Un regalo','Otro momento'];
  if(mb_strlen($name)<1||mb_strlen($name)>60||mb_strlen($story)<15||mb_strlen($story)>500||!in_array($occasion,$options,true)||($v['consent']??false)!==true)respond(['error'=>'Revisa los campos y acepta el consentimiento.'],422);
  // Límite básico por sesión para disminuir envíos repetitivos.
  session_start();if(time()-($_SESSION['last_story']??0)<20)respond(['error'=>'Espera unos segundos antes de enviar otra historia.'],429);
  $s=db()->prepare("INSERT INTO stories(name,occasion,story,status) VALUES(?,?,?,'pending')");$s->execute([$name,$occasion,$story]);$_SESSION['last_story']=time();respond(['ok'=>true],201);
 }
 respond(['error'=>'Ruta no disponible.'],404);
}catch(Throwable $e){error_log($e->getMessage());respond(['error'=>'Servidor no disponible. Revisa la configuración de MySQL.'],503);}
