/**
 * MlmWithdrawalRequest Module Setup Configuration
 *
 * This file contains all configuration for the MlmWithdrawalRequest module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "MlmWithdrawalRequest";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "mlm-withdrawal-request",
    store_prefix: "mlm-withdrawal-request",
    route_prefix: "MlmWithdrawalRequest",
    route_path: "mlm-withdrawal-request",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "mlm-withdrawal-request-view",
        details: "mlm-withdrawal-request-details",
        create: "mlm-withdrawal-request-create",
        edit: "mlm-withdrawal-request-edit",
        delete: "mlm-withdrawal-request-delete",
        import: "mlm-withdrawal-request-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "mlm-withdrawal-requests",

    // Field Selection for API requests
    select_fields: [
        "id",
        "user_id",
            "processed_by",
            "wallet_transaction_id",
            "amount",
            "payment_method",
            "payment_details",
            "request_status",
            "processed_at",
            "admin_notes",
            "meta",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "amount",
            "payment_method",
            "payment_details",
            "request_status",
            "processed_at",
            "admin_notes",
            "meta",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "User",
            "Processed By",
            "Wallet Transaction",
            "amount",
            "payment_method",
            "payment_details",
            "request_status",
            "processed_at",
            "admin_notes",
            "meta",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "user_id",
            "processed_by",
            "wallet_transaction_id",
            "amount",
            "payment_method",
            "payment_details",
            "request_status",
            "processed_at",
            "admin_notes",
            "meta",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "user_id",
            "processed_by",
            "wallet_transaction_id",
            "amount",
            "payment_method",
            "payment_details",
            "request_status",
            "processed_at",
            "admin_notes",
            "meta",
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
