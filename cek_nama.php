<?php
// koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "atribut_pkkmb");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];

    // Query pencarian data berdasarkan nama
    $stmt = $koneksi->prepare("SELECT nomor_urut, nama_lengkap FROM data_pesanan WHERE nama_lengkap LIKE ?");
    $param = "%" . $nama . "%";
    $stmt->bind_param("s", $param);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika data ditemukan
    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "status" => "found",
            "nama" => $row["nama_lengkap"],
            "nomor" => $row["nomor_urut"]
        ]);
    } else {
        echo json_encode(["status" => "not_found"]);
    }

    $stmt->close();
}
$koneksi->close();
?>
