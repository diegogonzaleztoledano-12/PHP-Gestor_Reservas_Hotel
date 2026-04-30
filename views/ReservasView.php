<?php
class ReservasView
{
    public function mostrarFormulario($id_habitacion)
    {

        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        echo '<div class="container"><h1>Configurar Estancia</h1>';
        if ($error) {
            echo '<div class="error-message" style="color:red; margin-bottom:10px;">' . $error . '</div>';
        }
        echo '<form action="index.php?controller=Reservas&action=revisar" method="POST">';
        echo '  <input type="hidden" name="id_habitacion" value="' . $id_habitacion . '">';
        echo '  <label>Fecha de entrada:</label><br><input type="date" name="fecha_entrada" required><br>';
        echo '  <label>Fecha de salida:</label><br><input type="date" name="fecha_salida" required><br><br>';
        echo '  <input type="submit" value="Calcular Resumen y Precio">';
        echo '</form></div>';
    }

    public function mostrarResumen($resumen)
    {
        echo '<div class="container"><h1>Resumen de su Reserva</h1>';

        echo '<div class="resumen-reserva">
            <ul>
                <li><span>Titular:</span> <strong>' . $resumen['usuario'] . '</strong></li>
                <li><span>Entrada:</span> <strong>' . $resumen['fecha_entrada'] . '</strong></li>
                <li><span>Salida:</span> <strong>' . $resumen['fecha_salida'] . '</strong></li>
                <li><span>Total:</span> <strong>' . $resumen['precio_total'] . ' €</strong></li>
            </ul>
          </div>';

        echo '<div class="text-center">';
        echo '  <form action="index.php?controller=Reservas&action=confirmar" method="POST" class="inline-form">
                <input type="hidden" name="id_habitacion" value="' . $resumen['id_habitacion'] . '">
                <input type="hidden" name="fecha_entrada" value="' . $resumen['fecha_entrada'] . '">
                <input type="hidden" name="fecha_salida" value="' . $resumen['fecha_salida'] . '">
                <input type="hidden" name="precio_total" value="' . $resumen['precio_total'] . '">
                <input type="submit" value="Confirmar Reserva" class="btn btn-success">
            </form> ';
        echo '  <a href="index.php?controller=Hoteles&action=listar" class="btn btn-danger">Cancelar y Volver</a>';
        echo '</div>';
        echo '</div>';
    }

    public function mostrarMisReservas($reservas)
    {
        echo '<div class="container"><h1>Mis Reservas</h1>';
        if (empty($reservas)) {
            echo "<p>No tienes reservas realizadas actualmente.</p>";
        } else {
            echo '<table><thead><tr><th>Hotel</th><th>Entrada</th><th>Salida</th><th>Total</th></tr></thead><tbody>';
            foreach ($reservas as $res) {
                echo "<tr><td>{$res['nombre_hotel']}</td><td>{$res['fecha_entrada']}</td><td>{$res['fecha_salida']}</td><td>{$res['precio_total']} €</td></tr>";
            }
            echo '</tbody></table>';
        }
        echo '<br><a class="btn" href="index.php?controller=Hoteles&action=listar">Volver</a></div>';
    }
}
