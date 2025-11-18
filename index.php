<?php
// ========================================================================
// PHP VARIABLE FOR IMAGE CONTROL (Non-Coders: Change Hero Image URL)
// ========================================================================
$heroImageURL = "http://SHOPCO/wp-content/uploads/2025/11/247-2478889_mahesh-babu-png-transparent-image-mahesh-babu-photos.png";

// ========================================================================
// PHP ARRAY FOR NEW ARRIVALS (Non-Coders: Edit products below)
// NOTE: For WordPress, replace these placeholders with URLs like 
// http://YOURSITE/wp-content/uploads/YEAR/MONTH/FILENAME.jpg
// ========================================================================
$newArrivals = [
    [
        // First updated URL
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/T-shirt-with-Tape-Details.webp', 
        'name' => 'T-shirt with Tape Details',
        'rating' => 4.5,
        'price' => '$120',
        'original_price' => null,
        'discount' => null
    ],
    [
        // Second updated URL
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/skinny-fit-jeans-scaled.jpg',
        'name' => 'Skinny Fit Jeans',
        'rating' => 3.5,
        'price' => '$240',
        'original_price' => '$260',
        'discount' => '-20%'
    ],
    [
        // Distinct placeholder 3
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/Check-shirt.jpg',
        'name' => 'Checkered Shirt',
        'rating' => 4.5,
        'price' => '$180',
        'original_price' => null,
        'discount' => null
    ],
    [
        // Distinct placeholder 4
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/Sleeve-Striped-T-shirt.webp',
        'name' => 'Sleeve Striped T-shirt',
        'rating' => 4.5,
        'price' => '$130',
        'original_price' => '$160',
        'discount' => '-30%'
    ],
];

// ========================================================================
// PHP ARRAY FOR TOP SELLING (Non-Coders: Edit products below)
// Each product now has a distinct placeholder image URL.
// ========================================================================
$topSelling = [
    [
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/Vertical-Striped-Shirt.webp',
        'name' => 'Vertical Striped Shirt',
        'rating' => 5.0,
        'price' => '$212',
        'original_price' => '$232',
        'discount' => '-20%'
    ],
    [
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/Courage-Graphic-T-shirt.jpg',
        'name' => 'Courage Graphic T-shirt',
        'rating' => 4.0,
        'price' => '$145',
        'original_price' => null,
        'discount' => null
    ],
    [
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/Loose-Fit-Bermuda-Shorts-scaled.avif',
        'name' => 'Loose Fit Bermuda Shorts',
        'rating' => 3.0,
        'price' => '$80',
        'original_price' => null,
        'discount' => null
    ],
    [
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/Faded-Skinny-Jeans.webp',
        'name' => 'Faded Skinny Jeans',
        'rating' => 4.5,
        'price' => '$210',
        'original_price' => null,
        'discount' => null
    ],
];

// ========================================================================
// PHP ARRAY FOR DRESS STYLES (Non-Coders: Edit styles below)
// *** UPDATED: Now uses four distinct placeholder images ***
// ========================================================================
$dressStyles = [
    [
        'name' => 'Casual',
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/casual.jpg',
        'link' => '#'
    ],
    [
        'name' => 'Formal',
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/formal.avif',
        'link' => '#'
    ],
    [
        'name' => 'Party',
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/party.jpg',
        'link' => '#'
    ],
    [
        'name' => 'Gym',
        'img' => 'http://SHOPCO/wp-content/uploads/2025/11/gym.jpg',
        'link' => '#'
    ],
];

// ========================================================================
// PHP ARRAY FOR TESTIMONIALS (Non-Coders: Edit reviews below)
// ========================================================================
$testimonials = [
    [
        'name' => 'Sarah M.',
        'rating' => 5.0,
        'review' => "I'm blown away by the quality and style of the clothes I received from Shop.co. From casual wear to elegant dresses, every piece I've bought has exceeded my expectations.",
        'verified' => true
    ],
    [
        'name' => 'Alex K.',
        'rating' => 4.0,
        'review' => "Finding clothes that align with my personal style used to be a challenge until I discovered Shop.co. The range of options they offer is truly remarkable, catering to a variety of tastes and occasions.",
        'verified' => true
    ],
    [
        'name' => 'James L.',
        'rating' => 5.0,
        'review' => "As someone who's always on the lookout for unique fashion pieces, I'm thrilled to have stumbled upon Shop.co. The selection of clothes is not only diverse but also on-point with the latest trends.",
        'verified' => true
    ],
    [
        'name' => 'Moo K.',
        'rating' => 4.5,
        'review' => "Great fit and finish! The materials feel luxurious, and the attention to detail is evident in every seam. I highly recommend shopping here for quality and style.",
        'verified' => false
    ],
];


