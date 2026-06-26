<?php

require_once "modelo/libro.php";
require_once "modelo/editorial.php";
require_once "modelo/biblioteca.php";

$libro1 = new Libro();
$libro1->Titulo = "Clean Code";
$libro1->Autor = "Robert Martin";

$libro2 = new Libro();
$libro2->Titulo = "El Principito";
$libro2->Autor = "Saint Exupéry";

$editorial = new Editorial();
$editorial->Nombre = "Planeta";
$editorial->Pais = "Argentina";

$biblioteca = new Biblioteca();
$biblioteca->Nombre = $_POST["biblioteca"];
$biblioteca->Editorial = $editorial;

$biblioteca->Libros[] = $libro1;
$biblioteca->Libros[] = $libro2;

$biblioteca->MostrarBiblioteca();

?>