<?php
/**
 * Catalog of Indian Ladies' Suits
 * Includes verified web images, categories, fabrics, and styling details.
 */

function getProductsCatalog(): array {
    return [
        1 => [
            'id' => 1,
            'name' => 'Royal Crimson Velvet Anarkali Suit Set',
            'slug' => 'royal-crimson-velvet-anarkali-suit',
            'category' => 'Anarkali Suits',
            'price' => 3999,
            'original_price' => 7999,
            'discount' => 50,
            'badge' => 'Bestseller',
            'fabric' => 'Micro Velvet & Organza',
            'work' => 'Intricate Gold Zari & Resham Embroidery',
            'color' => 'Crimson Red',
            'color_hex' => '#880808',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'rating' => 4.9,
            'reviews_count' => 148,
            'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'Exude regal charm with this hand-finished royal crimson velvet Anarkali suit. Paired with a scalloped organza dupatta drenched in subtle zari border work and tailored santoon churidar trousers.',
            'features' => [
                'Full length flared Anarkali silhouette (52 inches)',
                'Pre-stitched with soft breathable santoon inner lining',
                'Heavily embroidered neckline with sequin hand-detailing',
                'Includes 2.5m scalloped organza dupatta & churidar',
                'Dry clean recommended'
            ]
        ],
        2 => [
            'id' => 2,
            'name' => 'Emerald Green Chanderi Silk Straight Salwar Suit',
            'slug' => 'emerald-green-chanderi-silk-salwar-suit',
            'category' => 'Salwar Kameez',
            'price' => 2899,
            'original_price' => 5499,
            'discount' => 47,
            'badge' => 'Trending',
            'fabric' => 'Chanderi Pure Silk',
            'work' => 'Gotta Patti & Foil Threadwork',
            'color' => 'Emerald Green',
            'color_hex' => '#097969',
            'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            'rating' => 4.8,
            'reviews_count' => 96,
            'image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'A statement Pakistani-style straight cut kurta crafted from lustrous Chanderi silk in majestic emerald green, complemented by cigarette pants and a contrast banarasi weave dupatta.',
            'features' => [
                'Straight cut calf-length kurta with side slits',
                'Pure Chanderi silk with rich natural luster',
                'Comfort-fit straight cigarette pants with elasticated back',
                'Jacquard woven dupatta with tassel edges',
                'Ideal for weddings, sangeet, and festive celebrations'
            ]
        ],
        3 => [
            'id' => 3,
            'name' => 'Mustard Haldi Festive Georgette Sharara Set',
            'slug' => 'mustard-haldi-festive-sharara-set',
            'category' => 'Sharara Sets',
            'price' => 3499,
            'original_price' => 6999,
            'discount' => 50,
            'badge' => 'Festive Special',
            'fabric' => 'Fox Georgette & Crepe',
            'work' => 'Mirror Foil Work & Thread Embroidery',
            'color' => 'Mustard Yellow',
            'color_hex' => '#E1AD01',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'rating' => 4.9,
            'reviews_count' => 112,
            'image' => 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'The quintessential Haldi and Mehendi festive pick. Features a short embellished peplum kurta matched with an ultra-flared 3-tier pleated sharara and lightweight matching dupatta.',
            'features' => [
                'Tiered ruffled sharara with extra volume flare (gheer)',
                'Angrakha neckline with delicate hanging latkans',
                'Shine-catching mirror foil handwork along hem and border',
                'Crepe comfort lining throughout kurta and pants',
                'Dry clean only'
            ]
        ],
        4 => [
            'id' => 4,
            'name' => 'Rani Pink Lucknowi Chikankari Kurti Pant Set',
            'slug' => 'rani-pink-lucknowi-chikankari-kurti-set',
            'category' => 'Kurti Sets',
            'price' => 2199,
            'original_price' => 4299,
            'discount' => 48,
            'badge' => 'Handcrafted',
            'fabric' => 'Modal Cotton & Chiffon',
            'work' => 'Authentic Lucknowi Chikankari & Mukaish',
            'color' => 'Rani Pink',
            'color_hex' => '#DE3163',
            'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            'rating' => 4.7,
            'reviews_count' => 84,
            'image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'Graceful and timeless. Woven from ultra-soft modal cotton featuring intricate Lucknowi Bakhiya and Phanda stitches embellished with subtle silver mukaish highlights.',
            'features' => [
                'Hand embroidered by skilled Lucknow artisans',
                'Breathable modal cotton suitable for all seasons',
                'Matching palazzo pants with matching hem embroidery',
                'Chiffon dupatta with delicate border lace',
                'Gentle hand wash or dry clean'
            ]
        ],
        5 => [
            'id' => 5,
            'name' => 'Midnight Navy Blue Embroidered Punjabi Patiala Suit',
            'slug' => 'midnight-navy-embroidered-punjabi-patiala-suit',
            'category' => 'Salwar Kameez',
            'price' => 2699,
            'original_price' => 4999,
            'discount' => 46,
            'badge' => 'Classic Heritage',
            'fabric' => 'Heavy Glace Cotton & Chiffon',
            'work' => 'Phulkari-Inspired Multi-Color Threadwork',
            'color' => 'Navy Blue',
            'color_hex' => '#000080',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'rating' => 4.8,
            'reviews_count' => 77,
            'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'A celebratory traditional Punjabi salwar suit. Short straight kurta paired with a deep pleated full Patiala salwar, complete with a heavily embroidered Phulkari style dupatta.',
            'features' => [
                'Authentic 3-meter full pleat royal Patiala salwar',
                'Contrast threadwork neckline with potli buttons',
                'Dual-tone chiffon dupatta with mirror lace',
                'Pure high-grade glazed cotton for long-lasting sheen'
            ]
        ],
        6 => [
            'id' => 6,
            'name' => 'Pastel Mint Green Floral Organza Anarkali Set',
            'slug' => 'pastel-mint-green-organza-anarkali-set',
            'category' => 'Anarkali Suits',
            'price' => 3699,
            'original_price' => 6999,
            'discount' => 47,
            'badge' => 'New Arrival',
            'fabric' => 'Pure Organza & Silk Crepe',
            'work' => 'Digital Floral Print & Cutdana Borders',
            'color' => 'Pastel Mint',
            'color_hex' => '#98FF98',
            'sizes' => ['S', 'M', 'L', 'XL'],
            'rating' => 4.9,
            'reviews_count' => 62,
            'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'Dreamy and ethereal. Crafted from lightweight translucent organza adorned with poetic pastel blossoms and scalloped border embroidery. Perfect for daytime wedding receptions and garden soirees.',
            'features' => [
                'Bespoke digital watercolor botanical prints',
                'Delicate hand-sewn cutdana and pearl border work',
                'Includes fitted silk lycra stretch churidar pants',
                'Coordinated lightweight printed organza dupatta'
            ]
        ],
        7 => [
            'id' => 7,
            'name' => 'Plum Violet Banarasi Brocade Party Wear Suit',
            'slug' => 'plum-violet-banarasi-brocade-party-wear-suit',
            'category' => 'Party Wear',
            'price' => 4499,
            'original_price' => 8999,
            'discount' => 50,
            'badge' => 'Luxury Royal',
            'fabric' => 'Pure Banarasi Katan Silk',
            'work' => 'Real Antique Gold Zari Weave',
            'color' => 'Plum Purple',
            'color_hex' => '#4A0E4E',
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'rating' => 5.0,
            'reviews_count' => 105,
            'image' => 'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'Pure Banarasi heritage translated into a contemporary party wear silhouette. Rich plum silk woven with intricate golden floral jaal motifs and tailored straight trousers.',
            'features' => [
                'Authentic Banarasi handloom woven motifs',
                'Heavy antique gold zari brocade work',
                'Pure silk tissue contrast dupatta with heavy pallu borders',
                'Signature heirloom piece meant to be cherished for years'
            ]
        ],
        8 => [
            'id' => 8,
            'name' => 'Ivory & Gold Gotta Patti Angrakha Sharara',
            'slug' => 'ivory-gold-gotta-patti-angrakha-sharara',
            'category' => 'Sharara Sets',
            'price' => 3799,
            'original_price' => 7499,
            'discount' => 49,
            'badge' => 'Bridal Trousseau',
            'fabric' => 'Georgette & Chanderi Silk',
            'work' => 'Rajasthan Gotta Patti & Sequin Applique',
            'color' => 'Ivory Cream',
            'color_hex' => '#FFFFF0',
            'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            'rating' => 4.9,
            'reviews_count' => 93,
            'image' => 'https://images.unsplash.com/photo-1566737236500-c8ac43014a67?auto=format&fit=crop&w=900&q=80',
            'gallery' => [
                'https://images.unsplash.com/photo-1566737236500-c8ac43014a67?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?auto=format&fit=crop&w=900&q=80'
            ],
            'description' => 'A royal ivory masterpiece featuring an asymmetric Angrakha tie-up kurti ornamented with pure silver-gold gota ribbons and paired with a magnificent pleated flare sharara.',
            'features' => [
                'Side tie-up Angrakha style with handcrafted tassels',
                'Opulent Rajasthani gotta patti geometry work',
                'Double-flared sharara with inner can-can support',
                'Ivory georgette dupatta with 4-side gotta borders'
            ]
        ]
    ];
}

function getProductById(int $id): ?array {
    $catalog = getProductsCatalog();
    return $catalog[$id] ?? null;
}

function getCategories(): array {
    return [
        'All' => 'All Collections',
        'Anarkali Suits' => 'Anarkali Suits',
        'Salwar Kameez' => 'Salwar Kameez',
        'Sharara Sets' => 'Sharara Sets',
        'Kurti Sets' => 'Kurti Sets',
        'Party Wear' => 'Party Wear'
    ];
}

