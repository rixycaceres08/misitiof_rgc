<?php
require_once 'conexionf2.php';
require_once 'fclases.php';

class modificarcliente extends DatosPersona
{
    const TABLA = 'clientes';

    // Cantidad de registros que se muestran por página
    const REGISTROS_POR_PAGINA = 6;

    public function guardar()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('INSERT INTO ' . self::TABLA . ' (nomcli, direccli, telres_cli, telcel_cli, email_cli) VALUES(:nombre, :direccion, :telresidencial, :telcelular, :email)');
        $consulta->bindParam(':nombre', $this->dnombre);
        $consulta->bindParam(':direccion', $this->ddireccion);
        $consulta->bindParam(':telresidencial', $this->dtelresi);
        $consulta->bindParam(':telcelular', $this->dtelcel);
        $consulta->bindParam(':email', $this->demail);
        $consulta->execute();
        $conexion = null;
    }

    public static function ConsultarClientes()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT idcli, nomcli FROM ' . self::TABLA . ' ORDER BY nomcli');
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_OBJ);
        return $registros;
    }

    public function ConsultarClientesId()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT * FROM ' . self::TABLA . ' WHERE idcli = :codcli');
        $consulta->bindParam(':codcli', $this->dcodigo);
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_OBJ);
        return $registros;
    }

    public function actualizar()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('UPDATE ' . self::TABLA . ' SET nomcli = :nombre, direccli = :direccion, telres_cli = :telresidencial, telcel_cli = :telcellular, email_cli = :email WHERE idcli = :codcli');

        $consulta->bindParam(':nombre', $this->dnombre);
        $consulta->bindParam(':direccion', $this->ddireccion);
        $consulta->bindParam(':telresidencial', $this->dtelresi);
        $consulta->bindParam(':telcellular', $this->dtelcel);
        $consulta->bindParam(':email', $this->demail);
        $consulta->bindParam(':codcli', $this->dcodigo);

        $consulta->execute();
        $conexion = null;
    }

    public function eliminarcliente()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' WHERE idcli = :codcli');

        $consulta->bindParam(':codcli', $this->dcodigo);
        $consulta->execute();
        $conexion = null;
    }

    public static function limitRegistros($inicio, $hasta)
    {
        $conexion = new Conexion();
        $inicio = (int) $inicio;
        $hasta = (int) $hasta;
        $consulta = $conexion->prepare('SELECT * FROM ' . self::TABLA . ' ORDER BY idcli ASC LIMIT ' . $inicio . ',' . $hasta);
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_OBJ);
        return $registros;
    }

    // ===== NUEVO: soporte de paginación =====

    public static function totalRegistros()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT COUNT(*) AS total FROM ' . self::TABLA);
        $consulta->execute();
        $fila = $consulta->fetch(PDO::FETCH_OBJ);
        return (int) $fila->total;
    }

    public static function totalPaginas()
    {
        return (int) ceil(self::totalRegistros() / self::REGISTROS_POR_PAGINA);
    }

    public static function listarClientesPaginado($pagina = 1)
    {
        if ($pagina < 1) {
            $pagina = 1;
        }
        $inicio = ($pagina - 1) * self::REGISTROS_POR_PAGINA;
        return self::limitRegistros($inicio, self::REGISTROS_POR_PAGINA);
    }
}
