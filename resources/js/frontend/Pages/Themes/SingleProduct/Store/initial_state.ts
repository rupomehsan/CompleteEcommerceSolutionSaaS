export const initialState = {
    siteData: {
        name: 'Priyo Software',
        shortDescription: '' as string,
        marqueeText: '' as string,
        logoUrl: null as string | null,
        phone: '01711-123456',
        address: 'ঢাকা, বাংলাদেশ',
        hours: 'সকাল ১০টা – রাত ১০টা · প্রতিদিন খোলা',
        facebook:  '' as string,
        instagram: '' as string,
        twitter:   '' as string,
        linkedin:  '' as string,
        youtube:   '' as string,
        metaTitle:       '' as string,
        metaDescription: '' as string,
        metaKeywords:    '' as string,
        ogImage:         '' as string,
        canonicalUrl:    '' as string,
        robots:          'index, follow' as string,
    },

    hero: {} as Record<string, any>,
    heroStyle: {} as Record<string, string>,
    videoBottomText: {} as Record<string, any>,
    productGallerySettings: {} as Record<string, any>,
    productGalleryItems: [] as { image: string; tag_text: string; product_code: string }[],
    atAGlanceStats: [] as { value: string; label: string }[],
    productDetails: {} as Record<string, any>,
    productDetailFeatures: [] as { icon: string; text: string }[],
    benefitCards: [] as { icon: string; title: string; desc: string }[],
    trustStripItems: [] as { icon: string; text: string }[],
    comboPrice: {} as Record<string, any>,
    priceHighlight: {} as Record<string, any>,
    productUseBenefits: {} as Record<string, any>,
    howToGet: {} as Record<string, any>,
    orderFormSettings: {} as Record<string, any>,
    whyFromUs: {} as Record<string, any>,
    orderGuide: {} as Record<string, any>,
    faqHeader: {} as Record<string, any>,

    contentVisibility: {} as Record<string, boolean>,
    pageLoading: true as boolean,

    activeNav: 'home',
    messengerUrl: 'https://m.me/',
    whatsappUrl: 'https://wa.me/',
    whatsappNumber: '',

    menu: [] as any[],
    categories: [] as { id: string; name: string }[],
    childCategoriesMap: {} as Record<string, { id: string; name: string }[]>,
    activeParentId: null as string | null,
    currentCategory: 'all',
    productsLoading: true,

    cart: {} as Record<number, number>,
    cartOpen: false,
    cartBump: false,

    testimonials: [] as any[],
    slCurrent: 0,
    slTouchStartX: 0,
    avatarGradients: [
        'linear-gradient(135deg, #f8bbd0, #e63946)',
        'linear-gradient(135deg, #bbdefb, #1565c0)',
        'linear-gradient(135deg, #c8e6c9, #2e7d32)',
        'linear-gradient(135deg, #ffe0b2, #e65100)',
        'linear-gradient(135deg, #e1bee7, #6a1b9a)',
        'linear-gradient(135deg, #b2dfdb, #00796b)',
    ],

    ofShip: null as number | null,
    orderForm: { name: '', phone: '', address: '', notes: '' } as {
        name: string; phone: string; address: string; notes: string;
    },

    promoCode: '',
    promoLoading: false,
    promoMsg: '',
    promoApplied: false,
    promoDiscount: 0,
    promoCodeApplied: '',

    modalOpen: false,
    orderSuccess: false,
    modal: { name: '', phone: '', address: '', note: '', shipping: null } as {
        name: string; phone: string; address: string; note: string; shipping: number | null;
    },

    orderSubmitting: false,
    // Shown instead of the form after a successful order (thank-you panel)
    orderDone: null as null | { number: string; total: number; name: string; phone: string },

    toastMsg: '',
    toastVisible: false,

    shippingOptions: [
        { value: 60,  label: 'ঢাকার ভেতরে — ৳ ৬০' },
        { value: 120, label: 'ঢাকার বাইরে — ৳ ১২০' },
    ] as { value: number; label: string }[],

    emojis: ['🍛', '🍕', '🍔', '🍜', '🥗', '🍗', '🥩', '🍲', '🧆', '🍮', '🌮', '🍟'],
};
