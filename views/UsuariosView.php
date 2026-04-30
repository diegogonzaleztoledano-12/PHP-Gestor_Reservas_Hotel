<?php
class UsuariosView
{
    public function mostrarLogin($error = null)
    {
        echo '<div class="container">
            <h1>Acceso</h1>';

        if ($error) echo "<div class='error-message'>$error</div>";

        echo '<form action="index.php?controller=Usuarios&action=validar" method="POST">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" name="usuario" placeholder="Tu nombre de usuario" required>
            </div>
            
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <input type="submit" value="Entrar">
          </form>
        
          <p >
            ¿No tienes cuenta? <a class="btn btn-register" href="index.php?controller=Usuarios&action=mostrarRegistro">Regístrate aquí</a>
          </p>
        </div>';
    }

    public function mostrarRegistro($error = null)
    {
        echo '<div class="container">
            <h1>Registro de Nuevo Usuario</h1>';

        if ($error) {
            echo "<div class='error-message'>$error</div>";
        }

        echo '<form action="index.php?controller=Usuarios&action=registrar" method="POST">
            
            <div class="form-group">
                <label>Usuario:</label>
                <input type="text" name="usuario" required>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Dirección:</label>
                <input type="text" name="direccion">
            </div>

            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>

            <input type="submit" value="Crear Cuenta">
          </form>
          
          <div style="margin-top: 15px;">
            <a class="btn" href="index.php">Volver al Login</a>
          </div>
        </div>';
    }
}
