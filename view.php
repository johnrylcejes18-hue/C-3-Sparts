<?php
require_once 'config.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){header("Location: index.php");exit;}
$s=$pdo->prepare("SELECT * FROM spare_parts WHERE id=:id");$s->execute([':id'=>$id]);$r=$s->fetch();
if(!$r){die("part not found");}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?=e($r['part_sku'])?> // Part</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.box{max-width:640px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
h2{margin:0 0 12px;font-size:16px;border-bottom:1px solid #2e3640;padding-bottom:8px}
.ln{padding:7px 0;border-bottom:1px solid #262c36}.k{color:#8b949e;display:inline-block;width:140px}
.btn{display:inline-block;padding:7px 12px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;margin-top:12px;margin-right:6px;font-size:12px}
</style>
</head>
<body>
<div class="box">
<h2><?=e($r['part_sku'])?> — <?=e($r['part_name'])?></h2>
<div class="ln"><span class="k">type:</span><?=e($r['part_type'])?></div>
<div class="ln"><span class="k">fits/specs:</span><?=e($r['compatibility'])?></div>
<div class="ln"><span class="k">qty:</span><?=(int)$r['qty']?> pcs</div>
<div class="ln"><span class="k">bin:</span><?=e($r['bin_location'])?></div>
<div class="ln"><span class="k">notes:</span><br><?=nl2br(e($r['notes']?:'none'))?></div>
<div class="ln"><span class="k">added:</span><?=e($r['created_at'])?></div>
<div class="ln"><span class="k">updated:</span><?=e($r['updated_at'])?></div>
<a class="btn" href="edit.php?id=<?=(int)$r['id']?>">edit</a>
<a class="btn" href="index.php">back to bin</a>
</div>
</body>
</html>