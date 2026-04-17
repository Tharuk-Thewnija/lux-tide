<?php

//mass collection of watches for tabbed section - in a real app, this would come from a database
$mass_collection = [
    /* ── FEATURED ────────────────────────────────────────────────────── */
    ['tab' => 'featured',     'name' => 'Speedmaster Moonwatch',   'tags' => ['Omega', 'Sport'],    'price' => 6200,  'image' => 'images/1.jpg'],
    ['tab' => 'featured',     'name' => 'Carrera Calibre 16',      'tags' => ['TAG Heuer', 'Sport'], 'price' => 3400,  'image' => 'images/2.jpg'],
    ['tab' => 'featured',     'name' => 'Seamaster 300M',          'tags' => ['Omega', 'Dive'],     'price' => 5100,  'image' => 'images/3.jpg'],
    ['tab' => 'featured',     'name' => 'Pilot\'s Watch Mark XX',  'tags' => ['IWC', 'Pilot'],     'price' => 4800,  'image' => 'images/4.jpg'],
    ['tab' => 'featured',     'name' => 'Navitimer B01 46mm',      'tags' => ['Breitling', 'Sport'],'price' => 8900,  'image' => 'images/5.jpg'],
 
    /* ── NEW ARRIVALS ─────────────────────────────────────────────────── */
    ['tab' => 'new_arrivals', 'name' => 'Tissot PRX Powermatic',   'tags' => ['Tissot', 'Luxury'],  'price' => 1150,  'image' => 'images/6.jpg'],
    ['tab' => 'new_arrivals', 'name' => 'Longines HydroConquest',  'tags' => ['Longines', 'Dive'],  'price' => 1400,  'image' => 'images/7.jpg'],
    ['tab' => 'new_arrivals', 'name' => 'Mido Ocean Star 200C',    'tags' => ['Mido', 'Sport'],     'price' => 890,   'image' => 'images/8.jpg'],
    ['tab' => 'new_arrivals', 'name' => 'Frederique Constant Slim','tags' => ['F. Constant','Classic'],'price' => 1600,'image' => 'images/1.jpg'],
    ['tab' => 'new_arrivals', 'name' => 'Hamilton Khaki Aviation', 'tags' => ['Hamilton', 'Pilot'], 'price' => 1050,  'image' => 'images/2.jpg'],
 
    /* ── BESTSELLER ───────────────────────────────────────────────────── */
    ['tab' => 'bestseller',   'name' => 'Tissot Le Locle',         'tags' => ['Tissot', 'Classic'], 'price' => 640,   'image' => 'images/3.jpg'],
    ['tab' => 'bestseller',   'name' => 'Seiko Presage Cocktail',  'tags' => ['Seiko', 'Luxury'],   'price' => 420,   'image' => 'images/4.jpg'],
    ['tab' => 'bestseller',   'name' => 'Citizen Promaster Diver', 'tags' => ['Citizen', 'Dive'],   'price' => 380,   'image' => 'images/5.jpg'],
    ['tab' => 'bestseller',   'name' => 'Orient Star Sports',      'tags' => ['Orient', 'Sport'],   'price' => 480,   'image' => 'images/6.jpg'],
    ['tab' => 'bestseller',   'name' => 'Casio Edifice ECB-900',   'tags' => ['Casio', 'Smart'],    'price' => 290,   'image' => 'images/7.jpg'],
 
    /* ── ON SALE ──────────────────────────────────────────────────────── */
    ['tab' => 'on_sale',      'name' => 'Seiko 5 Sports 40mm',     'tags' => ['Seiko', 'Sport'],    'price' => 210,   'old_price' => 280,  'image' => 'images/8.jpg'],
    ['tab' => 'on_sale',      'name' => 'Citizen Eco-Drive 365',   'tags' => ['Citizen', 'Eco'],    'price' => 195,   'old_price' => 260,  'image' => 'images/1.jpg'],
    ['tab' => 'on_sale',      'name' => 'Casio G-Shock GA-2100',   'tags' => ['Casio', 'Sport'],    'price' => 88,    'old_price' => 120,  'image' => 'images/2.jpg'],
    ['tab' => 'on_sale',      'name' => 'Orient Bambino V5',       'tags' => ['Orient', 'Classic'], 'price' => 155,   'old_price' => 210,  'image' => 'images/3.jpg'],
    ['tab' => 'on_sale',      'name' => 'Timex Marlin Automatic',  'tags' => ['Timex', 'Classic'],  'price' => 178,   'old_price' => 220,  'image' => 'images/4.jpg'],
];

