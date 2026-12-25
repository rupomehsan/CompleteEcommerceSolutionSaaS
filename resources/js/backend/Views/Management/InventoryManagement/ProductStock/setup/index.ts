/**
 * ProductStock Module Setup Configuration
 *
 * This file contains all configuration for the ProductStock module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "ProductStock";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "product-stock",
    store_prefix: "product-stock",
    route_prefix: "ProductStock",
    route_path: "product-stock",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "product-stock-view",
        details: "product-stock-details",
        create: "product-stock-create",
        edit: "product-stock-edit",
        delete: "product-stock-delete",
        import: "product-stock-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "product-stocks",

    // Field Selection for API requests
    select_fields: [
        "id",
        "product_id",
            "product_warehouse_id",
            "product_warehouse_room_id",
            "product_warehouse_room_carton_id",
            "product_supplier_id",
            "product_purchase_order_id",
            "date",
            "qty",
            "purchase_price",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "date",
            "qty",
            "purchase_price",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "Product",
            "Product Warehouse",
            "Product Warehouse Room",
            "Product Warehouse Room Carton",
            "Product Supplier",
            "Product Purchase Order",
            "date",
            "qty",
            "purchase_price",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "product_id",
            "product_warehouse_id",
            "product_warehouse_room_id",
            "product_warehouse_room_carton_id",
            "product_supplier_id",
            "product_purchase_order_id",
            "date",
            "qty",
            "purchase_price",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "product_id",
            "product_warehouse_id",
            "product_warehouse_room_id",
            "product_warehouse_room_carton_id",
            "product_supplier_id",
            "product_purchase_order_id",
            "date",
            "qty",
            "purchase_price",
        "status",
        "created_at",
    ],

    // UI Labels and Titles
    layout_title: prefix + " Management",
    page_title: `${prefix} Management`,
    all_page_title: "All " + prefix,
    details_page_title: "Details " + prefix,
    create_page_title: "Create " + prefix,
    edit_page_title: "Edit " + prefix,
};

export default setup;
