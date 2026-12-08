<?php
require_once __DIR__ . "/../repositories/category-repository.php";
function getCategoryRequest($request) //menerima sebuah parameterrr
{
    return [
        'name' => trim(htmlspecialchars($request['name'])), // membuat inputan pengguna diubah menjadi spesial character dari html 
        'description' => trim(htmlspecialchars($request['description'])),
        'jenis' => trim(htmlspecialchars($request['jenis'])),
    ];
}

function validateCategory($request, $ignoreBookId = 0) //sebuah validasi akan dilewati untuk khusus buku dengan id tertentu. Ketika dikirim $ignoreBookId dgn id 1, maka buku dengan id 1 bs dipakai untuk exclude beberapa aturan  
{
    $errors = [];

    //Validate title : required and max 100 character
    if ($request['name'] === '') {
        $errors['name'] = "Judul buku wajib diisi";
    } elseif (mb_strlen($request['name']) > 100) { //mb_strlen untuk cek panjang karakternya
        $errors['name'] = "Judul buku tidak boleh melebihi 100 karakter";
    }


    //Validate description : required and max 200 character
    if ($request['description'] === '') {
        $errors['description'] = "Deskripsi buku wajib diisi";
    } elseif (mb_strlen($request['description']) > 100) { //mb_strlen untuk cek panjang karakternya
        $errors['description'] = "Deskripsi buku tidak boleh melebihi 200 karakter";
    }


    //Validate jenis : required and max 200 character
    if ($request['jenis'] === '') {
        $errors['jenis'] = "Jenis buku wajib diisi";
    } elseif (mb_strlen($request['jenis']) > 100) { //mb_strlen untuk cek panjang karakternya
        $errors['jenis'] = "Jenis buku tidak boleh melebihi 200 karakter";
    }


    return $errors;
}
