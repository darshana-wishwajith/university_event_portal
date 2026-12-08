<?php
    // Load the settings from the .env file (database login, email password)
    // The vendor folder is made by "composer install". It must be uploaded to the server too.
    if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
        http_response_code(500);
        die("Setup problem: the vendor folder is missing. Run composer install and upload the vendor folder.");
    }
    require_once __DIR__ . '/../vendor/autoload.php';
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->safeLoad();

    // All dates and times in the portal use Sri Lanka time
    date_default_timezone_set('Asia/Colombo');

    // This file handles the database connection setup and provides methods for executing queries
    class Database{

        public static $connection;
        // This method sets up the database connection using mysqli
        // It initializes the connection if it does not already exist
        public static function setupConnection(){
            if(!Database::$connection){

                // Read the database settings from .env (see .env.example)
                $hostname = $_ENV['DB_HOST'] ?? "127.0.0.1";
                $username = $_ENV['DB_USER'] ?? "root";
                $password = $_ENV['DB_PASSWORD'] ?? "";
                $database = $_ENV['DB_NAME'] ?? "uep_db";
                $port = $_ENV['DB_PORT'] ?? "3306";
                // Stop mysqli from throwing, so we can show a clear message instead of a blank 500 page
                mysqli_report(MYSQLI_REPORT_OFF);
                Database::$connection = @new mysqli($hostname, $username, $password, $database, (int)$port);
                // Queries still report errors like before
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

                if(!Database::$connection -> connect_error){
                    // Support Sinhala, Tamil and emoji text
                    Database::$connection -> set_charset("utf8mb4");
                    // Use Sri Lanka time in MySQL too, so NOW() matches PHP's date()
                    Database::$connection -> query("SET time_zone = '+05:30'");
                    return true;
                }
                else{
                    http_response_code(500);
                    // Tell what to check, but never show the password
                    die("Can't connect to the database. Check DB_HOST, DB_NAME, DB_USER and DB_PASSWORD in the .env file. (" . Database::$connection -> connect_error . ")");
                }
            }
        }
        // This method executes an insert, update, or delete query
        public static function insertUpdateDelete($query){
            if(!Database::$connection){
                Database::setupConnection();
            }

            Database::$connection -> query($query);
        }
        // This method executes a select query and returns the result
        public static function search($query){
            if(!Database::$connection){
                Database::setupConnection();
            }

            $result = Database::$connection -> query($query);

            return $result;
        }

        // This method runs a query safely using ? placeholders (a prepared statement)
        // $types has one letter for each value: s = text, i = whole number, d = decimal
        // Example: Database::prepared("SELECT * FROM `user` WHERE `email` = ?", "s", [$email]);
        // SELECT queries return the result rows, other queries return the number of changed rows
        public static function prepared($query, $types = "", $values = []){
            if(!Database::$connection){
                Database::setupConnection();
            }

            $statement = Database::$connection -> prepare($query);

            if($types != ""){
                $statement -> bind_param($types, ...$values);
            }

            $statement -> execute();
            $result = $statement -> get_result();

            if($result){
                return $result;
            }
            return $statement -> affected_rows;
        }
    }

?>