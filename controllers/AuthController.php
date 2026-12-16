<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function login() {
        if (Seguridad::usuario()) {
            header("Location: index.php?controller=inicio&action=panel");
            exit;
        }
        $expirada = !empty($_SESSION['expirada']) || isset($_GET['expirada']);
        unset($_SESSION['expirada']);
        include __DIR__ . '/../views/login.php';
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') Seguridad::json(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);

        if (isset($_SESSION['bloqueo']) && $_SESSION['bloqueo'] > time()) {
            Seguridad::json(['ok' => false, 'mensaje' => 'Demasiados intentos. Espera un minuto.'], 429);
        }

        $email = filter_var(trim(isset($_POST['email']) ? $_POST['email'] : ''), FILTER_VALIDATE_EMAIL);
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';
        if (!$email || $password == '') {
            Seguridad::json(['ok' => false, 'mensaje' => 'Ingresa un email y una contraseña válidos.'], 422);
        }

        $u = $this->model->getUsuarioPorEmail($email);
        if (!$u || !password_verify($password, $u['password'])) {
            $_SESSION['fallos'] = (isset($_SESSION['fallos']) ? $_SESSION['fallos'] : 0) + 1;
            if ($_SESSION['fallos'] >= 5) {
                $_SESSION['bloqueo'] = time() + 60;
                $_SESSION['fallos'] = 0;
            }
            Seguridad::json(['ok' => false, 'mensaje' => 'Credenciales incorrectas.'], 401);
        }

        if (!$u['activo']) {
            Seguridad::json(['ok' => false, 'mensaje' => 'Tu cuenta está desactivada. Comunícate con la clínica.'], 403);
        }

        unset($_SESSION['fallos'], $_SESSION['bloqueo']);
        Seguridad::login([
            'id'     => (int)$u['id'],
            'nombre' => $u['nombre'] . ' ' . $u['apellido'],
            'email'  => $u['email'],
            'rol'    => $u['rol']
        ]);
        Seguridad::json(['ok' => true, 'redirect' => 'index.php?controller=inicio&action=panel']);
    }

        public function register() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            Seguridad::json(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);
        }

        $dni       = trim($_POST['dni'] ?? '');
        $nombre    = trim($_POST['nombre'] ?? '');
        $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $telefono  = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $password  = (string)($_POST['password'] ?? '');

        if (!preg_match('/^[0-9]{8}$/', $dni)) {
            Seguridad::json(['ok' => false, 'mensaje' => 'El DNI debe tener 8 dígitos.'], 422);
        }
        if ($nombre === '') {
            Seguridad::json(['ok' => false, 'mensaje' => 'Ingresa tu nombre completo.'], 422);
        }
        if (!$email) {
            Seguridad::json(['ok' => false, 'mensaje' => 'Ingresa un correo electrónico válido.'], 422);
        }
        if ($telefono !== '' && !preg_match('/^[0-9]{9}$/', $telefono)) {
            Seguridad::json(['ok' => false, 'mensaje' => 'El teléfono debe tener 9 dígitos.'], 422);
        }
        if (strlen($password) < 6) {
            Seguridad::json(['ok' => false, 'mensaje' => 'La contraseña debe tener al menos 6 caracteres.'], 422);
        }

        if ($this->model->dniExiste($dni, 0)) {
            Seguridad::json(['ok' => false, 'mensaje' => 'Este DNI ya está registrado.'], 409);
        }
        if ($this->model->emailExiste($email, 0)) {
            Seguridad::json(['ok' => false, 'mensaje' => 'Este correo ya está registrado.'], 409);
        }

        $nuevoId = $this->model->registrarCliente($dni, $nombre, $email, $telefono, $direccion, $password);
        if (!$nuevoId) {
            Seguridad::json(['ok' => false, 'mensaje' => 'No se pudo crear la cuenta en la base de datos.'], 500);
        }

        Seguridad::login([
            'id'     => $nuevoId,
            'nombre' => $nombre,
            'email'  => $email,
            'rol'    => 'Cliente'
        ]);

        Seguridad::json(['ok' => true, 'redirect' => 'index.php?controller=inicio&action=panel']);
    }


    public function logout() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') Seguridad::json(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);
        Seguridad::cerrarSesion();
        Seguridad::json(['ok' => true, 'redirect' => 'index.php?controller=auth&action=login']);
    }
}
?>