<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Input Produk</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: #f7faff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .wrapper {
        display: flex;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        overflow: hidden;
        width: 900px;
        max-width: 95%;
    }

    .left {
        background: #f0f5ff;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 40px;
    }

    .left img {
        width: 220px;
        margin-bottom: 20px;
    }

    .left h2 {
        font-weight: 600;
        color: #222;
    }

    .left p {
        color: #666;
    }

    .right {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    form {
        width: 100%;
    }

    label {
        font-weight: 500;
        color: #333;
        margin-bottom: 5px;
        display: block;
    }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input-group input, .input-group select {
        width: 100%;
        padding: 12px 45px 12px 15px;
        border: 1.5px solid #e2e6f3;
        border-radius: 10px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: all 0.3s ease;
        background: #f9fbff;
    }

    .input-group input:focus, .input-group select:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 6px rgba(59,130,246,0.3);
    }

    .input-group i {
        position: absolute;
        right: 15px;
        top: 12px;
        color: #999;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #3b82f6;
        border: none;
        border-radius: 10px;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    button:hover {
        background: #2563eb;
    }

    .footer {
        text-align: center;
        font-size: 13px;
        color: #666;
        margin-top: 15px;
    }

    .footer a {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .wrapper {
            flex-direction: column;
            width: 90%;
        }
        .left {
            display: none;
        }
        .right {
            padding: 30px;
        }
    }
</style>
</head>
<body>

<div class="wrapper">
    <div class="left">
        <img src="https://cdn-icons-png.flaticon.com/512/3063/3063828.png" alt="Ilustrasi Produk">
        <h2>Selamat Datang Kembali!</h2>
    </div>

    <div class="right">
        <form action="/kirim-produk" method="POST">
            @csrf
            <div class="input-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" placeholder="Masukkan nama produk" required>
                <i class="fa fa-tag"></i>
            </div>

            <div class="input-group">
                <label>Harga Produk (Rp)</label>
                <input type="number" name="harga" placeholder="Contoh: 25000" required>
                <i class="fa fa-money-bill-wave"></i>
            </div>

            <div class="input-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Elektronik">Elektronik</option>
                </select>
                <i class="fa fa-list"></i>
            </div>

            <button type="submit">Kirim Produk</button>
        </form>
    </div>
</div>

<!-- Font Awesome Icon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>
