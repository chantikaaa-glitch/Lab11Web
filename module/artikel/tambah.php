<?php
$db = new Database();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = [
        "nama" => trim($_POST["nama"] ?? ""),
        "kategori" => trim($_POST["kategori"] ?? ""),
        "harga_beli" => (int) ($_POST["harga_beli"] ?? 0),
        "harga_jual" => (int) ($_POST["harga_jual"] ?? 0),
        "stok" => (int) ($_POST["stok"] ?? 0)
    ];
    if ($db->insert("data_barang", $data)) {
        header("Location: /Lab11Web/artikel/index");
        exit;
    }
}
?>
<h2>Tambah Data Barang</h2>
<?php
$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Barang");
$form->addField("kategori", "Kategori");
$form->addField("harga_beli", "Harga Beli", "number");
$form->addField("harga_jual", "Harga Jual", "number");
$form->addField("stok", "Stok", "number");
$form->displayForm();
?>
