import axios from "axios";

/**
 * Platform admin API client (Sanctum bearer token in localStorage,
 * separate from the shop admin's "auth_token").
 */
export const TOKEN_KEY = "platform_token";

const api = axios.create({ baseURL: location.origin + "/api/platform/" });

api.interceptors.request.use((config) => {
  const token = localStorage.getItem(TOKEN_KEY);
  if (token) config.headers.Authorization = `Bearer ${token}`;
  config.headers.Accept = "application/json";
  return config;
});

api.interceptors.response.use(
  (r) => r,
  (error) => {
    if (error.response?.status === 401 && !error.config.url.endsWith("login")) {
      localStorage.removeItem(TOKEN_KEY);
      location.hash = "#/login";
    }
    return Promise.reject(error);
  }
);

/** First readable error message from a failed request. */
export function errorMessage(error) {
  const d = error?.response?.data;
  if (d?.errors) return Object.values(d.errors).flat()[0];
  return d?.message || error?.message || "কিছু একটা সমস্যা হয়েছে";
}

export const taka = (n) => "৳" + Number(n || 0).toLocaleString("en-IN", { maximumFractionDigits: 2 });
export const date = (v) => (v ? new Date(v).toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" }) : "—");

export const STATUS_LABELS = {
  pending: "অপেক্ষমাণ", trialing: "ট্রায়াল", active: "চালু", past_due: "বকেয়া",
  suspended: "সাসপেন্ড", cancelled: "বাতিল", unpaid: "অপরিশোধিত", paid: "পরিশোধিত", void: "বাতিল", failed: "ব্যর্থ",
};

export default api;
