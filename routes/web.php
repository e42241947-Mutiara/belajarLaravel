<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return "Hello World";
});

Route::get('/user', function() {
    return "Hello User";
});

Route::get('/form-produk', function() {
    return view('form-produk');
});

Route::post('/kirim-produk', function (Request $request) {
    $nama = $request->input('nama');
    $harga = number_format($request->input('harga'), 0, ',', '.');
    $kategori = $request->input('kategori');

    return <<<HTML
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Produk Berhasil Dikirim</title>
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
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .card {
                background: #fff;
                padding: 40px 50px;
                border-radius: 20px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 450px;
                animation: fadeIn 0.8s ease;
            }
            .success-icon {
                font-size: 65px;
                color: #3b82f6;
                margin-bottom: 20px;
                animation: bounce 1.2s infinite alternate;
            }
            h2 {
                color: #222;
                font-weight: 600;
                margin-bottom: 10px;
            }
            .info {
                font-size: 16px;
                color: #555;
                margin-bottom: 30px;
                line-height: 1.6;
            }
            b {
                color: #3b82f6;
            }
            .btn {
                display: inline-block;
                padding: 12px 25px;
                background: #3b82f6;
                color: #fff;
                border: none;
                border-radius: 10px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn:hover {
                background: #2563eb;
                transform: scale(1.05);
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes bounce {
                from { transform: translateY(0); }
                to { transform: translateY(-6px); }
            }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="success-icon">🎉</div>
            <h2>Produk Berhasil Dikirim!</h2>
            <p class="info">
                Produk bernama <b>$nama</b> dengan harga <b>Rp$harga</b><br>
                termasuk kategori <b>$kategori</b>.
            </p>
            <a href="/" class="btn">Kembali ke Form</a>
        </div>
    </body>
    </html>
    HTML;
});



Route::get('/produk/edit', function () {
    return view('edit-produk');
});

Route::put('/produk/update', function (Request $request) {
    $namaBaru = $request->input('nama');
    $hargaBaru = number_format($request->input('harga'), 0, ',', '.');
    $kategoriBaru = $request->input('kategori');

    return <<<HTML
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Produk Diperbarui</title>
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
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .card {
                background: #fff;
                padding: 40px 50px;
                border-radius: 20px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 480px;
                animation: fadeIn 0.8s ease;
            }
            .success-icon {
                font-size: 60px;
                color: #3b82f6;
                margin-bottom: 20px;
                animation: bounce 1s infinite alternate;
            }
            h2 {
                color: #222;
                margin-bottom: 15px;
            }
            .info {
                font-size: 16px;
                color: #555;
                line-height: 1.6;
                margin-bottom: 25px;
            }
            b {
                color: #3b82f6;
            }
            .btn {
                display: inline-block;
                padding: 12px 25px;
                background: #3b82f6;
                color: #fff;
                border: none;
                border-radius: 10px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn:hover {
                background: #2563eb;
                transform: scale(1.05);
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes bounce {
                from { transform: translateY(0); }
                to { transform: translateY(-5px); }
            }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="success-icon">🛠️</div>
            <h2>Data Produk Berhasil Diperbarui!</h2>
            <p class="info">
                <b>Nama:</b> $namaBaru <br>
                <b>Harga:</b> Rp$hargaBaru <br>
                <b>Kategori:</b> $kategoriBaru
            </p>
            <a href="/produk/edit" class="btn">Kembali ke Daftar Produk</a>
        </div>
    </body>
    </html>
    HTML;
});

Route::get('/produk/edit-harga', function () {
    return view('edit-harga');
});

Route::patch('/produk/update-harga', function (Request $request) {
    $hargaBaru = number_format($request->input('harga'), 0, ',', '.');

    return <<<HTML
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Harga Produk Diperbarui</title>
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
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .card {
                background: #fff;
                padding: 40px 50px;
                border-radius: 20px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 480px;
                animation: fadeIn 0.8s ease;
            }
            .success-icon {
                font-size: 60px;
                color: #3b82f6;
                margin-bottom: 20px;
                animation: bounce 1s infinite alternate;
            }
            h2 {
                color: #222;
                margin-bottom: 15px;
            }
            .info {
                font-size: 16px;
                color: #555;
                line-height: 1.6;
                margin-bottom: 25px;
            }
            b {
                color: #3b82f6;
            }
            .btn {
                display: inline-block;
                padding: 12px 25px;
                background: #3b82f6;
                color: #fff;
                border: none;
                border-radius: 10px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn:hover {
                background: #2563eb;
                transform: scale(1.05);
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes bounce {
                from { transform: translateY(0); }
                to { transform: translateY(-5px); }
            }
        </style>
    </head>
    <body>
        <div class="card">
            <div class="success-icon">💰</div>
            <h2>Harga Produk Diperbarui!</h2>
            <p class="info">
                Harga produk berhasil diperbarui menjadi <b>Rp$hargaBaru</b><br>
                (tanpa mengubah data lain).
            </p>
            <a href="/produk/edit-harga" class="btn">Kembali ke Form</a>
        </div>
    </body>
    </html>
    HTML;
});