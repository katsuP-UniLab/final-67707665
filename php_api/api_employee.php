<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");

include 'connect.php';

$action = $_POST['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {
    switch ($action) {
        case 'add':
            $first_name = $_POST['first_name'] ?? '';
            $last_name  = $_POST['last_name'] ?? '';
            $address  = $_POST['address'] ?? '';
            $phone  = $_POST['phone'] ?? '';

            if (empty($first_name) || empty($last_name) || empty($address) || empty($phone)) {
                echo json_encode(["error" => "ข้อมูลไม่ครบถ้วน"]);
                exit;
            }
            $filename = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $filename = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
            }

            $sql = "INSERT INTO employees (first_name, last_name, address, phone, image)
                    VALUES (:first_name, :last_name, :address, :phone, :image)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':image', $filename);

            if ($stmt->execute()) {
                echo json_encode(["message" => "เพิ่มพนักงานสำเร็จ"]);
            } else {
                echo json_encode(["error" => "เพิ่มพนักงานล้มเหลว"]);
            }
            break;
        case 'update':
            $emp_id = $_POST['emp_id'] ?? null;
            $first_name   = $_POST['first_name'] ?? '';
            $last_name    = $_POST['last_name'] ?? '';
            $address    = $_POST['address'] ?? '';
            $phone    = $_POST['phone'] ?? '';

            if (empty($emp_id) || empty($first_name) || empty($last_name) || empty($address)) {
                echo json_encode(["error" => "ข้อมูลไม่ครบถ้วน"]);
                exit;
            }
            $imageSQL = "";
            $filename = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $filename = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
                $imageSQL = ", image = :image";
            }
            $sql = "UPDATE employees SET 
                        first_name = :first_name,
                        last_name = :last_name,
                        address = :address,
                        phone = :phone
                        $imageSQL
                    WHERE emp_id = :emp_id";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':emp_id', $emp_id);

            if ($filename) {
                $stmt->bindParam(':image', $filename);
            }

            if ($stmt->execute()) {
                echo json_encode(["message" => "แก้ไขพนักงานสำเร็จ"]);
            } else {
                echo json_encode(["error" => "แก้ไขพนักงานล้มเหลว"]);
            }
            break;
        case 'delete':
            $emp_id = $_POST['emp_id'] ?? null;
            if (empty($emp_id)) {
                echo json_encode(["error" => "รหัสพนักงานไม่ถูกต้อง"]);
                exit;
            }

            $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = :emp_id");
            $stmt->bindParam(':emp_id', $emp_id);

            if ($stmt->execute()) {
                echo json_encode(["message" => "ลบพนักงานสำเร็จ"]);
            } else {
                echo json_encode(["error" => "ลบพนักงานล้มเหลว"]);
            }
            break;

        default:
            echo json_encode(["error" => "Action ไม่ถูกต้อง"]);
            break;
    }
} else {
    $stmt = $conn->prepare("SELECT * FROM employees ORDER BY emp_id ASC");
    if ($stmt->execute()) {
        $employee = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $employee]);
    } else {
        echo json_encode(["success" => false, "data" => []]);
    }
}