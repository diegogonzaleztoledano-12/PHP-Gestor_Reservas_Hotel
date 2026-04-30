<?php
class HabitacionesView
{
    public function mostrarListaHabitaciones($habitaciones, $nombreHotel)
    {
        echo '<div class="container">
                <h1>Habitaciones en: ' . htmlspecialchars($nombreHotel) . '</h1>';
        
        if (empty($habitaciones)) {
            echo '<p>No hay habitaciones disponibles en este hotel.</p>';
        } else {
            echo '<table>
                    <thead>
                        <tr>
                            <th>Tipo de Habitación</th>
                            <th>Precio por Noche</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>';

            foreach ($habitaciones as $habitacion) {
                echo '<tr>
                        <td>' . htmlspecialchars($habitacion['tipo']) . '</td>
                        <td>' . number_format($habitacion['precio_noche'], 2) . ' €</td>
                        <td>
                            <a class="btn" href="index.php?controller=Reservas&action=mostrarFormulario&id_habitacion=' . $habitacion['id'] . '">Seleccionar</a>
                        </td>
                      </tr>';
            }

            echo '    </tbody>
                  </table>';
        }

        echo '<div style="margin-top: 20px;">
                <a href="index.php?controller=Hoteles&action=listar" class="btn btn-danger">Volver al listado</a>
              </div>
            </div>';
    }
}