// Mock Data for Luxury Products
$best_sellers = [
    'men' => [
        ['name' => 'Chronograph Heritage', 'brand' => 'Patek Philippe', 'price' => 24500, 'old_price' => 28000, 'image' => 'images/1.jpg', 'label' => 'New Arrival'],
        ['name' => 'Royal Oak Selfwinding', 'brand' => 'Audemars Piguet', 'price' => 42000, 'old_price' => null, 'image' => 'images/2.jpg', 'label' => 'Popular'],
        ['name' => 'Submariner Date', 'brand' => 'Rolex', 'price' => 14200, 'old_price' => 15500, 'image' => 'images/3.jpg', 'label' => 'Limited'],
        ['name' => 'Royal Date', 'brand' => 'Rolex', 'price' => 18550, 'old_price' => 20500, 'image' => 'images/7.jpg', 'label' => 'Limited'],
    ],
    'women' => [
        ['name' => 'Serpenti Seduttori', 'brand' => 'Bvlgari', 'price' => 8900, 'old_price' => 10200, 'image' => 'images/4.jpg', 'label' => 'New'],
        ['name' => 'Tank Louis Cartier', 'brand' => 'Cartier', 'price' => 12400, 'old_price' => null, 'image' => 'images/5.jpg', 'label' => 'Elite'],
        ['name' => 'Classic Fusion King Gold', 'brand' => 'Hublot', 'price' => 18600, 'old_price' => 21000, 'image' => 'images/6.jpg', 'label' => 'Exclusive'],
        ['name' => 'Classic Fusion Tank Louis', 'brand' => 'Hublot', 'price' => 14500, 'old_price' => 17500, 'image' => 'images/8.jpg', 'label' => 'Exclusive'],
    ]
];

