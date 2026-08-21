<?php
require_once 'conexionf2.php';

class datosProductos
{
    const TABLA = 'inventario';

    private $codproducto;
    private $nom_producto; 
    private $costoproducto;
    private $porc_ventapro;
    private $precio_ventapro;
    private $imagenpro;
    private $stockpro;
    private $fechapro;

    public function __construct(
        $codproducto = null,
        $nom_producto = " ",
        $costoproducto = 0.00,
        $porc_ventapro = 0,
        $precio_ventapro = 0.0,
        $imagenpro = " ",
        $stockpro = 0,
        $fechapro = null
    ) {
        $this->codproducto = $codproducto;
        $this->nom_producto = $nom_producto;
        $this->costoproducto = $costoproducto;
        $this->porc_ventapro = $porc_ventapro;
        $this->precio_ventapro = $precio_ventapro;
        $this->imagenpro = $imagenpro;
        $this->stockpro = $stockpro;
        $this->fechapro = $fechapro;
    }
    
    public function get_codproducto(){ return $this->codproducto; }
    public function get_nom_producto(){ return $this->nom_producto; }
    public function get_costo_producto(){ return $this->costoproducto; }
    public function get_porc_ventapro(){ return $this->porc_ventapro; }
    public function get_precio_ventapro(){ return $this->precio_ventapro; }
    public function get_imagenpro(){ return $this->imagenpro; }
    public function get_stockpro(){ return $this->stockpro; }
    public function get_fechapro(){ return $this->fechapro; }

    public function set_codproducto($v){ $this->codproducto = $v; }
    public function set_nom_producto($v){ $this->nom_producto = $v; }
    public function set_costo_producto($v){ $this->costoproducto = $v; }
    public function set_porc_ventapro($v){ $this->porc_ventapro = $v; }
    public function set_precio_ventapro($v){ $this->precio_ventapro = $v; }
    public function set_imagenpro($v){ $this->imagenpro = $v; }
    public function set_stockpro($v){ $this->stockpro = $v; }
    public function set_fechapro($v){ $this->fechapro = $v; }

    public function guardarProducto()
    {
        $conexion = new Conexion();

        // Se agrega la columna "codigo" (llave primaria, se ingresa manualmente
        // desde el formulario, no es AUTO_INCREMENT en la tabla inventario)
        $consulta = $conexion->prepare(
            "INSERT INTO " . self::TABLA . " (codigo, nom_producto, costo, porc_venta, precio_venta, imagen, stock, fecha) VALUES (:codpro, :producto, :pcosto, :pporc_venta, :pprecio_venta, :pImagen, :pstock, :pFecha)"
        );

        $consulta->bindValue(':codpro', $this->codproducto, PDO::PARAM_INT);
        $consulta->bindValue(':producto', $this->nom_producto);
        $consulta->bindValue(':pcosto', $this->costoproducto);
        $consulta->bindValue(':pporc_venta', $this->porc_ventapro);
        $consulta->bindValue(':pprecio_venta', $this->precio_ventapro);
        $consulta->bindValue(':pImagen', $this->imagenpro);
        $consulta->bindValue(':pstock', $this->stockpro, PDO::PARAM_INT);
        $consulta->bindValue(':pFecha', $this->fechapro);

        return $consulta->execute();
    }

    // Consulta de actualización
    public function actualizarProducto()
    {
        $conexion = new Conexion();
        // Preparar la consulta
        $consulta = $conexion->prepare('UPDATE ' . self::TABLA . ' SET nom_producto = :producto, costo = :pcosto, porc_venta = :pporc_venta, precio_venta = :pprecio_venta, imagen = :pImagen, fecha = :pFecha where codigo = :codpro');

        // Asignar los valores
        $consulta->bindValue(':producto', $this->nom_producto);
        $consulta->bindValue(':pcosto', $this->costoproducto);
        $consulta->bindValue(':pporc_venta', $this->porc_ventapro);
        $consulta->bindValue(':pprecio_venta', $this->precio_ventapro);
        $consulta->bindValue(':pImagen', $this->imagenpro);
        $consulta->bindValue(':pFecha', $this->fechapro);
        $consulta->bindValue(':codpro', $this->codproducto);

        $consulta->execute(); // Ejecutar la consulta
        $conexion = null; // Cerrar conexión
    }

    // Actualizar stock
    public static function actualizarStock($v_idpro, $canstock, $nuevacant)
    {
        $nuevo_stock = 0;
        if (isset($v_idpro, $canstock, $nuevacant)) {
            $nuevo_stock = $canstock + $nuevacant;
        } else {
            exit;
        }

        $conexion = new Conexion();
        // Preparar la consulta
        $consulta = $conexion->prepare('UPDATE ' . self::TABLA . ' SET stock = :p_stock where codigo = :codpro');

        // Asignar los valores
        $consulta->bindValue(':p_stock', $nuevo_stock);
        $consulta->bindValue(':codpro', $v_idpro);

        $consulta->execute(); // Ejecutar la consulta
        return $consulta;
    }

    public static function todosProductos()
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT COUNT(*) FROM ' . self::TABLA);
        $consulta->execute();
        $registros = $consulta->fetchColumn();
        return $registros;
    }

    // Cantidad de registros que se muestran por página en el listado
    const REGISTROS_POR_PAGINA = 6;

    // Lista los productos correspondientes a una página específica (para la tabla de inventario)
    public static function listarProductos($pagina = 1)
    {
        if ($pagina < 1) {
            $pagina = 1;
        }
        $inicio = ($pagina - 1) * self::REGISTROS_POR_PAGINA;

        $conexion = new Conexion();
        $consulta = $conexion->prepare(
            'SELECT * FROM ' . self::TABLA . ' ORDER BY codigo ASC LIMIT :inicio, :registros'
        );
        $consulta->bindValue(':inicio', $inicio, PDO::PARAM_INT);
        $consulta->bindValue(':registros', self::REGISTROS_POR_PAGINA, PDO::PARAM_INT);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_OBJ);
    }

    // Calcula el número total de páginas del listado de inventario
    public static function totalPaginas()
    {
        return (int) ceil(self::todosProductos() / self::REGISTROS_POR_PAGINA);
    }

    // Consultar producto por código
    public static function consultarProductoCod($codproducto)
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT * FROM ' . self::TABLA . ' where codigo = :codpro');
        $consulta->bindValue(':codpro', $codproducto);
        $consulta->execute();
        $registros = $consulta->fetchAll(PDO::FETCH_OBJ);
        return $registros;
    }

    // Eliminar producto
    public function eliminarproducto()
    {
        $conexion = new Conexion();
        // Preparar la consulta
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' where codigo = :codpro');

        // Asignar los valores
        $consulta->bindValue(':codpro', $this->codproducto);
        $consulta->execute(); // Ejecutar la consulta
        $conexion = null; // Cerrar conexión
    }
}
