<?php

class Biblioteca
{
    public $Nombre;
    public $Editorial;
    public $Libros = array();

    public function MostrarBiblioteca()
    {
        echo "<h2>BIBLIOTECA</h2>";

        echo $this->Nombre . "<br><br>";
        echo "<b>EDITORIAL:</b><br>";
        
        echo $this->Editorial->Nombre  .  " - " .  $this->Editorial->Pais . "<br>";
       
        
        echo "<b>LIBROS:</b><br>";

        foreach($this->Libros as $libro)
        {
            echo "- " . $libro->Titulo . " - " . $libro->Autor . "<br>";
        }
    }
}

?>