<?php
// function untuk membaca data
function readData()
{
    // nama file untuk menyimpan data
    $file = "inventory.json";

    // cek apakah file sudah ada atau belum
    if (!file_exists($file)) {
        // jika file belum ada, buat file baru dengan array kosong
        file_put_contents($file, json_encode([]));
    }
    // membaca data dari ineventory.json disimpan ke variable $data
    $data = file_get_contents($file);
    // mengembalikan nilai berbentuk array dari object
    return json_decode($data, true);
}
// function untuk menyimpan data
function saveData($data)
{
    //menyimpan isi array ke inventory.json
    file_put_contents("inventory.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// menampung error validasi input
$errors = [];

// variabel untuk menampung data yang sedang diedit
$editData = null;

// membaca semua data
$data = readData();

// Cek apakah ada parameter edit di URL
if (isset($_GET["edit"])) {
    $editId = $_GET["edit"];

    // mencari data yang id nya sama dengan editId
    foreach ($data as $item) {
        if ($item["id"] == $editId) {
            $editData = $item;
            break;
        }
    }
}


// mencek apakah tombol tambah sudah ditekan
if (isset($_POST['tambah'])) {
    // ambil semua nilai di dalam input
    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];

    // validasi input nama perangkat
    if ($nama == "") {
        $errors[] = "Nama perangkat wajib diisi.";
    }
    // validasi input untuk url foto
    if ($foto == "") {
        $errors[] = "Link gambar wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "format url tidak valid.";
    } else {
        // validasi ekstensi file gambar
        $allowedExtensions = ["jpg"];
        // Mengambil ekstensi file dari URL
        $ext = strtolower(pathinfo(parse_url($foto, PHP_URL_PATH), PATHINFO_EXTENSION));

        // mencek apakah ekstensi file termasuk dalam daftar ekstensi yang diizinkan
        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg.";
        }
    }
    // jika tidak ada error, maka data akan disimpan
    if (empty($errors)) {

        // panggil function readData
        $data = readData();

        // menambahkan data baru ke dalam array $data
        $data[] = [
            "id" => time(), // membuat id berdasarkan waktu
            "nama" => $nama, // menyimpan nama obat yang diambil
            "foto" => $foto,
            "kategori" => $kategori
        ];
        // simpan data
        saveData($data);
        header("Location: index.php");
        exit();
    }
}

// cek apakah tombol update ditekan
if (isset($_POST["update"])) {
    //mengambil semua inputan
    $id = $_POST["id"];
    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];

    // validasi nama
    if ($nama == "") {
        $errors[] = "Nama perangkat wajib diisi.";
    }

    // validasi foto
    if ($foto == "") {
        $errors[] = "URL foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        $allowedExtensions = ["jpg"];
        $ext = strtolower(
            pathinfo(
                parse_url($foto, PHP_URL_PATH),
                PATHINFO_EXTENSION
            )
        );

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg";
        }
    }

    // jika data tidak ada error, maka akan di simpan
    if (empty($errors)) {
        // membaca data utnuk di tampilkan di halaman
        $data = readData();

        // update data berdasarkan id
        foreach ($data as $key => $item) {
            if ($item["id"] == $id) {
                $data[$key]["nama"] = $nama;
                $data[$key]["foto"] = $foto;
                $data[$key]["kategori"] = $kategori;
            }
        }
    // untuk menyimpan data 
        saveData($data);
        header("Location: index.php");
        exit;
    } else {
        // kalau error, tampilkan lagi data edit di form
        $editData = [
            "id" => $id,
            "nama" => $nama,
            "foto" => $foto,
            "kategori" => $kategori,
        ];
    }
}

