<?php
    // One-time script: turns every plain text password into a secure hash.
    // Run it from the project folder:  D:\xampp\php\php.exe database\hashPasswords.php
    // It is safe to run again, because passwords that are already hashed are skipped.

    // Only allow this script from the command line, never from the browser
    if(php_sapi_name() != 'cli'){
        die("Run this script from the command line.");
    }

    include __DIR__ . '/DBConnection.php';

    $tables = ['user', 'admin'];

    foreach($tables as $table){
        $result = Database::search("SELECT `email`, `password` FROM `$table`");
        $count = 0;

        while($row = $result->fetch_assoc()){
            // password_hash() results always start with $2y$
            if(substr($row['password'], 0, 4) == '$2y$'){
                continue;
            }

            $hashed = password_hash($row['password'], PASSWORD_DEFAULT);
            Database::prepared("UPDATE `$table` SET `password` = ? WHERE `email` = ?", "ss", [$hashed, $row['email']]);
            $count++;
        }

        echo "$table: $count passwords hashed\n";
    }
?>
