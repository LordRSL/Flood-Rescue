<?php
class OperatingBaseModel
{
    public $base_id;
    public $phone;
    public $address_description;

    public function __construct($base_id = '', $phone = '', $address_description = '')
    {
        $this->base_id = $base_id;
        $this->phone = $phone;
        $this->address_description = $address_description;
    }

    public function getAll()
    {
        require('connection_connect.php');
        $sql = "SELECT * FROM operating_base ORDER BY base_id";
        $result = $conn->query($sql);
        $bases = array();
        while ($row = $result->fetch_assoc()) {
            $bases[] = $row;
        }
        require('connection_close.php');
        return $bases;
    }
}
?>
