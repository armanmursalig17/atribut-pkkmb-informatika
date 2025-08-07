<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_statuses'])) {
    $koneksi = new mysqli("localhost", "root", "", "atribut_pkkmb");

    // Cek koneksi
    if ($koneksi->connect_error) {
        echo 'error';
        exit;
    }

    $ids = $_POST['ids'] ?? [];

    $updated = 0;
    foreach ($ids as $id) {
        $id = intval($id); // sanitasi
        if ($koneksi->query("UPDATE data_pesanan SET status=1 WHERE nomor_urut='$id'")) {
            $updated++;
        }
    }

    echo $updated > 0 ? 'success' : 'error';
    exit;
}
?>
