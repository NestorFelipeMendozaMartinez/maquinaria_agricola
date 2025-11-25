<?php
// login.php
session_start();
require_once __DIR__ . '/config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['user'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($user_input === '' || $password === '') {
        $error = "Completa todos los campos.";
    } else {
        // buscar por email o nombre
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? OR nombre = ? LIMIT 1");
        $stmt->execute([$user_input, $user_input]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            $dbpass = $usuario['password'];
            $ok = false;
            
            // Verificar contraseña
            if (password_verify($password, $dbpass)) {
                $ok = true;
            } elseif ($password === $dbpass) {
                $ok = true;
            }

            if ($ok) {
                $_SESSION['usuario'] = [
                    'id' => $usuario['id'],
                    'nombre' => $usuario['nombre'],
                    'email' => $usuario['email'],
                    'rol' => $usuario['rol']
                ];
                
                // Redirigir según el rol a los dashboards específicos
                if ($usuario['rol'] === 'administrador' || $usuario['rol'] === 'admin') {
                    header("Location: dashboard_admin.php");
                } else {
                    header("Location: dashboard_operador.php");
                }
                exit;
            } else {
                $error = "❌ Contraseña incorrecta.";
            }
        } else {
            $error = "❌ No existe el usuario.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Login - Maquinaria</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="min-height:90vh">
  <div class="card p-4 shadow col-md-4">
    <h4 class="mb-3 text-center">📋 Sistema de Maquinaria</h4>
    <?php if($error): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Email o Nombre</label>
        <input name="user" class="form-control" value="<?php echo htmlspecialchars($_POST['user'] ?? ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Entrar</button>
    </form>
    
   
    </div>
  </div>
</div>
</body>
</html>