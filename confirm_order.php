<?php
$full_name = $_POST['full_name'] ?? 'Client';
$phone = $_POST['phone'] ?? '';
$wilaya = $_POST['wilaya'] ?? '';
$commune = $_POST['commune'] ?? '';
$address = $_POST['address'] ?? '';
$total = $_POST['total_amount'] ?? 0;
$cart_json = $_POST['cart_json'] ?? '[]';
$cart_data = json_decode($cart_json, true);
$order_id = "FA-" . strtoupper(substr(md5(time()), 0, 8));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Commande | Flower & Agro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0fdf4; }
        .success-card { background: white; border-radius: 3rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="max-w-2xl w-full success-card p-8 md:p-12 border border-green-100">
    <div class="text-center mb-10">
        <div class="w-20 h-20 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-200">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-3xl font-black text-gray-900 mb-2">Merci pour votre confiance !</h1>
        <p class="text-gray-500 font-medium">Votre commande <span class="text-green-600 font-bold">#<?php echo $order_id; ?></span> a été enregistrée.</p>
    </div>

    <div class="space-y-8">
        <div>
            <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4">Détails de la livraison</h3>
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                <p class="text-gray-900 font-bold text-lg mb-1"><?php echo htmlspecialchars($full_name); ?></p>
                <p class="text-gray-600 font-medium"><?php echo htmlspecialchars($phone); ?></p>
                <p class="text-gray-600 text-sm mt-2"><?php echo htmlspecialchars($address); ?>, <?php echo htmlspecialchars($commune); ?> - Wilaya <?php echo htmlspecialchars($wilaya); ?></p>
            </div>
        </div>

        <div>
            <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4">Résumé des produits</h3>
            <div class="space-y-4">
                <?php foreach($cart_data as $item): ?>
                <div class="flex justify-between items-center pb-4 border-b border-gray-50">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">🪴</div>
                        <span class="font-bold text-gray-800"><?php echo htmlspecialchars($item['name']); ?></span>
                    </div>
                    <span class="font-black text-gray-900"><?php echo number_format($item['price'], 2); ?> DA</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="pt-6 border-t-4 border-double border-gray-100">
            <div class="flex justify-between items-center">
                <span class="text-xl font-bold text-gray-900">Total payé</span>
                <span class="text-3xl font-black text-green-600"><?php echo number_format($total, 2); ?> DA</span>
            </div>
            <div class="mt-4 flex items-center gap-2 justify-center py-2 bg-yellow-50 rounded-xl text-yellow-700 text-xs font-bold">
                <img src="edahabia.png" class="h-4" alt="Edahabia">
                PAIEMENT SÉCURISÉ PAR CARTE CONFIRMÉ
            </div>
        </div>
    </div>

    <div class="mt-12">
        <a href="index.php" class="block w-full text-center bg-gray-900 text-white py-5 rounded-2xl font-black hover:bg-gray-800 transition shadow-xl">
            RETOURNER À LA BOUTIQUE
        </a>
    </div>
</div>

</body>
</html>