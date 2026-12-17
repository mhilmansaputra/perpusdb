<?php
require_once "koneksi.php";

$pesan = "";
$editData = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi === "tambah") {
        $judul   = trim($_POST["judul"] ?? "");
        $penulis = trim($_POST["penulis"] ?? "");
        $edisi   = trim($_POST["edisi"] ?? "");
        $stok    = (int) ($_POST["stok"] ?? 0);

        if ($judul !== "" && $penulis !== "" && $edisi !== "" && $stok >= 0) {
            $stmt = mysqli_prepare($conn, "INSERT INTO buku (judul, penulis, edisi, stok) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssi", $judul, $penulis, $edisi, $stok);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?status=ditambah");
            exit;
        }
    } elseif ($aksi === "update") {
        $id    = (int) ($_POST["id"] ?? 0);
        $edisi = trim($_POST["edisi"] ?? "");
        $stok  = (int) ($_POST["stok"] ?? 0);

        if ($id > 0 && $edisi !== "" && $stok >= 0) {
            $stmt = mysqli_prepare($conn, "UPDATE buku SET edisi = ?, stok = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sii", $edisi, $stok, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?status=diupdate");
            exit;
        }
    }
}

if (isset($_GET["hapus"])) {
    $idHapus = (int) $_GET["hapus"];
    if ($idHapus > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM buku WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $idHapus);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: index.php?status=dihapus");
        exit;
    }
}

if (isset($_GET["edit"])) {
    $idEdit = (int) $_GET["edit"];
    if ($idEdit > 0) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $idEdit);
        mysqli_stmt_execute($stmt);
        $resEdit = mysqli_stmt_get_result($stmt);
        $editData = mysqli_fetch_assoc($resEdit);
        mysqli_stmt_close($stmt);
    }
}

$result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - CRUD Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px auto;
            max-width: 900px;
            background-color: #f8fafc;
            color: #1e293b;
        }
        h1, h2 {
            margin-top: 0;
        }
        .card {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 12px;
        }
        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            max-width: 400px;
            padding: 8px;
            border: 1px solid #94a3b8;
            border-radius: 4px;
        }
        button, .btn {
            padding: 7px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
        }
        .btn-warning {
            background: #d97706;
            color: #fff;
        }
        .btn-danger {
            background: #dc2626;
            color: #fff;
        }
        .btn-secondary {
            background: #64748b;
            color: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #e2e8f0;
        }
        .notif {
            padding: 10px 14px;
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            border-radius: 6px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <h1>Sistem Data Buku Perpustakaan</h1>

    <?php if (isset($_GET["status"])): ?>
        <div class="notif">
            <?php
            if ($_GET["status"] === "ditambah") echo "Buku baru berhasil ditambahkan.";
            elseif ($_GET["status"] === "diupdate") echo "Stok / edisi buku berhasil diperbarui.";
            elseif ($_GET["status"] === "dihapus") echo "Data buku berhasil dihapus.";
            ?>
        </div>
    <?php endif; ?>

    <?php if ($editData): ?>
        <div class="card">
            <h2>Update Edisi &amp; Stok Buku</h2>
            <form method="POST" action="index.php">
                <input type="hidden" name="aksi" value="update">
                <input type="hidden" name="id" value="<?= (int) $editData["id"] ?>">

                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" value="<?= htmlspecialchars($editData["judul"]) ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="edisi">Edisi Buku</label>
                    <input type="text" id="edisi" name="edisi" value="<?= htmlspecialchars($editData["edisi"]) ?>" required>
                </div>

                <div class="form-group">
                    <label for="stok">Jumlah Stok</label>
                    <input type="number" id="stok" name="stok" min="0" value="<?= (int) $editData["stok"] ?>" required>
                </div>

                <button type="submit" class="btn-warning">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h2>Tambah Buku Baru</h2>
            <form method="POST" action="index.php">
                <input type="hidden" name="aksi" value="tambah">

                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" required>
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" required>
                </div>

                <div class="form-group">
                    <label for="edisi">Edisi Buku</label>
                    <input type="text" id="edisi" name="edisi" placeholder="Contoh: Edisi 1" required>
                </div>

                <div class="form-group">
                    <label for="stok">Jumlah Stok</label>
                    <input type="number" id="stok" name="stok" min="0" value="1" required>
                </div>

                <button type="submit" class="btn-primary">Tambah Buku</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Daftar Buku</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Edisi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row["judul"]) ?></td>
                            <td><?= htmlspecialchars($row["penulis"]) ?></td>
                            <td><?= htmlspecialchars($row["edisi"]) ?></td>
                            <td><?= (int) $row["stok"] ?></td>
                            <td>
                                <a href="index.php?edit=<?= (int) $row["id"] ?>" class="btn btn-warning">Edit Stok/Edisi</a>
                                <a href="index.php?hapus=<?= (int) $row["id"] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>