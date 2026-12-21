/**
 * Where this panel runs: "platform" on the main domain, otherwise "shop".
 * Set by the server (BackendController), so it can't change inside a session.
 */
export const is_platform = document.querySelector('meta[name="app-context"]')?.content === "platform";

/**
 * A shop's admin shown inside the platform panel. The platform's bar chooses the
 * shop there, so the shop always runs on its own plan: no package preview.
 */
export const is_framed = window.self !== window.top;
