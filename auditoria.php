<?php
// PHP orientado a objetos para cumplir con los estándares modernos
class Auditoria {
    private $conexion;
    // IMPORTANTE: Ajusta el nombre de la tabla según la base de datos de tu DBA (Estudiante 1)
    private $tabla = "usuarios"; 

    public function __construct($db) {
        $this->conexion = $db;
    }

    /**
     * Obtiene registros aplicando filtros estrictos para evitar Full Table Scans.
     * Cumple con: SELECT, WHERE, ORDER BY y LIMIT.
     */
    public function obtenerDatosOptimizado($filtroBusqueda, $limite = 10) {
        // 1. Consulta SQL optimizada
        $query = "SELECT id, usuario, email, creado_en 
                  FROM " . $this->tabla . " 
                  WHERE usuario LIKE :busqueda OR email LIKE :busqueda 
                  ORDER BY creado_en DESC 
                  LIMIT :limite";

        // 2. Preparar la sentencia (Previene Inyección SQL)
        $stmt = $this->conexion->prepare($query);

        // 3. Limpiar y sanitizar la entrada
        $busquedaFormateada = "%" . htmlspecialchars(strip_tags($filtroBusqueda)) . "%";

        // 4. Vincular los parámetros
        $stmt->bindParam(':busqueda', $busquedaFormateada, PDO::PARAM_STR);
        // En PDO, el LIMIT debe vincularse explícitamente como ENTERO para evitar errores de sintaxis
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);

        // 5. Ejecutar la consulta
        $stmt->execute();

        return $stmt;
    }
}
?>