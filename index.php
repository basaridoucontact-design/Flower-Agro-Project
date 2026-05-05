<?php include 'db.php'; ?>
<html lang="fr">
<head>
       <title>Flower & Agro | Algeria</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fbfbfb; scroll-behavior: smooth; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); }
        .btn-gradient { background: linear-gradient(135deg, #059669 0%, #10b981 100%); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-gradient:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3); }
        .product-card { transition: all 0.4s ease; }
        .product-card:hover { transform: translateY(-10px); }
        .product-card:hover img { transform: scale(1.1); }
        @keyframes floating { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
        .floating-icon { animation: floating 3s ease-in-out infinite; }
        .marquee-container { overflow: hidden; white-space: nowrap; background: #000; color: #fff; padding: 10px 0; }
        .marquee-content { display: inline-block; animation: marquee 25s linear infinite; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; }
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
    </style>
</head>
<body class="bg-gray-50">

<div class="marquee-container sticky top-0 z-[100]">
    <div class="marquee-content">
        Mini-Projet Développement Web - Prof. BERKA - Dép. Informatique • Livraison 58 Wilayas • Depuis Batna, la Flamme des Aurès • 
        Mini-Projet Développement Web - Prof. BERKA - Dép. Informatique • Livraison 58 Wilayas • Depuis Batna, la Flamme des Aurès •
    </div>
</div>

<header class="glass sticky top-[40px] z-50 border-b border-gray-100 shadow-sm">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3 group cursor-pointer">
            <div class="w-11 h-11 btn-gradient rounded-2xl flex items-center justify-center text-white font-extrabold text-2xl shadow-lg transition-transform group-hover:rotate-[360deg] duration-700">F</div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tighter">FLOWER<span class="text-green-600">AGRO</span></h1>
        </div>
        
        <nav class="hidden lg:flex gap-10 text-sm font-bold text-gray-500 uppercase tracking-widest">
            <a href="#home" class="hover:text-green-600 transition-colors">Accueil</a>
            <a href="#catalogue" class="hover:text-green-600 transition-colors">Catalogue</a>
            <a href="#about" class="hover:text-green-600 transition-colors">À Propos</a>
        </nav>

        <button onclick="toggleCart()" id="cart-btn" class="group relative p-3.5 bg-white rounded-2xl shadow-sm border border-gray-100 transition-all">
            <span id="cart-count" class="absolute -top-1.5 -right-1.5 bg-green-600 text-white text-[10px] w-6 h-6 flex items-center justify-center rounded-full font-black border-4 border-white shadow-md">0</span>
            <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        </button>
    </div>
</header>

<section id="home" class="container mx-auto px-6 py-24 text-center">
    <div class="relative inline-block">
        <span class="absolute -top-6 -right-6 text-4xl floating-icon">🌱</span>
        <h2 class="text-6xl md:text-8xl font-black text-gray-900 mb-8 tracking-tighter leading-tight">
            L'excellence <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-emerald-400">Verte en Algérie</span>
        </h2>
    </div>
    <div class="flex justify-center items-center gap-6 mt-4">
        <div class="bg-white p-4 rounded-[2rem] shadow-xl border border-gray-50 flex items-center gap-4">
            <img src="edahabia.png" alt="Edahabia" class="h-14">
            <div class="text-left border-l pl-4 border-gray-100">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Paiement Sécurisé</p>
                <p class="text-lg font-extrabold text-gray-800">EDAHABIA / CIB</p>
            </div>
        </div>
    </div>
</section>

<section id="catalogue" class="container mx-auto px-6 py-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
        <?php for ($i = 1; $i <= 8; $i++): ?>
        <div class="product-card group bg-white p-5 rounded-[2.5rem] border border-gray-100 shadow-sm">
            <div class="relative aspect-square rounded-[2rem] overflow-hidden bg-gray-50 mb-6">
                <img src="photo<?php echo $i; ?>.jpg" class="w-full h-full object-cover transition-transform duration-700" onerror="this.src='https://placehold.co/600x600/f3f4f6/374151?text=Produit'">
            </div>
            <div class="px-2">
                <h3 class="font-bold text-gray-800 text-lg mb-1">Produit Naturel #<?php echo $i; ?></h3>
                <div class="flex items-center justify-between mt-4">
                    <span class="text-green-700 font-black text-xl">2500 DZD</span>
                    <button onclick="addToCart('Produit #<?php echo $i; ?>', 2500)" class="w-12 h-12 btn-gradient rounded-2xl flex items-center justify-center text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        <?php endfor; ?>
    </div>
</section>

<div id="cart-modal" class="fixed inset-0 bg-black/60 backdrop-blur-md hidden z-[200] flex justify-end">
    <div id="cart-content" class="bg-white w-full max-w-md h-full p-8 flex flex-col translate-x-full transition-transform duration-500">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-black text-gray-900 italic">Mon Panier</h2>
            <button onclick="toggleCart()" class="text-2xl font-bold">✕</button>
        </div>
        <div id="cart-items" class="flex-grow overflow-y-auto space-y-6"></div>
        <div class="border-t-2 border-dashed border-gray-100 pt-8 mt-6">
            <p id="cart-total" class="text-4xl font-black text-green-700 mb-8">0 DZD</p>
            <form action="checkout.php" method="POST">
                <input type="hidden" name="cart_data" id="cart-input">
                <button type="submit" class="w-full btn-gradient text-white py-5 rounded-[2rem] font-black text-lg">VALIDER LA COMMANDE</button>
            </form>
        </div>
    </div>
</div>

<script>
let cart = [];
function addToCart(name, price) {
    cart.push({name, price});
    updateUI();
    if(cart.length === 1) toggleCart();
}
function updateUI() {
    document.getElementById('cart-count').innerText = cart.length;
    let itemsDiv = document.getElementById('cart-items');
    let total = 0;
    itemsDiv.innerHTML = cart.map((item, index) => {
        total += item.price;
        return `<div class="flex items-center gap-4 pb-4 border-b">
                    <div class="flex-grow"><p class="font-bold text-gray-800">${item.name}</p><p class="text-green-600 font-black">${item.price} DZD</p></div>
                    <button onclick="removeFromCart(${index})" class="text-red-400">✕</button>
                </div>`;
    }).join('');
    document.getElementById('cart-total').innerText = total.toLocaleString() + " DZD";
    document.getElementById('cart-input').value = JSON.stringify(cart);
}
function removeFromCart(i) { cart.splice(i, 1); updateUI(); }
function toggleCart() {
    const modal = document.getElementById('cart-modal');
    const content = document.getElementById('cart-content');
    if(modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        setTimeout(() => content.classList.remove('translate-x-full'), 10);
    } else {
        content.classList.add('translate-x-full');
        setTimeout(() => modal.classList.add('hidden'), 500);
    }
}
</script>
</body>
</html>