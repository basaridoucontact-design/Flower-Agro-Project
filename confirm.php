<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $conn->real_escape_string($_POST['nom']);
    $tel = $conn->real_escape_string($_POST['tel']);
    $wilaya = $conn->real_escape_string($_POST['wilaya']);
    $total = $conn->real_escape_string($_POST['total_price']);
    $products = $conn->real_escape_string($_POST['products_list']);

    $sql = "INSERT INTO orders (customer_name, phone, wilaya, total_price, products) 
            VALUES ('$nom', '$tel', '$wilaya', '$total', '$products')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Commande réussie !'); window.location='index.php';</script>";
    } else {
        echo "Erreur: " . $conn->error;
    }
}
?>