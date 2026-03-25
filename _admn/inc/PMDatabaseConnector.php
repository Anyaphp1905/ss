<?php
/*
PMDatabaseConnector

This class only has one responsible, to connect to MYSQL database and set it context to UTF8.
*/
class PMDatabaseConnector {
    private $databaseConnection;
    
    function __construct($host, $username, $password, $dbname) {
        try {
            $this->databaseConnection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            
            $this->databaseConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            /*$databaseConnection->exec("SET Character_set_results=UTF8");
            $databaseConnection->exec("SET Character_set_client=UTF8");
            $databaseConnection->exec("SET Character_set_cennection=UTF8");
            $databaseConnection->exec("SET Collation_connection=UTF8");
            $databaseConnection->exec("SET Character_database=UTF8");
            $databaseConnection->exec("SET Character_server=UTF8");*/
            $this->databaseConnection->exec("SET NAMES UTF8");
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }
    
    function getDatabaseConnection() {
        return $this->databaseConnection;
    }
}
?>