

<?php

    function execute_connection($pt1){
        $host= $pt1[0];     
        $usuario= $pt1[1];       
        $clave= $pt1[2];             
        $base_datos= $pt1[3]; 

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conexion = mysqli_connect($host, $usuario, $clave, $base_datos);
            mysqli_set_charset($conexion, "utf8mb4");
            return $conexion;
        } 
        catch (mysqli_sql_exception $e) {
            return "Error de conexión: " . $e->getMessage();
        }


    }
?>

