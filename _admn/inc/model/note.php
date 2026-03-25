<?php
require_once("BaseModel.php");

class note extends BaseModel {
    public $song_id;
    public $name;
    public $note;
    public $lyrics;
    public $status;
}
?>