<?php
include "database/DBConnection.php";

if(isset($_GET['f_id'])){
    $f_id = $_GET['f_id'];
    
    $rs = Database::search("SELECT * FROM `department` WHERE `faculty` = '".$f_id."'");
    
    echo '<option value="0">Department</option>';
    
    while($data = $rs->fetch_assoc()){
        echo '<option value="'.$data['department_id'].'">'.$data['department_name'].'</option>';
    }
}
?>
