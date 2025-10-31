<?php
    require_once "./../database/DBConnection.php";

    $faculty = $_GET['facultyID'];
    
    $departments_result = Database::search("SELECT * FROM `department` WHERE `faculty` = '".$faculty."'");

    $department_count = $departments_result->num_rows;

    for($i=1; $i<=$department_count; $i++){
        $department_data = $departments_result->fetch_assoc();
        ?>
            <option value="<?php echo $department_data['department_id']; ?>"><?php echo ucwords($department_data['department_name']); ?></option>
        <?php
    }
?>