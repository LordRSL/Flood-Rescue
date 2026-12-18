<?php
/** อ่านอย่างเดียว: ใช้เป็นตัวเลือก dropdown ฐานปฏิบัติการ */
class OperatingBaseModel extends Model {
    protected string $table = 'operating_base';
    protected string $pk = 'base_id';
 
    public function options(): array {
        $rows = $this->q("SELECT base_id, address_description FROM operating_base ORDER BY base_id")->fetchAll();
        foreach ($rows as &$r) {
            $r['label'] = 'ฐาน ' . $r['base_id'] . ' – ' . mb_strimwidth((string)$r['address_description'], 0, 48, '…');
        }
        return $rows;
    }
}

