

<?php
    include '../peticiones/index.php';

    $type_use=$_POST['type'];
    $exe=$_POST['execute'];
    $data_use=$_POST['data_use'];

    $run_handler= $type_use;
    switch ($run_handler) {
        case "users":
            switch ($exe) {
                case "get":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                case "post":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                case "put":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                case "delete":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                default:
                    echo json_encode("ERROR users-2", true);
            }            
            break;
        case "data":
            switch ($exe) {
                case "get":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                case "post":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                case "put":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                case "delete":
                    run_queries([$exe,$type_use,$data_use]);
                    break;
                default:
                    echo json_encode("ERROR data-2", true);
            }            
            break;
        default:
            echo json_encode("ERROR handler-1", true);
    }

?>

