<?php
    // This file handles the database connection setup and provides methods for executing queries
    class Database{
        
        public static $connection;
        // This method sets up the database connection using mysqli
        // It initializes the connection if it does not already exist
        public static function setupConnection(){
            if(!Database::$connection){

                $hostname = "uep-db-darshanawishwajith494-6a66.c.aivencloud.com";
                $username = "avnadmin";
                $password = "AVNS_LyPs9tzYZqZo_4o4o1x";
                $database = "uep_db";
                $port = "11251";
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