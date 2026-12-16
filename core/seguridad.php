<?php
define('TIEMPO_SESION', 15 * 60); // 15 minutos de inactividad

function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

class Seguridad {

    public static function iniciarSesion() {
        session_name('VETCLIN');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);
        session_start();

        if (isset($_SESSION['usuario'])) {
            if (time() - $_SESSION['ultima_actividad'] > TIEMPO_SESION) {
                self::cerrarSesion();
                session_start();
                $_SESSION['expirada'] = true;
            } else {
                $_SESSION['ultima_actividad'] = time(); // renueva el contador
            }
        }
    }

    public static function login($usuario) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['ultima_actividad'] = time();
    }

    public static function cerrarSesion() {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        session_destroy();
    }

    public static function usuario() {
        return isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
    }

    public static function esAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }

    public static function json($datos, $codigo = 200) {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos);
        exit;
    }

    public static function exigirLogin() {
        if (self::usuario()) return;
        $url = 'index.php?controller=auth&action=login' . (!empty($_SESSION['expirada']) ? '&expirada=1' : '');
        if (self::esAjax()) self::json(['ok' => false, 'mensaje' => 'Sesión expirada.', 'redirect' => $url], 401);
        header("Location: $url");
        exit;
    }

    public static function exigirRol($roles) {
        self::exigirLogin();
        if (in_array($_SESSION['usuario']['rol'], $roles)) return;
        $url = 'index.php?controller=inicio&action=panel&error=permiso';
        if (self::esAjax()) self::json(['ok' => false, 'mensaje' => 'No tienes permisos.', 'redirect' => $url], 403);
        header("Location: $url");
        exit;
    }

    public static function token() {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }

    public static function campoToken() {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    public static function validarToken() {
        $t = isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN']
           : (isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '');
        return is_string($t) && hash_equals(self::token(), $t);
    }
}
?>
