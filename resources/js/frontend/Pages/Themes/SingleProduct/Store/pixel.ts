// Pixel events of the single-product page. Pixels themselves are loaded by the shared marketing
// runtime (Shared/marketing.js) from Marketing → Pixels & tracking; "Purchase" is sent there too.
// @ts-ignore (plain JS module)
import { trackWhenReady } from '../../../../Shared/marketing.js';

/** Kept for the theme store; the shared runtime already loads every pixel. */
export function initPixel(_id?: string | null): void {}

export function track(event: string, data: Record<string, any> = {}, eventId?: string): void {
    trackWhenReady(event, data, eventId);
}

const once = new Set<string>();

/** Fire an event only once per page view (e.g. InitiateCheckout on the first order click). */
export function trackOnce(event: string, data: Record<string, any> = {}): void {
    if (once.has(event)) return;
    once.add(event);
    track(event, data);
}
