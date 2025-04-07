<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VillaInventoryAdjustmentModel extends MY_Model {
  public $tablename = 'villa_inventory_adjustment';
  public $field = [
    "voucher_no",
    "date_transaction",
    "villa_code",
    "villa_name",
    "notes",
    "status",
  ];

  public function pushLog($inserted_id) {
    $query = $this->query(
      "INSERT INTO inventory_log
      SELECT
        NULL AS id,
        v.id AS branch_id,
        h.date_transaction AS 'date',
        p.code AS product_code,
        p.name AS product_name,
        p.unit AS unit,
        p.`type` AS 'description',
        COALESCE(d.qty, 0) - COALESCE(l.qty, 0) AS qty,
        'inventory_adjustment' AS ref_table,
        h.id AS ref_id,
        CURRENT_TIMESTAMP AS date_inserted,
        CURRENT_TIMESTAMP AS date_last_updated,
        NULL AS pic
      FROM villa_inventory_adjustment h
      JOIN villa_inventory_adjustment_detail d ON h.id = d.parent_id
      JOIN villa v ON v.code = h.villa_code
      LEFT JOIN merchant_product p ON p.code = d.product_code
      JOIN (
        SELECT
          product_code,
          SUM(qty) AS qty
        FROM inventory_log
        GROUP BY product_code
      ) l ON l.product_code = d.product_code
      WHERE h.id = :inserted_id"
    , 
    [
      ":inserted_id" => $inserted_id
    ]);

    return $query;
  }

}

/* End of file VillaModel.php */