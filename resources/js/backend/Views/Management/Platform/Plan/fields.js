/** config/packages.php */
export const PACKAGES = { basic: "Basic", medium: "Medium", pro: "Professional" };

/** plans.limits: numbers (empty = unlimited) and on/off features */
export const LIMITS = [
  { key: "max_products", label: "Products" },
  { key: "max_orders_per_month", label: "Orders a month" },
  { key: "max_staff", label: "Admin users" },
  { key: "storage_mb", label: "Storage (MB)" },
];

export const FEATURES = [
  { key: "custom_domain", label: "Own domain" },
  { key: "remove_branding", label: "No “Powered by” badge" },
  { key: "sms_notifications", label: "SMS notifications" },
];
