/**
 * PassiveIncomeContent Module Setup Configuration
 *
 * This file contains all configuration for the PassiveIncomeContent module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "PassiveIncomeContent";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "passive-income-content",
    store_prefix: "passive-income-content",
    route_prefix: "PassiveIncomeContent",
    route_path: "passive-income-content",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "passive-income-content-view",
        details: "passive-income-content-details",
        create: "passive-income-content-create",
        edit: "passive-income-content-edit",
        delete: "passive-income-content-delete",
        import: "passive-income-content-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "passive-income-contents",

    // Field Selection for API requests
    select_fields: [
        "id",
        "header_title",
            "header_subtitle",
            "intro_text",
            "what_is_title",
            "what_is_text",
            "how_title",
            "how_text",
            "seller_code_title",
            "seller_code_text",
            "why_title",
            "why_text",
            "commission_title",
            "commission_table_html",
            "conclusion_text",
            "terms_title",
            "terms_html",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "header_title",
            "header_subtitle",
            "intro_text",
            "what_is_title",
            "what_is_text",
            "how_title",
            "how_text",
            "seller_code_title",
            "seller_code_text",
            "why_title",
            "why_text",
            "commission_title",
            "commission_table_html",
            "conclusion_text",
            "terms_title",
            "terms_html",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "header_title",
            "header_subtitle",
            "intro_text",
            "what_is_title",
            "what_is_text",
            "how_title",
            "how_text",
            "seller_code_title",
            "seller_code_text",
            "why_title",
            "why_text",
            "commission_title",
            "commission_table_html",
            "conclusion_text",
            "terms_title",
            "terms_html",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "header_title",
            "header_subtitle",
            "intro_text",
            "what_is_title",
            "what_is_text",
            "how_title",
            "how_text",
            "seller_code_title",
            "seller_code_text",
            "why_title",
            "why_text",
            "commission_title",
            "commission_table_html",
            "conclusion_text",
            "terms_title",
            "terms_html",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "header_title",
            "header_subtitle",
            "intro_text",
            "what_is_title",
            "what_is_text",
            "how_title",
            "how_text",
            "seller_code_title",
            "seller_code_text",
            "why_title",
            "why_text",
            "commission_title",
            "commission_table_html",
            "conclusion_text",
            "terms_title",
            "terms_html",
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
