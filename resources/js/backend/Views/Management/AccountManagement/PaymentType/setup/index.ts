/**
 * PaymentType Module Setup Configuration
 *
 * This file contains all configuration for the PaymentType module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "PaymentType";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "payment-type",
    store_prefix: "payment-type",
    route_prefix: "PaymentType",
    route_path: "payment-type",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "payment-type-view",
        details: "payment-type-details",
        create: "payment-type-create",
        edit: "payment-type-edit",
        delete: "payment-type-delete",
        import: "payment-type-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "payment-types",

    // Field Selection for API requests
    select_fields: [
        "id",
        "payment_type",
            "payment",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "payment_type",
            "payment",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "payment_type",
            "payment",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "payment_type",
            "payment",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "payment_type",
            "payment",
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
