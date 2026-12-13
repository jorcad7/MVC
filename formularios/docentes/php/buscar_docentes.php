<?php
require_once("../php/modelo.php");
$mclase= new clase_docentes();
$registros=$mclase->_consultartodo($_POST['valor']); 
echo "<table id='tabla' name='tabla' class='table table-bordered'>
        <thead class='bg-primary text-light text-center'>
            <tr>
                <th>#</th>
                <th>CÓDIGO</th>
                <th>CEDULA</th>
                <th>NOMBRES</th>
                <th>APELLIDOS</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>";

    $f=1;
    while ($fila = $registros->fetch())
    {
        echo "<tr>
                <td>".$f."</td>
                <td>".$fila['doc_id']."</td>
                <td>".$fila['doc_cedula']."</td>
                <td>".$fila['doc_nombres']."</td>
                <td>".$fila['doc_apellidos']."</td>

                <td class='text-center'><a href='../vistas/modificar.php?v_id=".$fila['doc_id']."'><img src='../../../Src/imgs/edit.png'></a></td>
                <td class='text-center'><img src='../../../Src/imgs/delete.png' onclick='ajax_eli_docentes(".$fila['doc_id'].");' data-bs-toggle='modal' data-bs-target='#eliminar'></td>
           

            </tr>";
        $f++;
    }

echo "</table>";
?>