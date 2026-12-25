/**
 * SmsHistory Module Setup Configuration
 *
 * This file contains all configuration for the SmsHistory module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "SmsHistory";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "sms-history",
    store_prefix: "sms-history",
    route_prefix: "SmsHistory",
    route_path: "sms-history",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "sms-history-view",
        details: "sms-history-details",
        create: "sms-history-create",
        edit: "sms-history-edit",
        delete: "sms-history-delete",
        import: "sms-history-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "sms-histories",

    // Field Selection for API requests
    select_fields: [
        "id",
        "template_id",
            "template_title",
            "template_description",
            "sending_type",
            "individual_contact",
            "sms_receivers",
            "min_order",
            "max_order",
            "min_order_value",
            "max_order_value",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "template_title",
            "template_description",
            "sending_type",
            "individual_contact",
            "sms_receivers",
            "min_order",
            "max_order",
            "min_order_value",
            "max_order_value",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "Template",
            "template_title",
            "template_description",
            "sending_type",
            "individual_contact",
            "sms_receivers",
            "min_order",
            "max_order",
            "min_order_value",
            "max_order_value",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "template_id",
            "template_title",
            "template_description",
            "sending_type",
            "individual_contact",
            "sms_receivers",
            "min_order",
            "max_order",
            "min_order_value",
            "max_order_value",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "template_id",
            "template_title",
            "template_description",
            "sending_type",
            "individual_contact",
            "sms_receivers",
            "min_order",
            "max_order",
            "min_order_value",
            "max_order_value",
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
