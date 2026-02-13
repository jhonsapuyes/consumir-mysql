

<?php
    include 'php/conexion/index.php';

    $conn= execute_connection(["","","",""]); # pon las credenciales de db

    function new_table($pt1){
        $newTable_1 = "CREATE TABLE usuarios (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        firstname VARCHAR(30) NOT NULL,
        email VARCHAR(50)
        )";

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            if (mysqli_query($pt1, $newTable_1)) {
                echo "Table created successfully";
            }
        } 
        catch (mysqli_sql_exception $e) {
            echo "Error creating table: " . $e->getMessage();
        } 
        catch (Exception $e) {
            echo "General error: " . $e->getMessage();
        } 
        finally {
            if ($pt1) {
                mysqli_close($pt1);
            }
        }
    }
    //new_table($conn);

?>

