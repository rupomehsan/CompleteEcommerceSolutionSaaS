/**
 * PromotionalBanner Module Setup Configuration
 *
 * This file contains all configuration for the PromotionalBanner module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "PromotionalBanner";

const setup: setup_type = {
    // Module Identity
    prefix,
    module_name: "promotional-banner",
    store_prefix: "promotional-banner",
    route_prefix: "PromotionalBanner",
    route_path: "promotional-banner",

    // Permission Configuration
    permission: ["admin", "super_admin"],
    permission_slugs: {
        view: "promotional-banner-view",
        details: "promotional-banner-details",
        create: "promotional-banner-create",
        edit: "promotional-banner-edit",
        delete: "promotional-banner-delete",
        import: "promotional-banner-import",
    },

    // API Configuration
    api_host: app_config.api_host,
    api_version: app_config.api_version,
    api_end_point: "promotional-banners",

    // Field Selection for API requests
    select_fields: [
        "id",
        "title",
            "heading",
            "icon",
            "heading_color",
            "title_color",
            "description",
            "description_color",
            "url",
            "btn_text",
            "btn_text_color",
            "btn_bg_color",
            "background_color",
            "background_image",
            "product_image",
            "video_url",
            "started_at",
            "end_at",
            "time_bg_color",
            "time_font_color",
        "status",
        "slug",
        "created_at",
        "deleted_at"
    ],

    // Available columns for sorting
    sort_by_cols: [
        "id",
        "title",
            "heading",
            "icon",
            "heading_color",
            "title_color",
            "description",
            "description_color",
            "url",
            "btn_text",
            "btn_text_color",
            "btn_bg_color",
            "background_color",
            "background_image",
            "product_image",
            "video_url",
            "started_at",
            "end_at",
            "time_bg_color",
            "time_font_color",
        "status",
        "created_at",
    ],

    // Table header columns (shown in list view)
    // FK fields use readable labels; regular fields use raw names
    table_header_data: [
        "id",
        "title",
            "heading",
            "icon",
            "heading_color",
            "title_color",
            "description",
            "description_color",
            "url",
            "btn_text",
            "btn_text_color",
            "btn_bg_color",
            "background_color",
            "background_image",
            "product_image",
            "video_url",
            "started_at",
            "end_at",
            "time_bg_color",
            "time_font_color",
        "status",
        "created_at",
    ],

    // Table row data fields (rendered in list view)
    // FK fields use camelCase relation key so item[key] returns the eager-loaded object
    // TableBody auto-extracts .name from the object
    table_row_data: [
        "id",
        "title",
            "heading",
            "icon",
            "heading_color",
            "title_color",
            "description",
            "description_color",
            "url",
            "btn_text",
            "btn_text_color",
            "btn_bg_color",
            "background_color",
            "background_image",
            "product_image",
            "video_url",
            "started_at",
            "end_at",
            "time_bg_color",
            "time_font_color",
        "status",
        "created_at",
    ],

    // Quick view modal data fields
    quick_view_data: [
        "id",
        "title",
            "heading",
            "icon",
            "heading_color",
            "title_color",
            "description",
            "description_color",
            "url",
            "btn_text",
            "btn_text_color",
            "btn_bg_color",
            "background_color",
            "background_image",
            "product_image",
            "video_url",
            "started_at",
            "end_at",
            "time_bg_color",
            "time_font_color",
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
