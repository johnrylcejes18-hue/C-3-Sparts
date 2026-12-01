<?php
require_once 'config.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if($id){$d=$pdo->prepare("DELETE FROM spare_parts WHERE id=:id");$d->execute([':id'=>$id]);}
header("Location: index.php");exit;