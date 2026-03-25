<?php
/*
PMDatabaseOperation

This class support CRUD Operation (Create, Read, Update, Delete) for MYSQL and can process all of PHP class with correspond name between 
class name - table name and class property - table field. This class need PMDatabaseConnector as the connector to MYSQL database.
*/
require_once('PMDatabaseConnector.php');

class PMDatabaseOperation {
    private $db;
    
    function __construct($db) {
        $this->db = $db;
    }
    
    protected function getKeyArray($keyArray, $ignoredKeyArray = array()) {        
        $array = array();
        
        //foreach(array_keys($keyArray) as &$key) {
			foreach($keyArray as $key => $value) {
            $ignored = false;
            foreach($ignoredKeyArray as &$ignoredKey) {
                if ($key === $ignoredKey) {
                    $ignored = true;
                    break;
                }
            }
            
            if ($ignored) continue;
            
            array_push($array, $key);
        }
        
        return $array;
    }
    
    protected function getPropertyArray($object, $ignoredKeyArray = array()) {  
        $objectAsArray = (array)$object;
        
        $array = array();
        
     // foreach(array_keys((array)$object) as &$key) {
	      foreach($object as $key=>$value) {
            $ignored = false;
            foreach($ignoredKeyArray as &$ignoredKey) {
                if ($key === $ignoredKey) {
                    $ignored = true;
                    break;
                }
            }
            
            if ($ignored) continue;
            
            $array[$key] = $objectAsArray[$key];
        }
        
        return $array;
    }
    
    protected function getKeyString($keyArray, $separator, $prefix, $ignoredKeyArray = array()) {
        $str = "";
        
        $array = $this->getKeyArray($keyArray, $ignoredKeyArray);
        
        foreach($array as &$key) {
            if ($str === "") {
                $str .= $prefix . $key;
            } else {
                $str .= $separator . $prefix . $key;
            }
        }
        
        return $str;
    }
    
    function create($object, $ignoredKeyArray = array()) {
        try {
            $connection = $this->db->getDatabaseConnection();
            
            $query = "INSERT INTO " . get_class($object) . " (" . $this->getKeyString(get_object_vars($object), ", ", "", $ignoredKeyArray) . ") value (" . $this->getKeyString(get_object_vars($object), ", ", ":", $ignoredKeyArray) . ")";
            $stmt = $connection->prepare($query);
            $stmt->execute($this->getPropertyArray($object, $ignoredKeyArray));
            
            return $connection->lastInsertId();
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }
    
    function read($table, $where = "", $order = "", $limit = "", $offset = "") {
        try {
            $connection = $this->db->getDatabaseConnection();
            
           $query = "SELECT * FROM " . $table;
            if ($where != "") $query .= " WHERE " . $where;
            if ($order != "") $query .= " ORDER BY " . $order;
            if ($limit != "") $query .= " LIMIT " . $limit;
            if ($offset != "") $query .= " OFFSET " . $offset;
            

            $stmt = $connection->prepare($query);
            $stmt->execute();
            $result = $stmt->fetchALL(PDO::FETCH_CLASS, $table);
            
            return $result;
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }
    
    function update($object, $ignoredKeyArray = array()) {
        try {
            $connection = $this->db->getDatabaseConnection();
            
            $set = "";
            $array = $this->getKeyArray(get_object_vars($object), $ignoredKeyArray);
            
            foreach($array as &$key) {
                if ($set === "") {
                    $set .= $key . "=:" . $key;
                } else {
                    $set .= ", " . $key . "=:" . $key;
                }
            }
            
            $query = "UPDATE " . get_class($object) . " SET " . $set . " WHERE id=" . $object->id;
            $stmt = $connection->prepare($query);
            $stmt->execute($this->getPropertyArray($object, $ignoredKeyArray));
            
            return $object->id;
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }
    
    function delete($object) {
        try {
            $connection = $this->db->getDatabaseConnection();
            
            $query = "DELETE FROM " . get_class($object) . " WHERE id=" . $object->id;
            $stmt = $connection->prepare($query);
            $stmt->execute();
            
            return $object->id;
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }

    function deleteWithCond($object,$cond) {
        try {
            $connection = $this->db->getDatabaseConnection();
            
            $query = "DELETE FROM " . get_class($object) . $cond;
            $stmt = $connection->prepare($query);
            $stmt->execute();
            
            return $object->id;
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }
    
    function exec($exec) {
        return $this->db->getDatabaseConnection()->exec($exec);
    }
    
    function query($query) {
        
       return $this->db->getDatabaseConnection()->query($query)->fetchALL(PDO::FETCH_ASSOC);
    }

    function query2($query) {
        
        return $this->db->getDatabaseConnection()->query($query);
     }
}
?>