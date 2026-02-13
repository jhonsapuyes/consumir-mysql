

<?php
    include '../conexion/index.php';
    include '../queries/index.php';

    function run_queries($pt1){
        $conexion_use= execute_connection(["","","",""]); # pon las credenciales de db

        $data_out="";
        switch ($pt1[0]) {
            case "get":
                $data_out= getOne_exe([$conexion_use,$pt1]);
                break;
            case "post":
                $data_out= post_exe([$conexion_use,$pt1]);
                break;
            case "put":
                $data_out= put_exe([$conexion_use,$pt1]);
                break;
            case "delete":
                $data_out= delete_exe([$conexion_use,$pt1]);
                break;
            default:
                $data_out= "ERROR peticion-1";
        }  

        try {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($data_out, true);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode("ERROR peticion-2", true);
        }
    }

?>

