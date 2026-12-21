/**
 * HeroSection Module Setup Configuration
 *
 * This file contains all configuration for the HeroSection module including:
 * - API endpoints and versioning
 * - Field configurations for tables and forms
 * - Route and permission settings
 * - UI labels and titles
 *
 * Generated automatically - Modifications will be preserved if regenerated
 */

import app_config from "@config/app_config";
import setup_type from "@/shared/setup/setup_type";

const prefix: string = "HeroSection";

const setup: setup_type = {
  // Module Identity
  prefix,
  module_name: "hero-section",
  store_prefix: "hero-section",
  route_prefix: "HeroSection",
  route_path: "hero-section",

  // Permission Configuration
  permission: ["admin", "super_admin"],
  permission_slugs: {
    view: "hero-section-view",
    details: "hero-section-details",
    create: "hero-section-create",
    edit: "hero-section-edit",
    delete: "hero-section-delete",
    import: "hero-section-import",
  },

  // API Configuration
  api_host: app_config.api_host,
  api_version: app_config.api_version,
  api_end_point: "hero-sections",

  // Field Selection for API requests
  select_fields: ["id", "type", "heading", "video_url", "background_image", "status", "slug", "created_at", "deleted_at"],

  // Available columns for sorting
  sort_by_cols: ["id", "type", "heading", "status", "created_at"],

  // Table header columns (shown in list view)
  table_header_data: ["id", "type", "heading", "video_url", "background_image", "status", "created_at"],

  // Table row data fields (rendered in list view)
  table_row_data: ["id", "type", "heading", "video_url", "background_image", "status", "created_at"],

  // Quick view modal data fields
  quick_view_data: ["id", "type", "heading", "subheading", "video_url", "background_image", "description", "status", "created_at"],

  // UI Labels and Titles
  layout_title: prefix + " Management",
  page_title: `${prefix} Management`,
  all_page_title: "All " + prefix,
  details_page_title: "Details " + prefix,
  create_page_title: "Create " + prefix,
  edit_page_title: "Edit " + prefix,
};

export default setup;
