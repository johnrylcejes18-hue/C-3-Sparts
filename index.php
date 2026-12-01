<?php
require_once 'config.php';
$q=trim($_GET['q']??'');$low=($_GET['low']??'')==='1';
$sql="SELECT * FROM spare_parts WHERE 1=1";$p=[];
if($q!==''){$sql.=" AND (part_sku LIKE :q OR part_name LIKE :q OR part_type LIKE :q OR compatibility LIKE :q OR bin_location LIKE :q)";$p[':q']="%$q%";}
if($low){$sql.=" AND qty<=2";}
$sql.=" ORDER BY id DESC";
$s=$pdo->prepare($sql);$s->execute($p);$rows=$s->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Parts &amp; Stock Bin</title>
<style>
*{box-sizing:border-box}
body{margin:0;padding:18px;background:#111418;color:#d8dee9;font-family:Consolas,Monaco,monospace;font-size:13px}
.wrap{max-width:1060px;margin:auto;background:#181c22;border:1px solid #2e3640;padding:16px}
.top{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:1px solid #2e3640;padding-bottom:12px;margin-bottom:14px}
h1{margin:0;font-size:18px;letter-spacing:.5px;color:#f3f4f6}
.sub{color:#8b949e;font-size:12px;margin-top:3px}
.btn{display:inline-block;padding:7px 11px;background:#22272e;color:#e6edf3;border:1px solid #444c56;text-decoration:none;cursor:pointer;font-family:inherit;font-size:12px}
.btn:hover{background:#2d333b}
.btn-add{background:#1f4e2b;border-color:#2ea043;color:#aff5b4}
.btn-del{background:#4a1c20;border-color:#da3633;color:#ffa198;padding:4px 8px;font-size:11px}
.btn-sm{padding:4px 8px;font-size:11px}
.flt{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;align-items:center}
input{background:#0d1117;color:#e6edf3;border:1px solid #30363d;padding:7px 9px;font-family:inherit;font-size:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:8px 9px;border:1px solid #262c36;text-align:left;vertical-align:top}
th{background:#12161b;color:#9da7b3;text-transform:uppercase;font-size:11px}
.qty{display:inline-block;padding:2px 6px;border:1px solid #2ea043;background:#21262d;color:#7ee787;font-size:11px;white-space:nowrap}
.qty-low{border-color:#da3633;color:#ffa198}
.qty-warn{border-color:#d29922;color:#f2cc60}
</style>
</head>
<body>
<div class="wrap">
<div class="top">
<div>
<h1>[SPARE PARTS &amp; COMPONENT BIN]</h1>
<div class="sub">ram sticks, cables, paste &amp; leftover hardware stock</div>
</div>
<a class="btn btn-add" href="create.php">+ add part</a>
</div>
<form method="GET" class="flt">
<input type="text" name="q" placeholder="search sku, part, type, bin..." value="<?=e($q)?>">
<label style="font-size:12px;color:#9da7b3"><input type="checkbox" name="low" value="1"<?=$low?' checked':''?>> low stock only (&lt;=2)</label>
<button class="btn" type="submit">filter</button>
<a class="btn" href="index.php">reset</a>
</form>
<table>
<thead><tr><th>sku</th><th>part name</th><th>type</th><th>fits / specs</th><th>qty</th><th>bin</th><th>act</th></tr></thead>
<tbody>
<?php if(!$rows):?>
<tr><td colspan="7" style="text-align:center;padding:18px;color:#8b949e">empty bin</td></tr>
<?php else:foreach($rows as $r):$n=(int)$r['qty'];$cls=$n<=1?'qty-low':($n===2?'qty-warn':'');?>
<tr>
<td><b><?=e($r['part_sku'])?></b></td>
<td><?=e($r['part_name'])?></td>
<td><?=e($r['part_type'])?></td>
<td><?=e($r['compatibility'])?></td>
<td><span class="qty <?=$cls?>"><?=$n?> pcs</span></td>
<td><?=e($r['bin_location'])?></td>
<td>
<a class="btn btn-sm" href="view.php?id=<?=(int)$r['id']?>">view</a>
<a class="btn btn-sm" href="edit.php?id=<?=(int)$r['id']?>">edit</a>
<a class="btn btn-del" href="delete.php?id=<?=(int)$r['id']?>" onclick="return confirm('trash this part record?')">del</a>
</td>
</tr>
<?php endforeach;endif;?>
</tbody>
</table>
</div>
</body>
</html>