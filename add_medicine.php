<?php
include "config.php";
checkLogin();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry_date = $_POST['expiry_date'];
    $supplier = $_POST['supplier'];
    
    $sql = "INSERT INTO medicines (name, description, category, quantity, price, expiry_date, supplier) 
            VALUES ('$name', '$description', '$category', $quantity, $price, '$expiry_date', '$supplier')";
    
    if(mysqli_query($conn, $sql)){
        header("Location: medicines.php?message=تم إضافة الدواء بنجاح");
        exit();
    } else {
        header("Location: medicines.php?error=حدث خطأ أثناء إضافة الدواء");
        exit();
    }
}
?>