// Function to generate star rating HTML
function renderStars($rating, $size = 'w-4 h-4') {
    $html = '';
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;

    for ($i = 0; $i < 5; $i++) {
        if ($i < $fullStars) {
            $html .= '<svg class="' . $size . ' text-yellow-400 fill-current" viewBox="0 0 24 24"><path d="M12 17.27l6.18 3.73-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73-1.64 7.03L12 17.27z"/></svg>';
        } elseif ($halfStar && $i == $fullStars) {
            // Half star (Simplified using a custom path for a half-colored star)
            $html .= '<svg class="' . $size . ' text-yellow-400 fill-current" viewBox="0 0 24 24"><defs><linearGradient id="half-star-grad-' . uniqid() . '"><stop offset="50%" stop-color="currentColor" /><stop offset="50%" stop-color="#E5E7EB" /></linearGradient></defs><path fill="url(#half-star-grad-' . uniqid() . ')" d="M12 17.27l6.18 3.73-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73-1.64 7.03L12 17.27z"/></svg>';
        } else {
            $html .= '<svg class="' . $size . ' text-gray-300 fill-current" viewBox="0 0 24 24"><path d="M12 17.27l6.18 3.73-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73-1.64 7.03L12 17.27z"/></svg>';
        }
    }
    return $html . '<span class="ml-1 text-xs text-gray-500">(' . number_format($rating, 1) . '/5)</span>';
}

