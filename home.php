<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan PKKMB</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        #searchBox {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .logout-btn {
            padding: 8px 16px;
            background-color: #c0392b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .top-actions {
            margin-bottom: 15px;
            text-align: right;
        }
        .save-btn {
            padding: 8px 16px;
            background-color: green;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        th {
            background-color: navy;
            color: white;
        }
        .nama {
            font-weight: bold;
        }
        .status-text {
            color: green;
            font-weight: bold;
        }
    </style>
    <script>
        // Cek apakah user sudah login
        if (localStorage.getItem("loggedIn") !== "true") {
            alert("Akses ditolak. Silakan login terlebih dahulu.");
            window.location.href = "index.html";
        }
    </script>
</head>
<body>

<!-- Bagian atas halaman -->
<div class="top-header">
    <h2>Data Pesanan Atribut PKKMB Teknik Informatika 2025</h2>
    <button class="logout-btn" onclick="logout()">Logout</button>
</div>

<input type="text" id="searchBox" placeholder="Cari berdasarkan nama...">

<div class="top-actions">
    <button class="save-btn" id="simpanSemua">Simpan</button>
</div>

<table id="dataTable">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Nama Panggilan</th>
            <th>NIM</th>
            <th>Program Studi</th>
            <th>Jenis Pesanan</th>
            <th>Metode Pembayaran</th>
            <th>Bukti TF</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $koneksi = new mysqli("localhost", "root", "", "atribut_pkkmb");
        $sql = "SELECT * FROM data_pesanan";
        $result = $koneksi->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["nomor_urut"] . "</td>";
                echo "<td class='nama'>" . $row["nama_lengkap"] . "</td>";
                echo "<td>" . $row["nama_panggilan"] . "</td>";
                echo "<td>" . $row["nim"] . "</td>";
                echo "<td>" . $row["program_studi"] . "</td>";
                echo "<td>" . $row["jenis_pesanan"] . "</td>";
                echo "<td>" . $row["metode_pembayaran"] . "</td>";
                if (!empty($row["bukti_tf"])) {
                    echo "<td><a href='" . $row["bukti_tf"] . "' target='_blank'>Lihat</a></td>";
                } else {
                    echo "<td></td>";
                }

                if ($row["status"] == 1) {
                    echo "<td class='status-text'>Sudah Diambil</td>";
                } else {
                    echo "<td><input type='checkbox' class='status-check' data-id='" . $row["nomor_urut"] . "'></td>";
                }
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Belum ada data.</td></tr>";
        }
        $koneksi->close();
        ?>
    </tbody>
</table>

<script>
    function logout() {
        localStorage.removeItem("loggedIn");
        window.location.href = "index.html";
    }

    // Pencarian nama
    document.getElementById('searchBox').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#dataTable tbody tr');
        rows.forEach(row => {
            const nama = row.querySelector('.nama').textContent.toLowerCase();
            row.style.display = nama.includes(keyword) ? '' : 'none';
        });
    });

    // Klik tombol simpan
    document.getElementById('simpanSemua').addEventListener('click', function () {
        const checkedBoxes = document.querySelectorAll('.status-check:checked');
        if (checkedBoxes.length === 0) {
            alert("Tidak ada yang dicentang.");
            return;
        }

        const konfirmasi = confirm("Apakah kamu yakin ingin menyimpan status sebagai 'Sudah Diambil' untuk data yang dicentang?");
        if (!konfirmasi) return;

        const ids = Array.from(checkedBoxes).map(cb => cb.getAttribute('data-id'));

        const formData = new FormData();
        formData.append('update_statuses', '1');
        ids.forEach(id => formData.append('ids[]', id));

        fetch('update_status.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(res => {
            if (res === 'success') {
                checkedBoxes.forEach(cb => {
                    const cell = cb.closest('td');
                    cell.innerHTML = "<span class='status-text'>Sudah Diambil</span>";
                });
            } else {
                alert('Gagal menyimpan status.');
            }
        })
        .catch(() => {
            alert('Terjadi kesalahan saat menyimpan.');
        });
    });
</script>

</body>
</html>
