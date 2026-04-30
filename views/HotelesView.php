<?php
class HotelesView
{
    public function mostrarListaHoteles($hoteles)
    {
        echo '<div class="container"><h1>Hoteles Disponibles</h1>';
        echo '<table>
            <thead><tr><th>Nombre</th><th>Ubicación</th><th>Acción</th></tr></thead>
            <tbody>';
        foreach ($hoteles as $hotel) {
            echo "<tr>
                <td>{$hotel['nombre']}</td>
                <td>{$hotel['direccion']}</td>
                <td><a href='index.php?controller=Habitaciones&action=listar&id_hotel={$hotel['id']}' class='btn'>Ver Habitaciones</a></td>
              </tr>";
        }
        echo '</tbody></table>';
        echo '<a href="index.php?controller=Usuarios&action=cerrarSesion" class="btn btn-danger">Cerrar Sesión</a></div>';
    }
}