$brands = [
    ['name' => 'Rolex'],
    ['name' => 'Patek Philippe'],
    ['name' => 'Audemars Piguet'],
    ['name' => 'Cartier'],
    ['name' => 'Omega'],
    ['name' => 'Vacheron Constantin'],
    ['name' => 'IWC'],
    ['name' => 'Bvlgari']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lux Tide | Luxury Watches & Accessories</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Prata&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="mass-collection.css">
</head>
<body class="antialiased overflow-x-hidden">

    <!-- 1. Announcement Bar -->
    <div class="w-full bg-[#111] text-white py-2.5 text-center text-[10px] uppercase tracking-[0.2em] font-medium border-b border-white/10 px-4">
        Enjoy Tax Free + Free Island-Wide Shipping on All Orders
    </div>

    <!-- 2. Header / Navigation -->
    <header class="sticky top-0 z-50 w-full border-b border-gray-100 glass">
        <nav class="max-w-7xl mx-auto px-4 lg:px-6 h-16 lg:h-20 flex items-center justify-between">

            <!-- Left: Desktop Nav -->
            <div class="hidden lg:flex items-center space-x-8 text-[11px] uppercase tracking-widest font-medium">
                <div class="group relative py-8">
                    <a href="#" class="nav-link">Men</a>
                    <!-- Mega Menu Men -->
                    <div class="mega-menu absolute top-full left-0 w-[600px] bg-white border border-gray-100 shadow-xl p-8 grid grid-cols-3 gap-8">
                        <div>
                            <h4 class="font-bold mb-4 text-gray-400">Shop by Brands</h4>
                            <ul class="space-y-2 normal-case tracking-normal text-sm text-gray-600">
                                <li class="hover:text-black cursor-pointer">Rolex</li>
                                <li class="hover:text-black cursor-pointer">Patek Philippe</li>
                                <li class="hover:text-black cursor-pointer">Audemars Piguet</li>
                                <li class="hover:text-black cursor-pointer">Omega</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold mb-4 text-gray-400">Accessories</h4>
                            <ul class="space-y-2 normal-case tracking-normal text-sm text-gray-600">
                                <li class="hover:text-black cursor-pointer">Leather Bags</li>
                                <li class="hover:text-black cursor-pointer">Watch Winders</li>
                                <li class="hover:text-black cursor-pointer">Wallets</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 p-4">
                            <img src="https://images.unsplash.com/photo-1614164185128-e4ec99c436d7?auto=format&fit=crop&w=300&q=80" alt="Promo" class="mb-2">
                            <p class="text-[10px]">New Collections</p>
                        </div>
                    </div>
                </div>
                <div class="group relative py-8">
                    <a href="#" class="nav-link">Women</a>
                    <div class="mega-menu absolute top-full left-0 w-[400px] bg-white border border-gray-100 shadow-xl p-8">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="font-bold mb-4 text-gray-400">Categories</h4>
                                <ul class="space-y-2 normal-case tracking-normal text-sm text-gray-600">
                                    <li>Handbags</li>
                                    <li>Fine Jewelry</li>
                                    <li>Evening Watches</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="#" class="nav-link">About</a>
                <a href="#" class="nav-link">Blog</a>
            </div>

            <!-- Center: Logo -->
            <div class="absolute left-1/2 -translate-x-1/2">
                <h1 class="font-serif text-lg lg:text-2xl tracking-[0.25em] lg:tracking-[0.3em] font-bold whitespace-nowrap uppercase">Lux Tide</h1>
            </div>

            <!-- Right: Utility Icons + Hamburger -->
            <div class="flex items-center space-x-3 lg:space-x-5 ml-auto">
                <button class="p-2"><i data-lucide="search" class="w-5 h-5 stroke-[1.5px]"></i></button>
                <button class="p-2 hidden md:block"><i data-lucide="user" class="w-5 h-5 stroke-[1.5px]"></i></button>
                <button class="p-2 relative">
                    <i data-lucide="shopping-bag" class="w-5 h-5 stroke-[1.5px]"></i>
                    <span class="absolute top-1 right-1 bg-[#111] text-white text-[8px] w-4 h-4 flex items-center justify-center rounded-full">0</span>
                </button>
                <button class="lg:hidden p-2" id="mobile-menu-btn">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </nav>
    </header>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu">
        <button id="close-menu" class="absolute top-6 right-6 p-2">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>
        <a href="#" class="mobile-link">Men</a>
        <a href="#" class="mobile-link">Women</a>
        <a href="#" class="mobile-link">About</a>
        <a href="#" class="mobile-link">Blog</a>
        <div class="flex space-x-6 mt-8">
            <i data-lucide="instagram" class="w-6 h-6"></i>
            <i data-lucide="facebook" class="w-6 h-6"></i>
            <i data-lucide="twitter" class="w-6 h-6"></i>
        </div>
    </div>

    <main>
        <!-- 3. Hero Section -->
        <section class="relative h-[90vh] flex items-center justify-center overflow-hidden bg-black">
            <img src="images/hero.jpg" 
                 class="absolute inset-0 w-full h-full object-cover opacity-60 scale-105" alt="Luxury Watch Banner">
            <div class="relative z-10 text-center text-white px-4 w-full max-w-5xl mx-auto">
                <p class="uppercase tracking-[0.4em] text-[10px] md:tracking-[0.5em] md:text-[12px] mb-6 animate-pulse">ESTABLISHED IN EXCELLENCE</p>
                <h2 class="hero-heading font-serif text-4xl md:text-8xl mb-8 leading-tight tracking-tight">WHERE TIME <br>BEGINS</h2>
                <div class="flex flex-col items-center gap-3 md:flex-row md:justify-center md:gap-4">
                    <a href="#" class="w-full md:w-auto bg-white text-black px-8 py-4 text-[11px] font-bold uppercase tracking-widest hover:bg-[#C5A059] hover:text-white transition-colors duration-500 text-center">Explore Full Collection</a>
                    <div class="flex w-full md:w-auto gap-3 md:gap-4">
                        <a href="#" class="flex-1 md:flex-none border border-white/30 backdrop-blur-md px-6 md:px-8 py-4 text-[11px] font-bold uppercase tracking-widest hover:bg-white hover:text-black transition-all text-center">Shop Now</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Brands Marquee -->
        <section class="brands-section bg-black py-10 md:py-14 overflow-hidden">
            <p class="text-center text-[11px] uppercase tracking-[0.3em] text-white mb-8 px-4">Authorised Retailer For</p>
            <div class="brands-track-wrap">
                <div class="brands-track" id="brandsTrack">
                    <?php foreach($brands as $b): ?>
                        <div class="brand-item">
                            <span class="brand-name"><?php echo $b['name']; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 5. Best Sellers Section -->
        <section class="bs-section bg-white">
            <!-- Section Header: centered, editorial style -->
            <div class="text-center mt-8 mb-10 md:mb-14 px-4">
                <p class="text-[10px] uppercase tracking-[0.4em] text-gray-400 mb-4">Our Best - Sellers</p>
                <!-- Tab buttons centered, large, underline style -->
                <div class="inline-flex items-end gap-8 md:gap-12 border-b border-gray-200">
                    <button onclick="switchTab('men')"
                        class="tab-btn active pb-3 text-xl md:text-3xl font-serif border-b-2 border-black -mb-px tracking-wide text-black"
                        id="tab-men">MEN</button>
                    <button onclick="switchTab('women')"
                        class="tab-btn pb-3 text-xl md:text-3xl font-serif border-b-2 border-transparent -mb-px tracking-wide text-gray-300"
                        id="tab-women">WOMEN</button>
                </div>
            </div>

            <!-- Product Grid / Swiper -->
            <div class="max-w-[1600px] mx-auto px-4 lg:px-10">
                <div class="swiper productSwiper">
                    <div class="swiper-wrapper" id="product-container">
                        <?php foreach($best_sellers['men'] as $item): ?>
                        <div class="swiper-slide">
                            <div class="bs-card group cursor-pointer bg-[#f4f4f4]">
                                <!-- Image area -->
                                <div class="relative overflow-hidden aspect-square flex items-center justify-center p-2 md:p-4">
                                    <?php
                                        // Calculate save % if old price exists
                                        $save_pct = null;
                                        if ($item['old_price']) {
                                            $save_pct = round((1 - $item['price'] / $item['old_price']) * 100);
                                        }
                                    ?>
                                    <?php if($save_pct): ?>
                                        <span class="bs-badge bg-[#b91c1c] text-white">SAVE <?php echo $save_pct; ?>%</span>
                                    <?php elseif($item['label']): ?>
                                        <span class="bs-badge bg-[#111] text-white"><?php echo strtoupper($item['label']); ?></span>
                                    <?php endif; ?>
                                    <img src="<?php echo $item['image']; ?>"
                                         alt="<?php echo $item['name']; ?>"
                                         class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105">
                                </div>
                                <!-- Info -->
                                <div class="bs-card-info text-center px-4 pb-6 pt-5 bg-white">
                                    <h4 class="text-sm font-medium text-gray-800 mb-2 tracking-wide"><?php echo $item['name']; ?></h4>
                                    <div class="flex items-center justify-center gap-3">
                                        <span class="text-sm font-semibold text-[#C5A059]">$<?php echo number_format($item['price']); ?></span>
                                        <?php if($item['old_price']): ?>
                                            <span class="text-xs text-gray-400 line-through">$<?php echo number_format($item['old_price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <button class="bs-add-btn mt-4 w-full bg-[#111] text-white py-3 text-[10px] uppercase tracking-[0.2em] opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-button-next !text-black"></div>
                    <div class="swiper-button-prev !text-black"></div>
                </div>

                <!-- View Full Collection CTA -->
                <div class="text-center mt-8 md:mt-16">
                    <a href="#"
                       class="inline-block bg-[#111] text-white px-12 md:px-20 py-4 text-[11px] uppercase tracking-[0.25em] font-bold hover:bg-[#C5A059] transition-colors duration-500">
                        View Full Collection
                    </a>
                </div>
            </div>
        </section>

        <!-- ── SPLIT PROMO BANNERS ───────────────────────────────────────────────── -->
        <section class="split-banners py-16 md:py-20">
            <div class="max-w-7xl mx-auto px-4 lg:px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Men's Card -->
                    <div class="relative h-[340px] md:h-[420px] overflow-hidden cursor-pointer rounded-lg group">
                        <img src="images/9.jpg" 
                             alt="Men's Sale" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/15 transition-opacity duration-500 opacity-100 group-hover:opacity-80"></div>
                        <div class="absolute bottom-10 left-10 right-10 text-white">
                            <p class="text-[10px] tracking-[0.22em] uppercase text-[#C5A059] mb-2.5 font-semibold">Up to 15% Off</p>
                            <h3 class="font-serif text-[26px] md:text-[38px] font-medium mb-2.5">Men's</h3>
                            <p class="text-[13px] text-white/70 mb-6 leading-relaxed">Premium timepieces at exceptional value.</p>
                            <a href="#" class="inline-block bg-white text-black px-6 py-3 text-[10px] font-bold uppercase tracking-widest hover:bg-[#C5A059] hover:text-white transition-colors duration-500">SHOP MEN</a>
                        </div>
                    </div>
                    <!-- Women's Card -->
                    <div class="relative h-[340px] md:h-[420px] overflow-hidden cursor-pointer rounded-lg group">
                        <img src="https://img.joomcdn.net/eb652aa405c76dc84b1ea027ec2aec6aaabc8b3e_original.jpeg" 
                             alt="Women's Edit" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/15 transition-opacity duration-500 opacity-100 group-hover:opacity-80"></div>
                        <div class="absolute bottom-10 left-10 right-10 text-white">
                            <p class="text-[10px] tracking-[0.22em] uppercase text-[#C5A059] mb-2.5 font-semibold">New Arrivals</p>
                            <h3 class="font-serif text-[26px] md:text-[38px] font-medium mb-2.5">Women's</h3>
                            <p class="text-[13px] text-white/70 mb-6 leading-relaxed">Elegance crafted for every occasion.</p>
                            <a href="#" class="inline-block bg-white text-black px-6 py-3 text-[10px] font-bold uppercase tracking-widest hover:bg-[#C5A059] hover:text-white transition-colors duration-500">SHOP WOMEN</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 11. Promo Banner -->
        <section class="promo-banner relative overflow-hidden bg-[#111] min-h-[340px] md:min-h-[420px] flex items-center mt-8">

            <!-- Right person image -->
            <div class="promo-img-right absolute right-0 top-0 h-full w-2/5 md:w-[36%] pointer-events-none select-none">
                <img src="images/Untitled design.jpg"
                     alt="Watch Lifestyle"
                     class="w-full h-full object-cover object-left opacity-70">
                <!-- gradient fade into centre -->
                <div class="absolute inset-0 bg-gradient-to-l from-transparent to-[#111]"></div>
            </div>

            <!-- Centre content -->
            <div class="relative z-10 w-full text-center px-4 py-16 md:py-24">
                <p class="text-[#C5A059] text-[10px] md:text-xs uppercase tracking-[0.4em] mb-3 md:mb-4">
                    Sale Off 20% All Products
                </p>
                <h2 class="font-serif text-white text-3xl md:text-5xl lg:text-6xl leading-tight mb-4 md:mb-6">
                    New Trending<br class="hidden sm:block"> Collection
                </h2>
                <p class="text-gray-400 text-xs md:text-sm tracking-widest mb-8 md:mb-10 font-light">
                    We Believe That Good Design Is Always In Season
                </p>
                <a href="#"
                   class="inline-block border border-[#C5A059] text-[#C5A059] px-10 md:px-14 py-3 md:py-4 text-[11px] uppercase tracking-[0.3em] font-bold hover:bg-[#C5A059] hover:text-white transition-all duration-500">
                    Shopping Now
                </a>
            </div>
        </section>
 
        <!-- 13. Mass Collection — Dark Grid -->
        <section class="mc-section bg-[#ffffff] py-16 md:py-24">
            <div class="max-w-[1600px] mx-auto px-4 lg:px-10">
 
                <!-- Tab Bar -->
                <div class="flex items-center justify-center flex-wrap gap-2 md:gap-0 mb-10 md:mb-14">
                    <?php
                    $mc_tabs = [
                        'featured'    => 'Featured',
                        'new_arrivals'=> 'New Arrivals',
                        'bestseller'  => 'Bestseller',
                        'on_sale'     => 'On Sale',
                    ];
                    $first = true;
                    foreach ($mc_tabs as $key => $label):
                    ?>
                        <button
                            onclick="mcSwitchTab('<?php echo $key; ?>')"
                            id="mc-tab-<?php echo $key; ?>"
                            class="mc-tab <?php echo $first ? 'active' : ''; ?> px-6 md:px-8 py-2.5 text-[11px] md:text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300">
                            <?php echo $label; ?>
                        </button>
                    <?php $first = false; endforeach; ?>
                </div>
 
                <!-- Product Grid -->
                <div id="mc-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-4">
                    <?php
                    // Show 'featured' items by default (first tab)
                    $featured = array_filter($mass_collection, fn($p) => $p['tab'] === 'featured');
                    foreach ($featured as $p):
                    ?>
                    <div class="mc-card group cursor-pointer bg-[#f4f4f4]">
                        <!-- Image -->
                        <div class="relative overflow-hidden aspect-square flex items-center justify-center p-4 md:p-6 bg-gray-100">
                            <?php if (!empty($p['old_price'])): ?>
                                <?php $save = round((1 - $p['price']/$p['old_price'])*100); ?>
                                <span class="mc-badge">SAVE <?php echo $save; ?>%</span>
                            <?php endif; ?>
                            <img src="<?php echo $p['image']; ?>"
                                 alt="<?php echo $p['name']; ?>"
                                 class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105 drop-shadow-lg">
                        </div>
                        <!-- Info -->
                        <div class="p-4 text-center">
                            <p class="text-[10px] text-gray-500 mb-1.5 tracking-widest uppercase"><?php echo implode(', ', $p['tags']); ?></p>
                            <h4 class="text-gray-800 text-sm font-medium mb-3 leading-snug"><?php echo $p['name']; ?></h4>
                            <div class="flex items-center justify-center gap-2">
                                <span class="text-[#C5A059] text-sm font-semibold">$<?php echo number_format($p['price'], 2); ?></span>
                                <?php if (!empty($p['old_price'])): ?>
                                    <span class="text-gray-600 text-xs line-through">$<?php echo number_format($p['old_price'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
 
                <!-- Load More / View All -->
                <div class="text-center mt-10 md:mt-14">
                    <a href="#" class="inline-block border border-[#C5A059]/50 text-[#C5A059] px-12 md:px-20 py-3.5 text-[11px] uppercase tracking-[0.25em] font-medium hover:bg-[#C5A059] hover:text-white hover:border-[#C5A059] transition-all duration-500">
                        View All Watches
                    </a>
                </div>
 
            </div>
        </section>

        <!-- 10. Trust Strip -->
        <section class="trust-section py-12 md:py-16 bg-[#111]">
            <div class="max-w-7xl mx-auto px-4 lg:px-6 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center space-y-3">
                    <i data-lucide="truck" class="w-6 h-6 mx-auto stroke-1 text-white"></i>
                    <h5 class="text-[11px] uppercase font-bold tracking-widest text-white">Island-wide Delivery</h5>
                    <p class="text-xs text-gray-400">Free secure shipping</p>
                </div>
                <div class="text-center space-y-3">
                    <i data-lucide="shield-check" class="w-6 h-6 mx-auto stroke-1 text-white"></i>
                    <h5 class="text-[11px] uppercase font-bold tracking-widest text-white">Authentic Only</h5>
                    <p class="text-xs text-gray-400">100% genuine guarantee</p>
                </div>
                <div class="text-center space-y-3">
                    <i data-lucide="star" class="w-6 h-6 mx-auto stroke-1 text-white"></i>
                    <h5 class="text-[11px] uppercase font-bold tracking-widest text-white">4.9/5 Rating</h5>
                    <p class="text-xs text-gray-400">50,000+ happy clients</p>
                </div>
                <div class="text-center space-y-3">
                    <i data-lucide="headphones" class="w-6 h-6 mx-auto stroke-1 text-white"></i>
                    <h5 class="text-[11px] uppercase font-bold tracking-widest text-white">Expert Support</h5>
                    <p class="text-xs text-gray-400">Personalized concierge</p>
                </div>
            </div>
        </section>

    </main>

    <!-- 12. Footer -->
    <footer class="bg-white border-t border-gray-100 pt-16 md:pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 md:gap-12 mb-16 md:mb-20">
            <div class="space-y-5">
                <h1 class="font-serif text-xl tracking-[0.3em] font-bold uppercase">Lux Tide</h1>
                <p class="text-gray-500 text-xs leading-relaxed">Sri Lanka's premier destination for luxury watches and high-end accessories. Discover the art of precision and elegance.</p>
                <div class="flex space-x-4">
                    <i data-lucide="instagram" class="w-4 h-4 cursor-pointer hover:accent-gold transition-colors"></i>
                    <i data-lucide="facebook" class="w-4 h-4 cursor-pointer hover:accent-gold transition-colors"></i>
                    <i data-lucide="twitter" class="w-4 h-4 cursor-pointer hover:accent-gold transition-colors"></i>
                </div>
            </div>
            <div>
                <h4 class="text-[11px] uppercase font-bold tracking-[0.2em] mb-6 md:mb-8">Client Service</h4>
                <ul class="space-y-4 text-xs text-gray-500">
                    <li class="hover:text-black cursor-pointer">Track Your Order</li>
                    <li class="hover:text-black cursor-pointer">Returns & Exchanges</li>
                    <li class="hover:text-black cursor-pointer">Shipping Policy</li>
                    <li class="hover:text-black cursor-pointer">Authenticity Guarantee</li>
                </ul>
            </div>
            <div>
                <h4 class="text-[11px] uppercase font-bold tracking-[0.2em] mb-6 md:mb-8">About Us</h4>
                <ul class="space-y-4 text-xs text-gray-500">
                    <li class="hover:text-black cursor-pointer">Our Story</li>
                    <li class="hover:text-black cursor-pointer">The Studio</li>
                    <li class="hover:text-black cursor-pointer">Careers</li>
                    <li class="hover:text-black cursor-pointer">Contact Us</li>
                </ul>
            </div>
            <div>
                <h4 class="text-[11px] uppercase font-bold tracking-[0.2em] mb-6 md:mb-8">Contact</h4>
                <ul class="space-y-4 text-xs text-gray-500">
                    <li>123 Luxury Arcade, <br>Colombo 07, Sri Lanka</li>
                    <li>+94 112 456 789</li>
                    <li>concierge@luxtide.lk</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 lg:px-6 pt-8 md:pt-10 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] text-gray-400 uppercase tracking-widest">
            <p>&copy; 2026 Lux Tide Sri Lanka. All Rights Reserved.</p>
            <div class="flex space-x-6">
                <span>Privacy Policy</span>
                <span>Terms of Service</span>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const products = <?php echo json_encode($best_sellers); ?>;
    </script>
    <script src="script.js"></script>
    <script src="brands.js"></script>
    <script src="mobile-menu.js"></script>
    <script src="scroll-reveal.js"></script>
    <script>const massCollection = <?php echo json_encode($mass_collection); ?>;</script>
    <script src="mass-collection.js"></script>
</body>
</html>