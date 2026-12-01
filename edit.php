<?php
require_once 'config.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){header("Location: index.php");exit;}
$s=$pdo->prepare("SELECT * FROM spare_parts WHERE id=:id");$s->execute([':id'=>$id]);$r=$s->fetch();
if(!$r){die("no part with that id");}
$err=[];$sku=$r['part_sku'];$name=$r['part_name'];$type=$r['part_type'];$comp=$r['compatibility'];$qty=(string)$r['qty'];$bin=$r['bin_location'];$notes=$r['notes']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){
$sku=trim($_POST['part_sku']??'');$name=trim($_POST['part_name']??'');$type=trim($_POST['part_type']??'');
$comp=trim($_POST['compatibility']??'');$qty=trim($_POST['qty']??'0');$bin=trim($_POST['bin_location']??'');$notes=trim($_POST['notes']??'');
if($sku==='')$err[]="need sku code";
if($name==='')$err[]="part name missing";
if($type==='')$err[]="put part type";
if($comp==='')$err[]="put what it fits";
if(!ctype_digit($qty))$err[]="qty gotta be 0 or higher";
if($bin==='')$err[]="where is it stored?";
if(!$err){
try{
$u=$pdo->prepare("UPDATE spare_parts SET part_sku=:s,part_name=:n,part_type=:t,compatibility=:c,qty=:q,bin_location=:b,notes=:o WHERE id=:id");
$u->execute([':s'=>$sku,':n'=>$name,':t'=>$type,':c'=>$comp,':q'=>(int)$qty,':b'=>$bin,':o'=>$notes,':id'=>$id]);
header("Location: index.php");exit;
}catch(PDOException $e){$err[]=$e->getCode()==='23000'?"another part already uses that sku":"update failed: ".$e->getMessage();}
}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Edit Part</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.box{max-width:620px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
h2{margin:0 0 14px;font-size:16px;border-bottom:1px solid #2e3640;padding-bottom:8px}
.f{margin-bottom:11px}label{display:block;margin-bottom:4px;color:#9da7b3;font-size:12px}
input,textarea{width:100%;background:#0d1117;color:#e6edf3;border:1px solid #30363d;padding:7px 9px;font-family:inherit;font-size:12px}
.btn{display:inline-block;padding:7px 12px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;cursor:pointer;font-family:inherit;font-size:12px}
.btn-ok{background:#1f4e2b;border-color:#2ea043;color:#aff5b4}
.bad{background:#4a1c20;border:1px solid #da3633;color:#ffa198;padding:9px;margin-bottom:12px}
</style>
</head>
<body>
<div class="box">
<h2>[EDIT SPARE PART]</h2>
<?php if($err):?><div class="bad"><?php foreach($err as $x):?><div>- <?=e($x)?></div><?php endforeach;?></div><?php endif;?>
<form method="POST">
<div class="f"><label>part sku</label><input name="part_sku" value="<?=e($sku)?>" required></div>
<div class="f"><label>part name</label><input name="part_name" value="<?=e($name)?>" required></div>
<div class="f"><label>part type</label><input name="part_type" value="<?=e($type)?>" required></div>
<div class="f"><label>compatibility / specs</label><input name="compatibility" value="<?=e($comp)?>" required></div>
<div class="f"><label>stock qty</label><input type="number" min="0" name="qty" value="<?=e($qty)?>" required></div>
<div class="f"><label>bin / drawer location</label><input name="bin_location" value="<?=e($bin)?>" required></div>
<div class="f"><label>notes</label><textarea name="notes" rows="3"><?=e($notes)?></textarea></div>
<button class="btn btn-ok" type="submit">update part</button>
<a class="btn" href="index.php">cancel</a>
</form>
</div>
</body>
</html>