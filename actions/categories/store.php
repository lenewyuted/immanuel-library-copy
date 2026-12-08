<?php
require_once __DIR__ . "/../../middleware/auth.php";
requireRole(['admin']);
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../validations/category-validation.php";

if (isset($_POST['store']) && $_SERVER['REQUEST_METHOD'] === "POST") {
    try {
        $pdo->beginTransaction();
        $request = getCategoryRequest($_POST);
        $errors = validateCategory($request);
        if (count($errors) > 0) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $request;

            header('location: ../../pages/categories/create.php');
            exit;
        }
        $query = "insert into categories (name, description, jenis) 
                 values (:name, :description, :jenis)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'name' => $request['name'],
            'description' => $request['description'],
            'jenis' => $request['jenis'],
        ]);

        $pdo->commit();

        header('location: ../../pages/categories/index.php');
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}
