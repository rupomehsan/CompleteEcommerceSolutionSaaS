/**
 * MlmCommission Module Setup Configuration
 *
 * This file contains all configuration for the MlmCommission module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "MlmCommission";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "mlm-commission",
    store_prefix: "mlm-commission",
    route_prefix: "MlmCommission",
    route_path: "mlm-commission",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "mlm-commission-view",
        details: "mlm-commission-details",
        create: "mlm-commission-create",
        edit: "mlm-commission-edit",
        delete: "mlm-commission-delete",
        import: "mlm-commission-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "mlm-commissions",

    // Field Selection for API requests
    select_fields: [
        "id",
        "order_id",
            "buyer_id",
            "referrer_id",
            "level",
            "commission_amount",
            "percentage_used",
            "commission_status",
            "notes",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "level",
            "commission_amount",
            "percentage_used",
            "commission_status",
            "notes",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "Order",
            "Buyer",
            "Referrer",
            "level",
            "commission_amount",
            "percentage_used",
            "commission_status",
            "notes",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "order_id",
            "buyer_id",
            "referrer_id",
            "level",
            "commission_amount",
            "percentage_used",
            "commission_status",
            "notes",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "order_id",
            "buyer_id",
            "referrer_id",
            "level",
            "commission_amount",
            "percentage_used",
            "commission_status",
            "notes",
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
