

<?php

     function getAll_exe($pt1){
        $sql = "SELECT * FROM ".$pt1[1][1];
        $result = mysqli_query($pt1[0], $sql);

        $all_data=[];
        while($row = mysqli_fetch_assoc($result)) {
            $unit_data=[$row["id"],$row["firstname"],$row["lastname"],$row["email"],$row["reg_date"]];
            array_push($all_data, $unit_data);
        }
        return $all_data;
    }

    function getOne_exe($pt1){
        $check_date= explode(",",$pt1[1][2]);
        $tabla_use= $pt1[1][1];

        $sql;
        switch ($pt1[1][0]) {
            case "get":
                switch ($pt1[1][1]) {
                    case "users":
                        $sql= "SELECT * FROM $tabla_use WHERE firstname= '".$check_date[0]."' AND email= '".$check_date[1]."'";
                        break;
                    case "data":
                        $sql= "SELECT * FROM $tabla_use WHERE firstname= '".$check_date[0]."'";
                        break;
                    default:
                        $sql= "ERROR GET-EXE";
                }
                break;
            case "post":
                $sql= "SELECT * FROM ".$pt1[1][1]." WHERE firstname= '".$check_date[0]."'";
                break;
            case "put":
                $sql= "SELECT * FROM $tabla_use WHERE firstname= '".$check_date[1]."' AND email= '".$check_date[2]."'";
                break;
            case "delete":
                    $sql= "SELECT * FROM $tabla_use WHERE firstname= '".$check_date[0]."' AND email= '".$check_date[1]."'";
                break;
            default:
                $sql= "ERROR GET-1";
        }    
        
        if($sql != "ERROR GET-1" || $sql != "ERROR GET-EXE"){
            $result = mysqli_query($pt1[0], $sql);
            $all_data=[];
            while($row = mysqli_fetch_assoc($result)) {
                $unit_data=[$row["id"],$row["firstname"],$row["email"]];
                array_push($all_data, $unit_data);
            }

            if(count($all_data) == 0){
                array_push($all_data, "ERROR GET-2");
            }
        }
        else{
            array_push($all_data, $sql);
        }

        return $all_data;
    }

    function post_exe($pt1){
        $resp_getOne= getOne_exe($pt1);
        $date_in= explode(",",$pt1[1][2]);

        $resp_post=[];
        if(($resp_getOne[0] == "ERROR GET-2")){
            $tabla_use= $pt1[1][1];
            $sql = "INSERT INTO $tabla_use (firstname, email) VALUES ('".$date_in[0]."', '".$date_in[1]."')";
            mysqli_query($pt1[0], $sql);
            
            $actualizar_data=$pt1[1][0]="get";
            $verify_post= getOne_exe($pt1);

            if($verify_post[0] == "ERROR GET-2"){
                array_push($resp_post, "ERROR POST-2");
            }
            else{
                array_push($resp_post, "GUARDADO");
            }
        }
        else{
            array_push($resp_post, "ERROR POST-1");
        }

        return $resp_post;
    }

    function put_exe($pt1){
        $resp_getOne= getOne_exe($pt1);

        $resp_put=[];
        if($resp_getOne[0] == "ERROR GET-2"){
            array_push($resp_put, "ERROR PUT-1");
        }
        else{

            $tabla_use= $pt1[1][1];
            $data_in= explode(",", $pt1[1][2]);
            $sql = "UPDATE $tabla_use SET email='$data_in[0]' WHERE id=".$resp_getOne[0][0];
            mysqli_query($pt1[0], $sql);

            $data_in[2]=$data_in[0];
            $pt1[1][2]= implode(",", $data_in);

            $verify_post= getOne_exe($pt1);

            if($verify_post[0] == "ERROR GET-2"){
                array_push($resp_put, "ERROR PUT-2");
            }
            else{
                array_push($resp_put, "ACTUALIZADO");
            }
        }

        return $resp_put;
    }

    function delete_exe($pt1){
        $resp_getOne= getOne_exe($pt1);

        $resp_delete=[];
        if($resp_getOne[0] == "ERROR GET-2"){
            array_push($resp_delete, "ERROR DELETE-1");
        }
        else{
            $tabla_use= $pt1[1][1];
            $sql = "DELETE FROM $tabla_use WHERE id=".$resp_getOne[0][0];
            mysqli_query($pt1[0], $sql);

            $verify_post= getOne_exe($pt1);

            if($verify_post[0] == "ERROR GET-2"){
                array_push($resp_delete, "BORRADO");
            }
            else{
                array_push($resp_delete, "ERROR DELETE-2");
            }
        }

        return $resp_delete;
    }
?>

