<?php
/*
BaseModel

All model should extends from this class.

id -> Primary key
order_index -> Order that represent in CMS
created_at -> Date and time that data has create
updated_at -> Date and time that data has update

*/
class BaseModel {
    public $id;
    public $order_index;
    public $created_at;
    public $updated_at;
}
?>