<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
if ($id > 0) {
    $db->delete("data_barang", "WHERE id_barang = " . $id);
}
header("Location: /Lab11Web/artikel/index");
exit;
