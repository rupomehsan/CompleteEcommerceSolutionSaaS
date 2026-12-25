/**
 * SocialLogin Module Setup Configuration
 *
 * This file contains all configuration for the SocialLogin module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "SocialLogin";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "social-login",
    store_prefix: "social-login",
    route_prefix: "SocialLogin",
    route_path: "social-login",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "social-login-view",
        details: "social-login-details",
        create: "social-login-create",
        edit: "social-login-edit",
        delete: "social-login-delete",
        import: "social-login-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "social-logins",

    // Field Selection for API requests
    select_fields: [
        "id",
        "fb_login_status",
            "fb_app_id",
            "fb_app_secret",
            "fb_redirect_url",
            "gmail_login_status",
            "gmail_client_id",
            "gmail_secret_id",
            "gmail_redirect_url",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "fb_login_status",
            "fb_app_id",
            "fb_app_secret",
            "fb_redirect_url",
            "gmail_login_status",
            "gmail_client_id",
            "gmail_secret_id",
            "gmail_redirect_url",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "fb_login_status",
            "fb_app_id",
            "fb_app_secret",
            "fb_redirect_url",
            "gmail_login_status",
            "gmail_client_id",
            "gmail_secret_id",
            "gmail_redirect_url",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "fb_login_status",
            "fb_app_id",
            "fb_app_secret",
            "fb_redirect_url",
            "gmail_login_status",
            "gmail_client_id",
            "gmail_secret_id",
            "gmail_redirect_url",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "fb_login_status",
            "fb_app_id",
            "fb_app_secret",
            "fb_redirect_url",
            "gmail_login_status",
            "gmail_client_id",
            "gmail_secret_id",
            "gmail_redirect_url",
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
