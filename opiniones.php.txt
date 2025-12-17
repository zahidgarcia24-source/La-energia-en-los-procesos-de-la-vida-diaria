<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Opiniones</title>

<style>
body{
  font-family:Arial;
  background:#e3f2fd;
}
form{
  width:420px;
  margin:5rem auto;
  background:white;
  padding:2rem;
  border-radius:1rem;
  box-shadow:0 .5rem 1rem rgba(0,0,0,.2);
}
h2{
  text-align:center;
  color:#0d47a1;
}
textarea,input,button{
  width:100%;
  margin-bottom:1rem;
  padding:.8rem;
}
button{
  background:#0d47a1;
  color:white;
  border:none;
}
</style>
</head>

<body>
<form action="guardar_opinion.php" method="POST">
  <h2>Opinión del visitante</h2>
  <input type="email" name="correo" placeholder="Correo" required>
  <textarea name="opinion" placeholder="Escribe tu opinión" required></textarea>
  <button>Enviar opinión</button>
</form>
</body>
</html>
