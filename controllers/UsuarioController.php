<?php
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/RolModel.php';
require_once __DIR__ . '/../models/EspecialidadModel.php';

class UsuarioController {
    private $model;
    private $rolModel;
    private $espModel;

    public function __construct() {
        $this->model = new UsuarioModel();
        $this->rolModel = new RolModel();
        $this->espModel = new EspecialidadModel();
    }

    // Lee y limpia los datos del formulario
    private function datosFormulario() {
        return [
            'dni'             => trim(isset($_POST['dni']) ? $_POST['dni'] : ''),
            'nombre'          => trim(isset($_POST['nombre']) ? $_POST['nombre'] : ''),
            'apellido'        => trim(isset($_POST['apellido']) ? $_POST['apellido'] : ''),
            'email'           => trim(isset($_POST['email']) ? $_POST['email'] : ''),
            'telefono'        => trim(isset($_POST['telefono']) ? $_POST['telefono'] : ''),
            'password'        => isset($_POST['password']) ? (string)$_POST['password'] : '',
            'rol_id'          => isset($_POST['rol_id']) ? (int)$_POST['rol_id'] : 0,
            'especialidad_id' => isset($_POST['especialidad_id']) ? (int)$_POST['especialidad_id'] : 0,
            'activo'          => isset($_POST['activo']) ? 1 : 0
        ];
    }

    private function validar($id, $d, $esVeterinario) {
        $errores = [];
        if (!preg_match('/^\d{8}$/', $d['dni'])) $errores[] = 'El DNI debe tener 8 dígitos.';
        elseif ($this->model->dniExiste($d['dni'], $id)) $errores[] = 'Ese DNI ya está registrado.';
        if ($d['nombre'] == '' || mb_strlen($d['nombre']) > 100) $errores[] = 'El nombre es obligatorio (máx. 100 caracteres).';
        if ($d['apellido'] == '' || mb_strlen($d['apellido']) > 100) $errores[] = 'El apellido es obligatorio (máx. 100 caracteres).';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no es válido.';
        elseif ($this->model->emailExiste($d['email'], $id)) $errores[] = 'Ese email ya está registrado.';
        if ($d['telefono'] != '' && !preg_match('/^\d{9}$/', $d['telefono'])) $errores[] = 'El teléfono debe tener 9 dígitos.';
        if ($id == 0 && strlen($d['password']) < 6) $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        if ($id > 0 && $d['password'] != '' && strlen($d['password']) < 6) $errores[] = 'La nueva contraseña debe tener al menos 6 caracteres.';
        if ($esVeterinario && !$this->espModel->existe($d['especialidad_id'])) $errores[] = 'Selecciona la especialidad del veterinario.';
        return implode(' ', $errores);
    }

    // Devuelve true si el id de rol está entre los asignables al personal
    private function rolAsignable($rol_id, $roles) {
        foreach ($roles as $r) if ($r['id'] == $rol_id) return $r['rol_nombre'];
        return false;
    }

    public function listUsuarios() {
        $usuarios = $this->model->getPersonal();
        $usuario = Seguridad::usuario();
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/usuariolist.php';
    }

    public function createUsuario() {
        $roles = $this->rolModel->getRolesPersonal();
        $especialidades = $this->espModel->getEspecialidades();
        $mensajeError = '';
        $esAdminEditado = false;
        $usuarioEditado = ['id' => 0, 'dni' => '', 'nombre' => '', 'apellido' => '', 'email' => '', 'telefono' => '',
                           'rol_id' => 0, 'especialidad_id' => 0, 'activo' => 1, 'rol' => ''];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $d = $this->datosFormulario();
            $nombreRol = $this->rolAsignable($d['rol_id'], $roles);
            if (!$nombreRol) {
                $mensajeError = 'Selecciona un rol válido.';
            } else {
                $esVet = ($nombreRol == 'Veterinario');
                $mensajeError = $this->validar(0, $d, $esVet);
            }
            if ($mensajeError == '') {
                $this->model->createUsuario($d['dni'], $d['nombre'], $d['apellido'], $d['email'], $d['password'],
                                            $d['telefono'], $d['rol_id'], $esVet ? $d['especialidad_id'] : null);
                header("Location: index.php?controller=usuario&action=list&ok=creado");
                exit;
            }
            $usuarioEditado = array_merge($usuarioEditado, $d);
        }
        include __DIR__ . '/../views/usuarioform.php';
    }

    public function editUsuario() {
        $roles = $this->rolModel->getRolesPersonal();
        $especialidades = $this->espModel->getEspecialidades();
        $mensajeError = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $actual = $this->model->getUsuarioById($id);
            if (!$actual || $actual['rol'] == 'Cliente') { echo "Usuario no encontrado."; return; }

            $esAdminEditado = ($actual['rol'] == 'Administrador');
            $d = $this->datosFormulario();
            if ($esAdminEditado) {            // el rol del administrador no se cambia
                $d['rol_id'] = (int)$actual['rol_id'];
                $nombreRol = 'Administrador';
            } else {
                $nombreRol = $this->rolAsignable($d['rol_id'], $roles);
            }
            if ($id == Seguridad::usuario()['id']) $d['activo'] = 1; // no puede desactivarse a sí mismo

            if (!$nombreRol) {
                $mensajeError = 'Selecciona un rol válido.';
            } else {
                $esVet = ($nombreRol == 'Veterinario');
                $mensajeError = $this->validar($id, $d, $esVet);
            }
            if ($mensajeError == '') {
                $this->model->updateUsuario($id, $d['dni'], $d['nombre'], $d['apellido'], $d['email'], $d['password'],
                                            $d['telefono'], $d['rol_id'], $esVet ? $d['especialidad_id'] : null, $d['activo']);
                header("Location: index.php?controller=usuario&action=list&ok=actualizado");
                exit;
            }
            $usuarioEditado = array_merge($actual, $d);
            $usuarioEditado['id'] = $id;
        } else {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $usuarioEditado = $this->model->getUsuarioById($id);
            if (!$usuarioEditado || $usuarioEditado['rol'] == 'Cliente') { echo "Usuario no encontrado."; return; }
            $esAdminEditado = ($usuarioEditado['rol'] == 'Administrador');
        }
        include __DIR__ . '/../views/usuarioform.php';
    }
}
?>
