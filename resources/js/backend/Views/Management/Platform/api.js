import axios from "axios";

/**
 * Platform admin API client. Uses its own Sanctum token ("platform_token"),
 * never the shop admin's "auth_token": the two logins open different doors.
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
      location.href = "/login";
    }
    return Promise.reject(error);
  }
);

/** First readable error message from a failed request. */
export function errorMessage(error) {
  const d = error?.response?.data;
  if (d?.errors) return Object.values(d.errors).flat()[0];
  return d?.message || error?.message || "Something went wrong. Please try again.";
}

/** One-time login address of a shop's admin, as its owner. Every use is in the audit log. */
export const shop_admin_url = async (id) => (await api.post(`tenants/${id}/impersonate`)).data.data.url;

export const taka = (n) => "৳" + Number(n || 0).toLocaleString("en-IN", { maximumFractionDigits: 2 });
export const date = (v) => (v ? new Date(v).toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" }) : "—");

export default api;
