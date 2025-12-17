<!DOCTYPE php>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú principal</title>

<style>
body{
  margin:0;
  font-family:Arial;
  background:#f1f8e9;
}
nav{
  background:#1b5e20;
  padding:1rem;
  text-align:center;
}
nav a{
  color:white;
  margin:0 1rem;
  font-weight:bold;
}
.contenedor{
  max-width:1000px;
  margin:auto;
  padding:2rem;
}
.caja{
  background:white;
  padding:2rem;
  border-radius:1rem;
  box-shadow:0 .5rem 1rem rgba(0,0,0,.2);
}
h1{
  color:#1b5e20;
  text-shadow:1px 1px 3px #999;
}
</style>
</head>

<body>
<nav>
  <a href="tema1.php">Tema 1</a>
  <a href="tema2.php">Tema 2</a>
  <a href="tema3.php">Tema 3</a>
  <a href="tema4.php">Tema 4</a>
  <a href="opiniones.php">Opiniones</a>
  <a href="autores.php">Autores</a>
</nav>

<div class="contenedor">
  <div class="caja">
    <h1>La energía en los procesos de la vida diaria</h1>
    <p>Selecciona un tema del menú para comenzar.</p>
  </div>
</div>
</body>
</html>
