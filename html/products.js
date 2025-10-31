const PRODUCTS = {
    // Special Offers
    'sale1': {
        name: 'iPhone 14 Pro (عرض)',
        price: 18440.00,
        originalPrice: 39637.78,
        description: 'كاميرا 48MP ونظام Dynamic Island المبتكر.',
        specs: { storage: '128GB', color: '# ' },
        images: [
            '/photo/iphone 14 pro/qvoove-ma-edited-image (1).png',
            '/photo/iphone 14 pro/image_2.png',
            '/photo/iphone 14 pro/image_3.png',
            '/photo/iphone 14 pro/image_4.png',
            '/photo/iphone 14 pro/image_5.png'
        ]
    },
    'sale2': {
        name: 'iPhone 13 (عرض)',
        price: 25800.78,
        originalPrice: 27650.78,
        description: 'نظام كاميرا مزدوجة هو الأكثر تطوراً.',
        specs: { storage: '128GB', color: 'أخضر' },
        images: [
            'https://placehold.co/600x400/a9a9a9/ffffff/png?text=iPhone+13',
            'https://placehold.co/600x400/adddce/000000/png?text=Side'
        ]
    },

    // Regular Products
    'prod1': {
        name: 'iPhone 15 Pro',
        price: 46089.78,
        description: 'أحدث إصدار من iPhone مع كاميرا احترافية وشاشة ProMotion.',
        specs: { storage: '128GB', color: 'تيتانيوم طبيعي' ,battery : "100%"},
        images: [
            '/photo/iphone 15 pro/i1.png',
            '/photo/iphone 15 pro/image_2.png',
            '/photo/iphone 15 pro/image_3.png',
            '/photo/iphone 15 pro/image_4.png',
            '/photo/iphone 15 pro/image_5.png',
            
        ]
    },
    'prod2': {
        name: 'iPhone 15',
        price: 35029.78,
        description: 'أداء قوي وتصميم أنيق مع نظام كاميرا مزدوجة متطور.',
        specs: { storage: '128GB', color: 'أزرق فاتح' },
        images: [
            '/photo/iphone 15/i5nrmal.png',
            '/photo/iphone 15/image_1.png',
            '/photo/iphone 15/image_3.png',
            '/photo/iphone 15/image_4.png',
            '/photo/iphone 15/image_5.png',
            '/photo/iphone 15/image_6.png'
        ]
    },
    'prod3': {
        name: 'iPhone SE',
        price: 20277.78,
        description: 'قوة شريحة A15 Bionic في تصميم صغير ومحبوب.',
        specs: { storage: '64GB', color: 'أحمر' },
        images: [
            '/photo/iphone se/se1.png',
            '/photo/iphone se/image_2.png',
            '/photo/iphone se/image_3.png',
            '/photo/iphone se/image_4.png',
            
        ]
        },
    'prod4': {
        name: 'iPhone 15 pro max',
        price: 52544.78,
        description: 'فوة و اناقة و هيبة ',
        specs: { storage: '512GB', color: 'اسود' },
        images: [
            '/photo/iphone 15 pro max/promax1.png',
            '/photo/iphone 15 pro max/image_1.png',
            '/photo/iphone 15 pro max/image_3.png',
            '/photo/iphone 15 pro max/image_4.png',
            '/photo/iphone 15 pro max/image_5.png',
            '/photo/iphone 15 pro max/image_7.png'
            
        ]
    },
          
    'prod5': {
        name: 'iPhone 11 pro',
        price: 17518,
        description: '  فوة و اناقة و هيبة مع الاداء العالي و السرعة الفائقة و الثمن المناسب',
        specs: { storage: '512GB', color: 'اسود' },
        images: [
           
            '/photo/iphone 11 pro/11pro1.png',
            '/photo/iphone 11 pro/image_1.png',
            '/photo/iphone 11 pro/image_3.png',
            '/photo/iphone 11 pro/image_4.png',
            '/photo/iphone 11 pro/image_5.png',
            '/photo/iphone 11 pro/image_6.png',
            '/photo/iphone 11 pro/image_7.png',
            '/photo/iphone 11 pro/image_8.png'
            
        ]
    },
    
          
    'prod6': {
        price: 57150.78,
        description: '  فوة و اناقة و هيبة مع الاداء العالي و السرعة الفائقة و الثمن المناسب',
        specs: { storage: '512GB', color: 'اسود' },
        images: [
           
            '/photo/iphone x/x1.png',
            '/photo/iphone 11 pro/image_1.png',
            '/photo/iphone 11 pro/image_3.png',
            '/photo/iphone 11 pro/image_4.png',
            '/photo/iphone 11 pro/image_5.png',
            '/photo/iphone 11 pro/image_6.png',
            '/photo/iphone 11 pro/image_7.png',
            '/photo/iphone 11 pro/image_8.png'
            
        ]
    },
    'lap1': {
        name: 'MacBook Pro 14',
        price: 92190.78,
        description: 'شريحة M3 Pro، أداء للمحترفين.',
        specs: { storage: '512GB', ram: '18GB' },
        images: [
            'https://placehold.co/600x400/9a9a9a/ffffff/png?text=MacBook+Pro',
            'https://placehold.co/600x400/8a8a8a/ffffff/png?text=Side'
        ]
    },
    'lap2': {
        name: 'MacBook Air 13',
        price: 42390.78,
        description: 'شريحة M2، تصميم نحيف وقوي.',
        specs: { storage: '256GB', ram: '8GB' },
        images: [
            'https://placehold.co/600x400/b7b7b7/000000/png?text=MacBook+Air',
            'https://placehold.co/600x400/c7c7c7/000000/png?text=Side'
        ]
    },
    'watch1': {
        name: 'Apple Watch Ultra 2',
        price: 32250.78,
        description: 'مغامرة جديدة، شاشة أكثر سطوعاً.',
        specs: { size: '49mm', connectivity: 'GPS + Cellular' },
        images: [
            'https://placehold.co/600x400/1a1a1a/ffffff/png?text=Watch+Ultra+2',
            'https://placehold.co/600x400/2a2a2a/ffffff/png?text=Side'
        ]
    },
    'watch2': {
        name: 'Apple Watch Series 9',
        price: 16580.78,
        description: 'أكثر ذكاءً، صحة، وإشراقاً.',
        specs: { size: '45mm', connectivity: 'GPS' },
        images: [
            'https://placehold.co/600x400/de3163/ffffff/png?text=Watch+Series+9',
            'https://placehold.co/600x400/ff69b4/ffffff/png?text=Side'
        ]
    },
    'hp1': {
        name: 'AirPods Pro (2nd gen)',
        price: 9210.78,
        description: 'صوت متكيف، تجربة استماع شخصية.',
        specs: { case: 'MagSafe Charging Case (USB-C)' },
        images: [
            'https://placehold.co/600x400/efefef/000000/png?text=AirPods+Pro',
            'https://placehold.co/600x400/f9f9f9/000000/png?text=Case'
        ]
    },
    'hp2': {
        name: 'AirPods Max',
        price: 22120.78,
        description: 'صوت عالي الدقة، تصميم مذهل.',
        specs: { color: 'Sky Blue' },
        images: [
            'https://placehold.co/600x400/dcdcdc/000000/png?text=AirPods+Max',
            'https://placehold.co/600x400/87ceeb/000000/png?text=Cushion'
        ]
    }
};