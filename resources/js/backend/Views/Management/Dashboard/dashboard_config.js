/**
 * Dashboard configuration
 * ---------------------------------------------------------------------------
 * The dashboard is driven by this file, so a new project only edits data here
 * (no template changes).
 *
 * To show a new module on the dashboard:
 *   1. Backend: add it to $models in
 *      Modules/Management/Dashboard/Actions/GetAllDashboardData.php
 *        'products' => \Modules\Management\ProductManagement\Product\Database\Models\Model::class,
 *      (add the key to $trend as well to plot it on the growth chart)
 *   2. Frontend: add a card below with the same `key`.
 *
 * Fields
 *   key         stats key returned by the API
 *   label       card title
 *   icon        Font Awesome 6 classes
 *   tone        primary | success | warning | danger | info | violet | neutral
 *   route       route name opened when the card is clicked (optional)
 *   permission  permission slug required to see the item (optional)
 *   packages    show only in these packages, e.g. ["basic"] (optional)
 *
 * A card whose module is closed in the current package (config/packages.php)
 * is hidden automatically through `permission`; use `packages` only for
 * cards that fit one package's layout, e.g. "stock of the product" in Basic.
 */
export default {
  stats: [
    {
      key: "orders",
      label: "Orders",
      icon: "fa-solid fa-receipt",
      tone: "success",
      route: "AllOrder",
      permission: "order-view",
    },
    {
      key: "products",
      label: "Products",
      icon: "fa-solid fa-box",
      tone: "info",
      route: "AllProduct",
      permission: "product-view",
    },
    {
      key: "customers",
      label: "Customers",
      icon: "fa-solid fa-address-book",
      tone: "warning",
      route: "AllCustomer",
      permission: "customer-view",
    },
    {
      key: "users",
      label: "Total users",
      icon: "fa-solid fa-users",
      tone: "primary",
      route: "AllUser",
      permission: "user-view",
    },
    {
      key: "roles",
      label: "Roles",
      icon: "fa-solid fa-user-shield",
      tone: "violet",
      route: "AllRole",
      permission: "role-view",
    },
    {
      key: "blogs",
      label: "Blog posts",
      icon: "fa-regular fa-newspaper",
      tone: "success",
      route: "AllBlog",
      permission: "blog-view",
    },
    {
      key: "blog_categories",
      label: "Categories",
      icon: "fa-regular fa-folder-open",
      tone: "warning",
      route: "AllBlogCategory",
      permission: "blog-category-view",
    },
  ],

  /** Lines on the "Growth" chart: monthly new records for these stats keys. */
  trend: [
    { key: "orders", label: "New orders", tone: "info", fill: false },
    { key: "users", label: "New users", tone: "primary", fill: true },
    { key: "blogs", label: "New posts", tone: "success", fill: false },
  ],

  /** Shortcut tiles in the "Quick actions" card. */
  shortcuts: [
    {
      label: "Add user",
      description: "Create an account",
      icon: "fa-solid fa-user-plus",
      tone: "primary",
      route: "CreateUser",
      permission: "user-create",
    },
    {
      label: "Write a post",
      description: "Publish to the blog",
      icon: "fa-solid fa-pen-to-square",
      tone: "success",
      route: "CreateBlog",
      permission: "blog-create",
    },
    {
      label: "Manage roles",
      description: "Access & permissions",
      icon: "fa-solid fa-user-shield",
      tone: "violet",
      route: "AllRole",
      permission: "role-view",
    },
    {
      label: "Site settings",
      description: "Branding, SEO, mail",
      icon: "fa-solid fa-sliders",
      tone: "warning",
      route: "AdminSiteSettings",
    },
  ],
};
