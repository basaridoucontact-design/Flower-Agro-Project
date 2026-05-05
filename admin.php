<?php
include 'db.php';

if(isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $conn->real_escape_string($_POST['price']);
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO products (name, price, image_path) VALUES ('$name', '$price', '$target_file')");
    }
}

if(isset($_GET['delete_order'])) {
    $id = intval($_GET['delete_order']);
    $conn->query("DELETE FROM orders WHERE id=$id");
    header("Location: admin.php");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Flower & Agro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 p-8 font-['Poppins']">

    <div class="max-w-6xl mx-auto space-y-10">
        <section class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-green-600">
            <h2 class="text-xl font-bold mb-4">Ajouter un produit</h2>
            <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="name" placeholder="Nom du produit" required class="border p-2 rounded">
                <input type="number" name="price" placeholder="Prix (DZD)" required class="border p-2 rounded">
                <input type="file" name="image" required class="border p-1 rounded">
                <button type="submit" name="add_product" class="bg-green-600 text-white rounded font-bold hover:bg-green-700 transition">Enregistrer</button>
            </form>
        </section>

        <section class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-blue-600">
            <h2 class="text-xl font-bold mb-4">Commandes reçues</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="p-3">ID</th>
                            <th class="p-3">Client</th>
                            <th class="p-3">Téléphone</th>
                            <th class="p-3">Wilaya</th>
                            <th class="p-3">Produits</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
                        while($o = $orders->fetch_assoc()):
                            $p_data = json_decode($o['products'], true);
                            $p_list = "";
                            if(is_array($p_data)) {
                                foreach($p_data as $item) { $p_list .= '<span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs mr-1">'.$item['name'].'</span>'; }
                            }
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">#<?php echo $o['id']; ?></td>
                            <td class="p-3 font-bold"><?php echo $o['customer_name']; ?></td>
                            <td class="p-3"><?php echo $o['phone']; ?></td>
                            <td class="p-3"><?php echo $o['wilaya']; ?></td>
                            <td class="p-3"><?php echo $p_list; ?></td>
                            <td class="p-3 font-bold"><?php echo $o['total_price']; ?> DZD</td>
                            <td class="p-3"><a href="?delete_order=<?php echo $o['id']; ?>" class="text-red-500 hover:underline">Supprimer</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>