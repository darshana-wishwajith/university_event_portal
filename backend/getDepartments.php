<?php
    require_once "./../database/DBConnection.php";

    // Get the faculty id from the url (used by the register form and the event filter)
    $faculty = isset($_GET['facultyID']) ? (int)$_GET['facultyID'] : 0;

    $departments_result = Database::search("SELECT * FROM `department` WHERE `faculty` = '".$faculty."'");

    $department_count = $departments_result->num_rows;

    for($i=1; $i<=$department_count; $i++){
        $department_data = $departments_result->fetch_assoc();
        ?>
            <option value="<?php echo $department_data['department_id']; ?>"><?php echo ucwords($department_data['department_name']); ?><?php
                // Show the short code too, for example (ICT)
                if ($department_data['short_name'] != '') {
                    echo ' (' . $department_data['short_name'] . ')';
                }
            ?></option>
        <?php
    }
?>