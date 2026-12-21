
function parseHeroLines(description: string): string[] {
    return description
        .replace(/<br\s*\/?>/gi, '\n')
        .replace(/<\/p>/gi, '\n')
        .replace(/<\/li>/gi, '\n')
        .replace(/<\/div>/gi, '\n')
        .replace(/<[^>]+>/g, '')
        .replace(/&nbsp;/g, ' ')
        .replace(/&amp;/g, '&')
        .split('\n')
        .map((l) => l.trim())
        .filter(Boolean);
}

export const getters = {
    heroDescText(state: any): string {
        if (!state.hero.description) return '';
        const lines = parseHeroLines(state.hero.description);
        return lines[0] || '';
    },

    heroBadges(state: any): string[] {
        if (!state.hero.description) return [];
        const lines = parseHeroLines(state.hero.description);
        return lines.length > 1 ? lines.slice(1) : [];
    },

    cartItems(state: any): any[] {
        return Object.entries(state.cart)
            .filter(([, quantity]) => Number(quantity) > 0)
            .flatMap(([cartKey, quantity]) => {
                const [productId] = cartKey.split('::');
                const product = state.menu.find((m: any) => String(m.id) === productId);
                if (!product) return [];
                return [{
                    ...product,
                    cartKey,
                    quantity: Number(quantity),
                    selectedAttributes: state.cartSelections[cartKey] || null,
                }];
            });
    },

    cartItemCount(state: any): number {
        return Object.values(state.cart as Record<number, number>).reduce((a, b) => a + b, 0);
    },

    cartTotal(state: any): number {
        return Object.entries(state.cart).reduce((sum: number, [cartKey, quantity]) => {
            const [productId] = cartKey.split('::');
            const item = state.menu.find((m: any) => String(m.id) === productId);
            return sum + (item ? Number(quantity) * Number(item.price) : 0);
        }, 0);
    },

    filteredMenu(state: any): any[] {
        if (state.currentCategory === 'all') return state.menu;

        // If a parent category is selected, show products from parent + all its children
        const children = (state.childCategoriesMap || {})[state.currentCategory];
        if (children && children.length) {
            const childIds = new Set(children.map((c: any) => String(c.id)));
            return state.menu.filter((m: any) => {
                if (m.categoryId == null) return false;
                return String(m.categoryId) === String(state.currentCategory) || childIds.has(String(m.categoryId));
            });
        }

        // Leaf / child category selected — exact match
        return state.menu.filter((m: any) => {
            if (m.categoryId != null) return String(m.categoryId) === String(state.currentCategory);
            return false;
        });
    },

    testimonialSlides(state: any): any[][] {
        const slides: any[][] = [];
        for (let i = 0; i < state.testimonials.length; i += 2) {
            slides.push(state.testimonials.slice(i, i + 2));
        }
        return slides.length
            ? slides
            : [[{ customer_name: 'রিভিউ নেই', testimonial_text: 'এই মুহূর্তে কোনো রিভিউ পাওয়া যায়নি।', rating: 5 }]];
    },

    slTotal(state: any): number {
        const slides: any[][] = [];
        for (let i = 0; i < state.testimonials.length; i += 2) {
            slides.push(state.testimonials.slice(i, i + 2));
        }
        return slides.length || 1;
    },

    ofGrandTotal(state: any): number {
        const total = Object.entries(state.cart).reduce((sum: number, [cartKey, quantity]) => {
            const [productId] = cartKey.split('::');
            const item = state.menu.find((m: any) => String(m.id) === productId);
            return sum + (item ? Number(quantity) * Number(item.price) : 0);
        }, 0);
        return Math.max(0, total + (Number(state.ofShip) || 0) - state.promoDiscount);
    },
};
