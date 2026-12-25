/**
 * SupplierPayment Module Setup Configuration
 *
 * This file contains all configuration for the SupplierPayment module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "SupplierPayment";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "supplier-payment",
    store_prefix: "supplier-payment",
    route_prefix: "SupplierPayment",
    route_path: "supplier-payment",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "supplier-payment-view",
        details: "supplier-payment-details",
        create: "supplier-payment-create",
        edit: "supplier-payment-edit",
        delete: "supplier-payment-delete",
        import: "supplier-payment-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "supplier-payments",

    // Field Selection for API requests
    select_fields: [
        "id",
        "supplier_id",
            "purchasepayment_id",
            "payment_date",
            "payment_type",
            "payment",
            "payment_note",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "purchasepayment_id",
            "payment_date",
            "payment_type",
            "payment",
            "payment_note",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "Supplier",
            "purchasepayment_id",
            "payment_date",
            "payment_type",
            "payment",
            "payment_note",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "supplier_id",
            "purchasepayment_id",
            "payment_date",
            "payment_type",
            "payment",
            "payment_note",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "supplier_id",
            "purchasepayment_id",
            "payment_date",
            "payment_type",
            "payment",
            "payment_note",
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