// Function to generate the smaller star rating for testimonials
function renderReviewStars($rating) {
    $html = '';
    $fullStars = floor($rating);
    for ($i = 0; $i < 5; $i++) {
        if ($i < $fullStars) {
            $html .= '<svg class="w-4 h-4 text-yellow-400 fill-current" viewBox="0 0 24 24"><path d="M12 17.27l6.18 3.73-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73-1.64 7.03L12 17.27z"/></svg>';
        } else {
            $html .= '<svg class="w-4 h-4 text-gray-300 fill-current" viewBox="0 0 24 24"><path d="M12 17.27l6.18 3.73-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73-1.64 7.03L12 17.27z"/></svg>';
        }
    }
    return $html;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOP.CO - Find Clothes That Matches Your Style</title>
    <!-- Load Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom font and styles */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f7f7; /* Light background for the main content area */
        }
        /* Ensures the text is bold and stands out */
        .hero-headline {
            line-height: 1.1;
            letter-spacing: -0.05em; /* Tighten kerning for bold look */
        }
        /* Custom black button style */
        .btn-shop-now {
            background-color: black;
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 9999px; /* Fully rounded pill shape */
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-shop-now:hover {
            background-color: #333;
        }

        /* Image container specific styling */
        .hero-image-container {
            /* This gradient helps blend the image edge with the white background */
            background: linear-gradient(to right, #fff0 0%, #fff 100%), #f7f7f7;
            position: relative;
        }
        
        /* Product card styling */
        .product-image-bg {
            background-color: #F0F0F0;
        }

        /* Custom style for the overall section background */
        .dress-style-section {
            background-color: #F0F0F0; /* Light gray background matching the image */
            border-radius: 1.5rem; /* Rounded corners for the container */
            padding: 3rem 1.5rem; /* Padding inside the section */
        }
        
        /* Specific styles for the card backgrounds */
        .style-card {
            background-color: white;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); /* subtle shadow */
        }
        .style-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        /* Testimonial card styles */
        .testimonial-card {
            background-color: white;
            border: 1px solid #f0f0f0;
            padding: 1.5rem;
            border-radius: 0.75rem;
        }
        /* Newsletter section background */
        .newsletter-section {
            background-color: black;
        }

        /* Custom icons for social media and payment methods */
        .icon-twitter { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z'%3E%3C/path%3E%3C/svg%3E"); }
        .icon-instagram { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='2' y='2' width='20' height='20' rx='5' ry='5'%3E%3C/rect%3E%3Cpath d='M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z'%3E%3C/path%3E%3Cline x1='17.5' y1='6.5' x2='17.51' y2='6.5'%3E%3C/line%3E%3C/svg%3E"); }
        .icon-facebook { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z'%3E%3C/path%3E%3C/svg%3E"); }
        .icon-github { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.67c2.84-.6 5.8-1.4 5.8-6.3a4.46 4.46 0 0 0-1.22-3.04 4.8 4.8 0 0 0-.08-2.55s-1.23-.48-4.14 1.25a15.7 15.7 0 0 0-7.8 0c-2.91-1.73-4.14-1.25-4.14-1.25A4.8 4.8 0 0 0 4 5.82a4.46 4.46 0 0 0-1.22 3.04c0 4.9 2.96 5.7 5.8 6.3a3.37 3.37 0 0 0-.94 2.67V22'%3E%3C/path%3E%3C/svg%3E"); }
        
        .social-icon {
            display: inline-block;
            width: 1.5rem;
            height: 1.5rem;
            background-size: contain;
            background-repeat: no-repeat;
            filter: invert(1); /* Makes the SVGs white */
        }
    </style>
</head>
<body>

    <!-- 1. ANNOUNCEMENT BAR -->
    <div class="bg-black text-white text-center py-2 text-sm flex justify-center items-center relative">
        <p>Be the First! Discover our newest collection before anyone else.<a href="#section1" class="font-semibold underline">New Arrival Collection</a></p>
        <button class="absolute right-4 top-1/2 -translate-y-1/2 p-1 text-xl opacity-70 hover:opacity-100" aria-label="Close announcement">
            &times;
        </button>
    </div>

    <!-- 2. NAVBAR/HEADER -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="text-2xl font-black">SHOP.<span class="text-gray-500">CO</span></div>

            <!-- Navigation Links (Hidden on mobile) -->
            <nav class="hidden md:flex space-x-8 text-sm font-medium">
                <div class="group relative">
                    <a href="#" class="hover:text-gray-900 transition flex items-center">
                        Shop
                        <svg class="ml-1 w-3 h-3 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                </div>
                <a href="#" class="hover:text-gray-900 transition">On Sale</a>
                <a href="#" class="hover:text-gray-900 transition">New Arrivals</a>
                <a href="#" class="hover:text-gray-900 transition">Brands</a>
            </nav>

            <!-- Search, Cart, Account Icons -->
            <div class="flex items-center space-x-4">
                <!-- Search Bar -->
                <div class="hidden md:block relative">
                    <input type="search" placeholder="Search for products..." class="w-64 pl-10 pr-4 py-2 bg-gray-100 rounded-full text-sm focus:ring-2 focus:ring-black transition">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <!-- Icons -->
                <button aria-label="Shopping Cart">
                    <svg class="w-6 h-6 hover:text-gray-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </button>
                <button aria-label="User Account">
                    <svg class="w-6 h-6 hover:text-gray-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- 3. HERO SECTION -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

            <!-- LEFT SIDE: Text and Stats -->
            <div class="order-2 md:order-1 space-y-8">
                <!-- Headline -->
                <h1 class="hero-headline text-5xl sm:text-7xl font-extrabold tracking-tight uppercase">
                    FIND CLOTHES THAT MATCHES YOUR STYLE
                </h1>

                <!-- Description -->
                <p class="text-gray-500 text-lg max-w-md">
                    Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.
                </p>

                <!-- CTA Button -->
                <a href="#" class="inline-block btn-shop-now">Shop Now</a>

                <!-- Stats -->
                <div class="pt-8 flex flex-col sm:flex-row justify-between border-t border-gray-200 mt-8 space-y-6 sm:space-y-0 sm:space-x-8">
                    <!-- Stat 1 -->
                    <div>
                        <p class="text-4xl font-extrabold">200+</p>
                        <p class="text-sm text-gray-500">International Brands</p>
                    </div>
                    <!-- Stat 2 -->
                    <div class="sm:border-l sm:pl-8 sm:border-gray-200">
                        <p class="text-4xl font-extrabold">2,000+</p>
                        <p class="text-sm text-gray-500">High-Quality Products</p>
                    </div>
                    <!-- Stat 3 -->
                    <div class="sm:border-l sm:pl-8 sm:border-gray-200">
                        <p class="text-4xl font-extrabold">30,000+</p>
                        <p class="text-sm text-gray-500">Happy Customers</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE: Hero Image -->
            <div class="order-1 md:order-2 hero-image-container flex justify-end min-h-[400px] md:min-h-[600px] relative rounded-lg overflow-hidden">
                <!-- Decorative Black Stars/Shapes (Mimicking the image) -->
                <div class="absolute top-8 right-8 w-6 h-6 bg-black transform rotate-45 rounded-full z-10 hidden md:block"></div>
                <div class="absolute bottom-1/4 left-1/4 w-4 h-4 bg-black transform rotate-45 rounded-full z-10 hidden md:block"></div>

                <!-- Main PHP controlled image -->
                <img src="<?php echo $heroImageURL; ?>"
                     alt="Stylish young couple modeling clothes"
                     class="w-full h-full object-cover object-center rounded-lg shadow-2xl transition duration-500 hover:scale-[1.01]"
                     loading="eager"
                     onerror="this.onerror=null;this.src='https://placehold.co/900x750/cccccc/333333?text=Image+Not+Found';"
                >
            </div>
        </div>
    </main>
    
    <!-- 9. BRANDS FOOTER (Moved here for visual hierarchy) -->
    <section class="bg-black py-6 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-between items-center text-white text-xl md:text-3xl font-bold space-y-4 md:space-y-0">
            <p>VERSACE</p>
            <p>ZARA</p>
            <p>GUCCI</p>
            <p>PRADA</p>
            <p>Calvin Klein</p>
        </div>
    </section>
    
    <!-- 4. NEW ARRIVALS SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" id="section1">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-center mb-12 uppercase tracking-wider">NEW ARRIVALS</h2>

        <!-- Product Grid (Responsive: 2 columns on mobile, 4 columns on desktop) -->
        <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:gap-x-8 md:gap-y-12 lg:grid-cols-4">
            
            <?php foreach ($newArrivals as $product): ?>
                <!-- Single Product Card -->
                <div class="flex flex-col text-center group cursor-pointer">
                    <!-- Image Area -->
                    <div class="product-image-bg rounded-xl p-4 mb-4 overflow-hidden h-[300px] flex items-center justify-center">
                        <!-- Uses the unique image URL from the PHP array -->
                        <img src="<?php echo $product['img']; ?>" 
                             alt="<?php echo $product['name']; ?>" 
                             class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-105"
                             onerror="this.onerror=null;this.src='https://placehold.co/300x400/cccccc/333333?text=Image+Missing';"
                        >
                    </div>

                    <!-- Details -->
                    <p class="text-base font-semibold text-gray-800 mb-1 leading-snug hover:underline"><?php echo $product['name']; ?></p>
                    
                    <!-- Rating -->
                    <div class="flex justify-center items-center mb-2">
                        <?php echo renderStars($product['rating']); ?>
                    </div>
                    
                    <!-- Prices -->
                    <div class="flex justify-center items-center space-x-2 font-bold text-lg">
                        <p class="text-black"><?php echo $product['price']; ?></p>
                        <?php if ($product['original_price']): ?>
                            <p class="text-gray-400 line-through font-normal text-base"><?php echo $product['original_price']; ?></p>
                        <?php endif; ?>
                        <?php if ($product['discount']): ?>
                            <span class="text-red-500 bg-red-100 px-2 py-0.5 text-xs font-semibold rounded-full"><?php echo $product['discount']; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-block border border-gray-300 px-8 py-3 rounded-full text-sm font-medium hover:bg-gray-100 transition">View All</a>
        </div>

    </section>

    <!-- 5. TOP SELLING SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-center mb-12 uppercase tracking-wider">TOP SELLING</h2>

        <!-- Product Grid (Responsive: 2 columns on mobile, 4 columns on desktop) -->
        <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:gap-x-8 md:gap-y-12 lg:grid-cols-4">
            
            <?php foreach ($topSelling as $product): ?>
                <!-- Single Product Card -->
                <div class="flex flex-col text-center group cursor-pointer">
                    <!-- Image Area -->
                    <div class="product-image-bg rounded-xl p-4 mb-4 overflow-hidden h-[300px] flex items-center justify-center">
                        <img src="<?php echo $product['img']; ?>" 
                             alt="<?php echo $product['name']; ?>" 
                             class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-105"
                             onerror="this.onerror=null;this.src='https://placehold.co/300x400/cccccc/333333?text=Image+Missing';"
                        >
                    </div>

                    <!-- Details -->
                    <p class="text-base font-semibold text-gray-800 mb-1 leading-snug hover:underline"><?php echo $product['name']; ?></p>
                    
                    <!-- Rating -->
                    <div class="flex justify-center items-center mb-2">
                        <?php echo renderStars($product['rating']); ?>
                    </div>
                    
                    <!-- Prices -->
                    <div class="flex justify-center items-center space-x-2 font-bold text-lg">
                        <p class="text-black"><?php echo $product['price']; ?></p>
                        <?php if ($product['original_price']): ?>
                            <p class="text-gray-400 line-through font-normal text-base"><?php echo $product['original_price']; ?></p>
                        <?php endif; ?>
                        <?php if ($product['discount']): ?>
                            <span class="text-red-500 bg-red-100 px-2 py-0.5 text-xs font-semibold rounded-full"><?php echo $product['discount']; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-block border border-gray-300 px-8 py-3 rounded-full text-sm font-medium hover:bg-gray-100 transition">View All</a>
        </div>
    </section>
    
    <!-- 6. BROWSE BY DRESS STYLE SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="dress-style-section">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-center mb-12 uppercase tracking-wider">BROWSE BY DRESS STYLE</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                
                <?php foreach ($dressStyles as $style): ?>
                    <!-- Style Card -->
                    <a href="<?php echo $style['link']; ?>" class="style-card block rounded-xl overflow-hidden relative aspect-square">
                        <!-- Background Image -->
                        <img src="<?php echo $style['img']; ?>" 
                             alt="<?php echo $style['name']; ?>" 
                             class="absolute inset-0 w-full h-full object-cover opacity-90 transition duration-300 hover:opacity-100"
                             onerror="this.onerror=null;this.src='https://placehold.co/400x500/F0F0F0/333333?text=Style+Image';"
                        >
                        
                        <!-- Text Overlay -->
                        <div class="absolute top-4 left-4 text-white text-xl md:text-2xl font-semibold z-10">
                            <!-- Using a simple text shadow for visibility over light images -->
                            <p style="text-shadow: 1px 1px 4px rgba(0,0,0,0.8);"><?php echo $style['name']; ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
    
    <!-- 7. CUSTOMER TESTIMONIALS SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl sm:text-4xl font-extrabold uppercase tracking-wider">OUR HAPPY CUSTOMERS</h2>
            <!-- Navigation arrows (non-functional placeholders) -->
            <div class="hidden sm:flex space-x-4">
                <button class="w-10 h-10 border border-gray-300 rounded-full flex items-center justify-center text-lg hover:bg-gray-100 transition" aria-label="Previous Review">&larr;</button>
                <button class="w-10 h-10 border border-gray-300 rounded-full flex items-center justify-center text-lg hover:bg-gray-100 transition" aria-label="Next Review">&rarr;</button>
            </div>
        </div>
        
        <!-- Testimonial Grid (Responsive for scrolling or display) -->
        <div class="flex overflow-x-scroll snap-x snap-mandatory pb-4 space-x-4 md:grid md:grid-cols-3 md:gap-6 md:space-x-0">
            
            <?php foreach ($testimonials as $testimonial): ?>
                <!-- Single Testimonial Card -->
                <div class="testimonial-card snap-center flex-shrink-0 w-80 md:w-full">
                    <!-- Stars -->
                    <div class="flex items-center space-x-0.5 mb-3">
                        <?php echo renderReviewStars($testimonial['rating']); ?>
                    </div>
                    
                    <!-- Name & Verified Checkmark -->
                    <p class="text-lg font-bold flex items-center mb-2">
                        <?php echo $testimonial['name']; ?>
                        <?php if ($testimonial['verified']): ?>
                            <svg class="w-4 h-4 text-green-500 ml-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <?php endif; ?>
                    </p>
                    
                    <!-- Review Text -->
                    <p class="text-gray-600 text-sm italic line-clamp-4"><?php echo $testimonial['review']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- 8. NEWSLETTER & FOOTER CONTAINER -->
    <footer class="bg-gray-50 pt-16">
        <!-- Newsletter Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24">
            <div class="newsletter-section p-10 md:p-16 rounded-xl text-white flex flex-col lg:flex-row justify-between items-center space-y-8 lg:space-y-0 lg:space-x-10">
                <h3 class="text-3xl md:text-4xl font-extrabold uppercase leading-tight max-w-sm text-center lg:text-left">
                    STAY UP TO DATE ABOUT OUR LATEST OFFERS
                </h3>
                
                <form class="flex flex-col sm:flex-row sm:space-x-4 w-full max-w-lg">
                    <input type="email" placeholder="Enter your email address" class="w-full sm:w-2/3 p-4 rounded-full text-black mb-4 sm:mb-0 focus:outline-none focus:ring-2 focus:ring-white transition" required>
                    <button type="submit" class="w-full sm:w-1/3 p-4 bg-white text-black font-semibold rounded-full hover:bg-gray-200 transition">
                        Subscribe to Newsletter
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Footer Links -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-10">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-10 border-b border-gray-200 pb-10 mb-8">
                
                <!-- Col 1: Logo & Social -->
                <div>
                    <div class="text-3xl font-black mb-4">SHOP.<span class="text-gray-500">CO</span></div>
                    <p class="text-sm text-gray-600 mb-6 max-w-[200px]">
                        We have clothes that suits your style and which you're proud to wear. From women to men.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" aria-label="Twitter" class="social-icon icon-twitter bg-gray-600 hover:bg-black p-2 rounded-full transition"></a>
                        <a href="#" aria-label="Instagram" class="social-icon icon-instagram bg-gray-600 hover:bg-black p-2 rounded-full transition"></a>
                        <a href="#" aria-label="Facebook" class="social-icon icon-facebook bg-gray-600 hover:bg-black p-2 rounded-full transition"></a>
                        <a href="#" aria-label="GitHub" class="social-icon icon-github bg-gray-600 hover:bg-black p-2 rounded-full transition"></a>
                    </div>
                </div>

                <!-- Col 2-5: Nav Links -->
                <?php
                $footerLinks = [
                    'COMPANY' => ['About', 'Features', 'Works', 'Career'],
                    'HELP' => ['Customer Support', 'Delivery Details', 'Terms & Conditions', 'Privacy Policy'],
                    'FAQ' => ['Account', 'Manage Deliveries', 'Orders', 'Payments'],
                    'RESOURCES' => ['Free Ebooks', 'Development Tutorial', 'How to - Blog', 'Youtube Playlist'],
                ];
                foreach ($footerLinks as $title => $links):
                ?>
                    <div>
                        <h4 class="font-bold text-gray-800 mb-4"><?php echo $title; ?></h4>
                        <ul class="space-y-3">
                            <?php foreach ($links as $link): ?>
                                <li><a href="#" class="text-sm text-gray-600 hover:text-black transition"><?php echo $link; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Copyright and Payment Logos -->
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600 space-y-4 md:space-y-0">
                <p>Shop.co © 2000-2023, All Rights Reserved</p>
                <div class="flex space-x-2">
                    <!-- Placeholder Payment Icons -->
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Visa-Logo.png" alt="Visa" class="h-6">
                    <img src="https://pngimg.com/uploads/mastercard/mastercard_PNG23.png" alt="Mastercard" class="h-6">
                    <img src="https://logos-marcas.com/wp-content/uploads/2020/04/PayPal-s%C3%ADmbolo.png" alt="PayPal" class="h-6">
                    <img src="https://iconape.com/wp-content/uploads/1/12/Apple-Pay-Logo-0%D9%A4.png" alt="Apple Pay" class="h-6">
                    <img src="https://static.vecteezy.com/system/resources/previews/017/221/853/original/google-pay-logo-transparent-free-png.png" alt="Google Pay" class="h-6">
                </div>
            </div>
        </div>
    </footer>


    

</body>
</html>