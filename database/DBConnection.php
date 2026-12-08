<?php
    // Load the settings from the .env file (database login, email password)
    require_once __DIR__ . '/../vendor/autoload.php';
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->safeLoad();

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
                Database::$connection = new mysqli($hostname, $username, $password, $database, $port);

                if(!Database::$connection -> connect_error){
                    return true;
                }
                else{
                    die("Can't Establish the database connection");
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
    }

?>