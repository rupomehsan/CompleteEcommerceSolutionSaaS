/**
 * ProductPurchaseOrder Module Setup Configuration
 *
 * This file contains all configuration for the ProductPurchaseOrder module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "ProductPurchaseOrder";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "product-purchase-order",
    store_prefix: "product-purchase-order",
    route_prefix: "ProductPurchaseOrder",
    route_path: "product-purchase-order",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "product-purchase-order-view",
        details: "product-purchase-order-details",
        create: "product-purchase-order-create",
        edit: "product-purchase-order-edit",
        delete: "product-purchase-order-delete",
        import: "product-purchase-order-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "product-purchase-orders",

    // Field Selection for API requests
    select_fields: [
        "id",
        "product_warehouse_id",
            "product_warehouse_room_id",
            "product_warehouse_room_carton_id",
            "product_supplier_id",
            "product_purchase_quotation_id",
            "code",
            "reference",
            "date",
            "order_status",
            "payment_status",
            "subtotal",
            "discount_type",
            "discount_amount",
            "calculated_discount_amount",
            "other_charge_type",
            "other_charge_percentage",
            "other_charge_amount",
            "round_off",
            "total",
            "note",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "code",
            "reference",
            "date",
            "order_status",
            "payment_status",
            "subtotal",
            "discount_type",
            "discount_amount",
            "calculated_discount_amount",
            "other_charge_type",
            "other_charge_percentage",
            "other_charge_amount",
            "round_off",
            "total",
            "note",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "Product Warehouse",
            "Product Warehouse Room",
            "Product Warehouse Room Carton",
            "Product Supplier",
            "Product Purchase Quotation",
            "code",
            "reference",
            "date",
            "order_status",
            "payment_status",
            "subtotal",
            "discount_type",
            "discount_amount",
            "calculated_discount_amount",
            "other_charge_type",
            "other_charge_percentage",
            "other_charge_amount",
            "round_off",
            "total",
            "note",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "product_warehouse_id",
            "product_warehouse_room_id",
            "product_warehouse_room_carton_id",
            "product_supplier_id",
            "product_purchase_quotation_id",
            "code",
            "reference",
            "date",
            "order_status",
            "payment_status",
            "subtotal",
            "discount_type",
            "discount_amount",
            "calculated_discount_amount",
            "other_charge_type",
            "other_charge_percentage",
            "other_charge_amount",
            "round_off",
            "total",
            "note",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "product_warehouse_id",
            "product_warehouse_room_id",
            "product_warehouse_room_carton_id",
            "product_supplier_id",
            "product_purchase_quotation_id",
            "code",
            "reference",
            "date",
            "order_status",
            "payment_status",
            "subtotal",
            "discount_type",
            "discount_amount",
            "calculated_discount_amount",
            "other_charge_type",
            "other_charge_percentage",
            "other_charge_amount",
            "round_off",
            "total",
            "note",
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
