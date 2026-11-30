<?php require_once "verificar_sessao.php"; ?>
<?php require_once "conexao.php"; $id=(int)$_POST['idusuario']; $nome=trim($_POST['nome']); 

$email=trim($_POST['email']); 

$senha=$_POST['senha']??''; 

if($senha!==''){ $hash=password_hash($senha,PASSWORD_DEFAULT); 

$sql="UPDATE usuarios SET nome=?,email=?,senha=? WHERE idusuario=?"; 

$c=mysqli_prepare($conexao,$sql); 

mysqli_stmt_bind_param($c,"sssi",$nome,$email,$hash,$id);}

else{$sql="UPDATE usuarios SET nome=?,email=? WHERE idusuario=?"; 

$c=mysqli_prepare($conexao,$sql); mysqli_stmt_bind_param($c,"ssi",$nome,$email,$id);} 

mysqli_stmt_execute($c); header("Location: listar_usuarios.php"); exit; ?>