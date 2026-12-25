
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
    // Returns a function so templates can call isSectionVisible('key').
    // Defaults to visible (true) until the settings load, or if a key
    // was never seeded, so nothing disappears due to a missing row.
    isSectionVisible: (state: any) => (key: string): boolean => {
        return state.contentVisibility[key] !== false;
    },

    // The page's product (Basic = one product)
    product(state: any): any {
        return state.menu[0] || null;
    },

    discountPct(state: any): number {
        const p = state.menu[0];
        return p && p.oldPrice && p.oldPrice > p.price ? Math.round(((p.oldPrice - p.price) / p.oldPrice) * 100) : 0;
    },

    // Average star rating of the published reviews, for the hero
    rating(state: any): { avg: number; count: number } {
        const rated = state.testimonials.map((t: any) => Number(t.rating)).filter((r: number) => r > 0);
        const avg = rated.length ? rated.reduce((a: number, b: number) => a + b, 0) / rated.length : 0;
        return { avg: Math.round(avg * 10) / 10, count: state.testimonials.length };
    },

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
        return state.menu.filter((m: any) => (state.cart[m.id] || 0) > 0);
    },

    cartItemCount(state: any): number {
        return Object.values(state.cart as Record<number, number>).reduce((a, b) => a + b, 0);
    },

    cartTotal(state: any): number {
        return state.menu.reduce(
            (sum: number, item: any) => sum + (state.cart[item.id] || 0) * item.price,
            0,
        );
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
        const slides: any[][] = state.testimonials.map((t: any) => [t]);
        return slides.length
            ? slides
            : [[{ customer_name: 'রিভিউ নেই', testimonial_text: 'এই মুহূর্তে কোনো রিভিউ পাওয়া যায়নি।', rating: 5 }]];
    },

    slTotal(state: any): number {
        return state.testimonials.length || 1;
    },

    ofGrandTotal(state: any): number {
        const total = state.menu.reduce(
            (sum: number, item: any) => sum + (state.cart[item.id] || 0) * item.price,
            0,
        );
        return Math.max(0, total + (state.ofShip ?? 0) - state.promoDiscount);
    },
};
