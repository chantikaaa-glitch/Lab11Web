<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
$item = $db->get("data_barang", "id_barang = " . $id);

if (!$item) {
    echo "<p>Data tidak ditemukan.</p>";
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = [
        "nama" => trim($_POST["nama"] ?? ""),
        "kategori" => trim($_POST["kategori"] ?? ""),
        "harga_beli" => (int) ($_POST["harga_beli"] ?? 0),
        "harga_jual" => (int) ($_POST["harga_jual"] ?? 0),
        "stok" => (int) ($_POST["stok"] ?? 0)
    ];
    if ($db->update("data_barang", $data, "id_barang = " . $id)) {
        header("Location: /Lab11Web/artikel/index");
        exit;
    }
}
?>
<h2>Ubah Data Barang</h2>
<?php
$form = new Form("", "Update Data");
$form->addField("nama", "Nama Barang", "text", $item["nama"]);
$form->addField("kategori", "Kategori", "text", $item["kategori"]);
$form->addField("harga_beli", "Harga Beli", "number", $item["harga_beli"]);
$form->addField("harga_jual", "Harga Jual", "number", $item["harga_jual"]);
$form->addField("stok", "Stok", "number", $item["stok"]);
$form->displayForm();
?>
