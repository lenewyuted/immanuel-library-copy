<?php


function getCategoryRequest(array $request) {
    return [
        'name' => trim($request['name']),
        'description' => trim($request['description']),
        'created_at' => trim($request['created_at']),
        'jenis' => trim($request['jenis'])
    ];
}

function validateCategory(array $request) {
    $errors = [];

    if(empty($request['name'])){
        $errors['name'] = "Nama Kategori Wajib Diisi";
    }

    if(empty($request['description'])){
        $errors['description'] = "Deskripsi Wajib diIsi";
    }

    if(empty($request['jenis'])){
        $errors['jenis'] = "Jenis Wajib diisi";
    }


    return $errors;
}



?>