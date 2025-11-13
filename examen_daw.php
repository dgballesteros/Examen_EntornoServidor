<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen Servidor - Daniel García Ballesteros</title>
</head>
<body>
    <?php

        // Examen realizado por Daniel García Ballesteros 

        $nombre_alumno = "Daniel García Ballesteros";
        $modulo = "Desarrollo Web en Entorno Servidor";
        $nota_media = 7.5;
        $es_matriculado = true;

        echo "<h1>$nombre_alumno</h1>";
        echo "<h2>$modulo</h2>";

        //Al usar comillas dobles echo interpola la variable $nota_media mostrando su valor.
        echo "Mi nota media actual es: $nota_media<br>";

        //Al usar comillas simples echo interpreta todo como texto literal, por lo que no muestra el valor de $nota_media.
        echo 'Mi nota media actual es: $nota_media<br>';

        if ($nota_media < 0 || $nota_media > 10) {
            echo "Nota inválida. La nota debe ser un valor entre 0 y 10.<br>"; // En el hipotetico caso que la nota fuese menor que 0 o mayor que 10, sería una nota invalida.
        } elseif ($nota_media >= 9) {
            echo "Sobresaliente<br>";
        } elseif ($nota_media >= 7) {
            echo "Notable<br>";
        } elseif ($nota_media >= 5) {
            echo "Aprobado<br>";
        } else {
            echo "Suspenso<br>";
        }

        if ($es_matriculado) { // No es necesario especificar en la condición que su valor sea true ya que su valor está inicializado como tal.
            echo "Estado: Alumno matriculado<br>";
        } else {
            echo "Estado: Alumno no matriculado<br>";
        }

        $iterador = 1;
        ?>
        <table>
            <?php
            while ($iterador <= 5) {
                ?>
                <tr>
                    <td><?php echo "Fila número:";?></td>
                    <td><?php echo $iterador;?></td>
                </tr>
                <?php
                $iterador++;
            }
            ?>
        </table>
</body>
</html>