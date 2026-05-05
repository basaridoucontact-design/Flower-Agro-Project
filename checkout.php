<?php
$cart_data = isset($_POST['cart_data']) ? json_decode($_POST['cart_data'], true) : [];
$total = 0;
foreach ($cart_data as $item) { $total += $item['price']; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser la commande | Flower & Agro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .input-focus:focus { border-color: #10b981; ring: 2px; ring-color: #10b981; outline: none; }
    </style>
</head>
<body class="py-10">

<div class="container mx-auto px-4 max-w-5xl">
    <div class="flex items-center gap-4 mb-10">
        <a href="index.php" class="p-2 bg-white rounded-full shadow-sm hover:bg-gray-50 transition">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-3xl font-extrabold text-gray-900">Finaliser ma commande</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-7 space-y-6">
            <form id="checkout-form" action="confirm_order.php" method="POST" class="space-y-6">
                <input type="hidden" name="cart_json" value='<?php echo json_encode($cart_data); ?>'>
                <input type="hidden" name="total_amount" value="<?php echo $total; ?>">

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-sm">1</span>
                        Informations Personnelles
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-600">Nom Complet</label>
                            <input type="text" name="full_name" required placeholder="Ex: Ahmed Benali" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl input-focus">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-600">Numéro de Téléphone</label>
                            <input type="tel" name="phone" required placeholder="06XXXXXXXX" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl input-focus">
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-sm">2</span>
                        Adresse de Livraison
                    </h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-600">Wilaya</label>
                                <select name="wilaya" required class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl input-focus">
                                    <option value="">Sélectionner</option>
                                    <option value="05">05 - Batna</option>
                                    <option value="16">16 - Alger</option>
                                    <option value="31">31 - Oran</option>
                                    <option value="19">19 - Sétif</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-600">Commune</label>
                                <input type="text" name="commune" required placeholder="Votre commune" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl input-focus">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-600">Adresse Exacte</label>
                            <textarea name="address" rows="2" required placeholder="Cité, numéro de rue, appartement..." class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl input-focus"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-sm">3</span>
                        Mode de Paiement
                    </h2>
                    <div class="grid grid-cols-1 gap-4">
                        <label class="relative flex items-center p-4 border-2 border-green-600 bg-green-50 rounded-2xl cursor-pointer">
                            <input type="radio" name="payment_method" value="edahabia" checked class="w-5 h-5 text-green-600">
                            <div class="ml-4 flex items-center justify-between w-full">
                                <div>
                                    <p class="font-bold text-gray-900">Carte Edahabia / CIB</p>
                                    <p class="text-xs text-gray-500 italic">Paiement sécurisé en ligne</p>
                                </div>
                                <img src="edahabia.png" class="h-8" alt="Edahabia">
                            </div>
                        </label>
                        
                        <label class="relative flex items-center p-4 border-2 border-gray-100 bg-white rounded-2xl cursor-not-allowed opacity-50">
                            <input type="radio" disabled class="w-5 h-5">
                            <div class="ml-4">
                                <p class="font-bold text-gray-400">Paiement à la livraison</p>
                                <p class="text-xs text-gray-400 italic">Bientôt disponible</p>
                            </div>
                        </label>
                    </div>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 sticky top-10">
                <h2 class="text-xl font-bold mb-6">Résumé de la commande</h2>
                
                <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2">
                    <?php if(empty($cart_data)): ?>
                        <p class="text-gray-400 text-center py-4 italic">Votre panier est vide</p>
                    <?php else: ?>
                        <?php foreach($cart_data as $item): ?>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-xl">🪴</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800"><?php echo $item['name']; ?></p>
                                    <p class="text-xs text-gray-400">Quantité: 1</p>
                                </div>
                            </div>
                            <p class="text-sm font-bold text-gray-900"><?php echo $item['price']; ?> DA</p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="border-t border-dashed pt-6 space-y-3">
                    <div class="flex justify-between text-gray-500">
                        <span>Sous-total</span>
                        <span><?php echo $total; ?> DA</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Frais de livraison</span>
                        <span class="text-green-600 font-bold">Gratuit</span>
                    </div>
                    <div class="flex justify-between text-xl font-black text-gray-900 pt-4 border-t">
                        <span>TOTAL</span>
                        <span><?php echo $total; ?> DA</span>
                    </div>
                </div>

                <button type="submit" form="checkout-form" class="w-full mt-8 bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl font-black text-lg shadow-lg shadow-green-100 transition-all flex items-center justify-center gap-3">
                    CONFIRMER & PAYER
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
                
                <p class="text-center mt-6 text-[10px] text-gray-400 uppercase tracking-widest font-bold">
                    Paiement 100% sécurisé via SATIM / Poste Algérie
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>