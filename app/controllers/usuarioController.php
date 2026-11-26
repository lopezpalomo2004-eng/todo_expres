<?php
require_once __DIR__ . "/../models/usuario.php";

class usuarioController
{
    public function index()
    {
        $usuarioModel = new Usuario();

        try {
            $usuarios = $usuarioModel->getAll();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $usuarios = [];
        }

        require_once __DIR__ . "/../views/usuario/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/usuario/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];
        $id_rol = $_POST['id_rol'];

        $usuario = new Usuario();
        $resultado = $usuario->guardar($nombre, $correo, $contrasena, $id_rol);
        if ($resultado) {
            echo "Usuario guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el usuario";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloUsuario = new Usuario();
        $usuario = $modeloUsuario->getById($id);

        require_once __DIR__ . "/../views/usuario/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];
        $id_rol = $_POST['id_rol'];

        $usuario = new Usuario();
        $resultado = $usuario->actualizar($id, $nombre, $correo, $contrasena, $id_rol);
        if ($resultado) {
            echo "Usuario actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el usuario";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $usuario = new Usuario();
        if ($usuario->eliminar($id)) {
            echo "Usuario eliminado correctamente";
        } else {
            echo "No se puede eliminar el usuario";
        }
        $this->index();
    }

    public function listarjson()
{
    header("Content-Type: application/json; charset=utf-8");
    $usuario = new usuario();
    $usuarios= $usuario->getAll();
    $json= json_encode($usuarios, JSON_UNESCAPED_UNICODE);

    echo $json;
}
}