// Cek apakah ada parameter hapus di URL
if (isset($_GET['hapus'])) {

    // mengammbil id dari parameter hapus
    $id = $_GET['hapus'];

    // memanggil semua data dari inventory.json
    $data = readData();

    //filter data: ambil semua data kecuali id nya sama dengan id yng di hapus
    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });

    // menyimpan data yang sudah di filter dan kembali ke halamab index.php
    saveData(array_values($data));
    header("Location: index.php");
    exit;
}
// membaca data untuk di tampilkan di halaman
$data = readData();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>invnetory manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container py-5">
        <h1 class="mb-4 text-center">Lab Inventory Manger</h1>

        <div class="card mb-4">
            <div class="card-body">

                <!-- Menampilkan pesan validasi error -->
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <!-- menampilkan error satu persatu -->
                            <?php foreach ($errors as $error) : ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="" method="post">

                    <!-- menyimpan id saat edit -->
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData["id"] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama obat(paracetamol)"
                            value="<?= $editData ? $editData["nama"] : "" ?> ">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="foto" class="form-control" placeholder="Link gambar .jpg"
                            value="<?= $editData ? $editData["foto"] : "" ?>">
                    </div>
                    <div class="row">
                        <select name="kategori" id="kategori" class="form-select">
                            <option value="tablet" <?= $editData && $editData["kategori"] == "tablet" ? "selected" : "" ?>>Tablet</option>
                            <option value="sirup" <?= $editData && $editData["kategori"] == "sirup" ? "selected" : "" ?>>Sirup</option>
                            <option value="vitamin" <?= $editData && $editData["kategori"] == "vitamin" ? "selected" : "" ?>>Vitamin</option>
                            <option value="alat_kesehatan" <?= $editData && $editData["kategori"] == "alat_kesehatan" ? "selected" : "" ?>>Alat kesehatan</option>
                        </select>
                    </div>

                    <?php if ($editData): ?>
                        <button type="submit" name="update" class="btn btn-md btn-warning mt-3">Update data</button>
                        <a href="index.php" class="btn btn-md btn-secondary mt-3">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn btn-md btn-success mt-3">Simpan data</button>
                    <?php endif; ?>
                </form>


            </div>

        </div>
    </div>

    <div class="container mb-4">
        <button class="btn btn-primary filter-btn" data-filter="semua">Semua</button>
        <button class="btn btn-primary filter-btn" data-filter="tablet">Tablet</button>
        <button class="btn btn-primary filter-btn" data-filter="sirup">Sirup</button>
        <button class="btn btn-primary filter-btn" data-filter="vitamin">Vitamin</button>
        <button class="btn btn-primary filter-btn" data-filter="alat_kesehatan">Alat kesehatan</button>

    </div>

    //tombol pencarian
    <div class="container mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Cari nama obat...">
    </div>

    <div class="row">
        <!-- me loop semua data obat -->
        <?php foreach ($data as $item) : ?>
            <!-- kolom card -->
            <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

                <div class="card h-100 shadow-md">
                    <!-- menampilkan gambar jpg yang di di input kan -->
                    <img
                        src="<?= $item["foto"] ?>"
                        style="height: 200px; object-fit: cover;" />

                    <!-- menampilkan nama obat -->
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $item["nama"] ?></h5>
                        <!-- menampilakn kategori berbeda -->
                        <p
                            class="mb-1 btn btn-sm <?= $item["kategori"] === "tablet" ? "btn-warning" : ($item["kategori"] === "vitamin " ? "btn-warning" : "btn-danger") ?>">
                            <?= $item["kategori"] ?>
                        </p><br>

                        <a href="?edit=<?= $item['id'] ?>" class="btn btn-sm btn-warning">
                            Edit
                        </a>


                        <a href="?hapus=<?= $item['id'] ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                            Hapus
                        </a>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

   <script>
    // menyimpan filter kategori yang sedang aktif (default: semua)
    let currentFilter = "semua";

    // menyimpan keyword pencarian (default: kosong)
    let currentSearch = "";

    // fungsi utama untuk menjalankan filter + search
    function applyFilter() {

        // ambil semua card item
        document.querySelectorAll(".card-item").forEach((card) => {

            // ambil kategori dari atribut data-kategori
            let kategori = card.dataset.kategori;

            // ambil nama obat dari judul card lalu ubah ke huruf kecil
            let nama = card.querySelector(".card-title").textContent.toLowerCase();

            // cek apakah kategori sesuai dengan filter
            let cocokKategori = (currentFilter === "semua" || kategori === currentFilter);

            // cek apakah nama mengandung keyword pencarian
            let cocokSearch = nama.includes(currentSearch);

            // jika kedua kondisi terpenuhi, tampilkan card
            if (cocokKategori && cocokSearch) {
                card.style.display = "block";
            } else {
                // jika tidak, sembunyikan card
                card.style.display = "none";
            }

        });
    }

    // ambil semua tombol filter
    document.querySelectorAll(".filter-btn").forEach((button) => {

        // tambahkan event ketika tombol diklik
        button.addEventListener("click", function() {

            // ambil nilai kategori dari data-filter tombol
            currentFilter = this.dataset.filter;

            // jalankan ulang filter
            applyFilter();
        });
    });

    // ambil input search berdasarkan id
    document.getElementById("searchInput").addEventListener("keyup", function() {

        // ambil nilai input lalu ubah ke huruf kecil
        currentSearch = this.value.toLowerCase();

        // jalankan ulang filter
        applyFilter();
    });

</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>