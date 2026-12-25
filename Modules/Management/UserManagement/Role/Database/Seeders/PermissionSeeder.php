<?php

namespace Modules\Management\UserManagement\Role\Database\Seeders;

use Modules\Management\UserManagement\Role\Database\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Define all module routes and their permissions
        $permissions = [
            // User Management
            'User Management' => [
                ['name' => 'View Users', 'slug' => 'user-view', 'route' => '/admin#/user/all'],
                ['name' => 'Create User', 'slug' => 'user-create', 'route' => '/admin#/user/create'],
                ['name' => 'Edit User', 'slug' => 'user-edit', 'route' => '/admin#/user/edit'],
                ['name' => 'Delete User', 'slug' => 'user-delete', 'route' => '/api/v1/users/destroy'],
                ['name' => 'View User Details', 'slug' => 'user-details', 'route' => '/admin#/user/details'],
                ['name' => 'Import Users', 'slug' => 'user-import', 'route' => '/api/v1/users/import'],
            ],
            // Role Management
            'Role Management' => [
                ['name' => 'View Roles', 'slug' => 'role-view', 'route' => '/admin#/role/all'],
                ['name' => 'Create Role', 'slug' => 'role-create', 'route' => '/admin#/role/create'],
                ['name' => 'Edit Role', 'slug' => 'role-edit', 'route' => '/admin#/role/edit'],
                ['name' => 'Delete Role', 'slug' => 'role-delete', 'route' => '/api/v1/roles/destroy'],
                ['name' => 'View Role Details', 'slug' => 'role-details', 'route' => '/admin#/role/details'],
                ['name' => 'Manage Permissions', 'slug' => 'role-permission-manage', 'route' => '/api/v1/permissions'],
                ['name' => 'Import Roles', 'slug' => 'role-import', 'route' => '/api/v1/roles/import'],
            ],
            // Blog Management
            'Blog Management' => [
                ['name' => 'View Blogs', 'slug' => 'blog-view', 'route' => '/admin#/blog/all'],
                ['name' => 'Create Blog', 'slug' => 'blog-create', 'route' => '/admin#/blog/create'],
                ['name' => 'Edit Blog', 'slug' => 'blog-edit', 'route' => '/admin#/blog/edit'],
                ['name' => 'Delete Blog', 'slug' => 'blog-delete', 'route' => '/api/v1/blogs/destroy'],
                ['name' => 'Publish Blog', 'slug' => 'blog-publish', 'route' => '/api/v1/blogs/publish'],
                ['name' => 'Import Blogs', 'slug' => 'blog-import', 'route' => '/api/v1/blogs/import'],
                ['name' => 'View Blog Details', 'slug' => 'blog-details', 'route' => '/admin#/blog/details'],
            ],
            // Blog Category Management
            'Blog Category Management' => [
                ['name' => 'View Blog Categories', 'slug' => 'blog-category-view', 'route' => '/admin#/blog-category/all'],
                ['name' => 'Create Blog Category', 'slug' => 'blog-category-create', 'route' => '/admin#/blog-category/create'],
                ['name' => 'Edit Blog Category', 'slug' => 'blog-category-edit', 'route' => '/admin#/blog-category/edit'],
                ['name' => 'Delete Blog Category', 'slug' => 'blog-category-delete', 'route' => '/api/v1/blog-categories/destroy'],
                ['name' => 'Import Blog Categories', 'slug' => 'blog-category-import', 'route' => '/api/v1/blog-categories/import'],
                ['name' => 'View Blog Category Details', 'slug' => 'blog-category-details', 'route' => '/admin#/blog-category/details'],
            ],
            'Blog Tag Management' => [
                ['name' => 'View Blog Tags', 'slug' => 'blog-tag-view', 'route' => '/admin#/blog-tag/all'],
                ['name' => 'Create Blog Tag', 'slug' => 'blog-tag-create', 'route' => '/admin#/blog-tag/create'],
                ['name' => 'Edit Blog Tag', 'slug' => 'blog-tag-edit', 'route' => '/admin#/blog-tag/edit'],
                ['name' => 'Delete Blog Tag', 'slug' => 'blog-tag-delete', 'route' => '/api/v1/blog-tags/destroy'],
                ['name' => 'View Blog Tag Details', 'slug' => 'blog-tag-details', 'route' => '/admin#/blog-tag/details'],
                ['name' => 'Import Blog Tags', 'slug' => 'blog-tag-import', 'route' => '/api/v1/blog-tags/import'],
            ],
            'Blog Writer Management' => [
                ['name' => 'View Blog Writers', 'slug' => 'blog-writer-view', 'route' => '/admin#/blog-writer/all'],
                ['name' => 'Create Blog Writer', 'slug' => 'blog-writer-create', 'route' => '/admin#/blog-writer/create'],
                ['name' => 'Edit Blog Writer', 'slug' => 'blog-writer-edit', 'route' => '/admin#/blog-writer/edit'],
                ['name' => 'Delete Blog Writer', 'slug' => 'blog-writer-delete', 'route' => '/api/v1/blog-writers/destroy'],
                ['name' => 'View Blog Writer Details', 'slug' => 'blog-writer-details', 'route' => '/admin#/blog-writer/details'],
                ['name' => 'Import Blog Writers', 'slug' => 'blog-writer-import', 'route' => '/api/v1/blog-writers/import'],
            ],
            // Project Management
            'Project Management' => [
                ['name' => 'View Projects', 'slug' => 'project-view', 'route' => '/admin#/project/all'],
                ['name' => 'Create Project', 'slug' => 'project-create', 'route' => '/admin#/project/create'],
                ['name' => 'Edit Project', 'slug' => 'project-edit', 'route' => '/admin#/project/edit'],
                ['name' => 'Delete Project', 'slug' => 'project-delete', 'route' => '/api/v1/projects/destroy'],
                ['name' => 'Import Projects', 'slug' => 'project-import', 'route' => '/api/v1/projects/import'],
            ],
            // Product Management
            'Product Management' => [
                ['name' => 'View Products', 'slug' => 'product-view', 'route' => '/admin#/product/all'],
                ['name' => 'Create Product', 'slug' => 'product-create', 'route' => '/admin#/product/create'],
                ['name' => 'Edit Product', 'slug' => 'product-edit', 'route' => '/admin#/product/edit'],
                ['name' => 'Delete Product', 'slug' => 'product-delete', 'route' => '/api/v1/products/destroy'],
                ['name' => 'Import Products', 'slug' => 'product-import', 'route' => '/api/v1/products/import'],
                ['name' => 'View Product Details', 'slug' => 'product-details', 'route' => '/admin#/product/details'],
            ],
            'Product Category' => [
                ['name' => 'View Product Categories', 'slug' => 'product-category-view', 'route' => '/admin#/product-category/all'],
                ['name' => 'Create Product Category', 'slug' => 'product-category-create', 'route' => '/admin#/product-category/create'],
                ['name' => 'Edit Product Category', 'slug' => 'product-category-edit', 'route' => '/admin#/product-category/edit'],
                ['name' => 'Delete Product Category', 'slug' => 'product-category-delete', 'route' => '/api/v1/product-categories/destroy'],
                ['name' => 'View Product Category Details', 'slug' => 'product-category-details', 'route' => '/admin#/product-category/details'],
                ['name' => 'Import Product Categories', 'slug' => 'product-category-import', 'route' => '/api/v1/product-categories/import'],
            ],
            'Attribute' => [
                ['name' => 'View Attributes', 'slug' => 'attribute-view', 'route' => '/admin#/attribute/all'],
                ['name' => 'Create Attribute', 'slug' => 'attribute-create', 'route' => '/admin#/attribute/create'],
                ['name' => 'Edit Attribute', 'slug' => 'attribute-edit', 'route' => '/admin#/attribute/edit'],
                ['name' => 'Delete Attribute', 'slug' => 'attribute-delete', 'route' => '/api/v1/attributes/destroy'],
                ['name' => 'View Attribute Details', 'slug' => 'attribute-details', 'route' => '/admin#/attribute/details'],
                ['name' => 'Import Attributes', 'slug' => 'attribute-import', 'route' => '/api/v1/attributes/import'],
            ],
            'Order' => [
                ['name' => 'View Orders', 'slug' => 'order-view', 'route' => '/admin#/order/all'],
                ['name' => 'Create Order', 'slug' => 'order-create', 'route' => '/admin#/order/create'],
                ['name' => 'Edit Order', 'slug' => 'order-edit', 'route' => '/admin#/order/edit'],
                ['name' => 'Delete Order', 'slug' => 'order-delete', 'route' => '/api/v1/orders/destroy'],
                ['name' => 'View Order Details', 'slug' => 'order-details', 'route' => '/admin#/order/details'],
                ['name' => 'Import Orders', 'slug' => 'order-import', 'route' => '/api/v1/orders/import'],
            ],
            'Customer' => [
                ['name' => 'View Customers', 'slug' => 'customer-view', 'route' => '/admin#/customer/all'],
                ['name' => 'Create Customer', 'slug' => 'customer-create', 'route' => '/admin#/customer/create'],
                ['name' => 'Edit Customer', 'slug' => 'customer-edit', 'route' => '/admin#/customer/edit'],
                ['name' => 'Delete Customer', 'slug' => 'customer-delete', 'route' => '/api/v1/customers/destroy'],
                ['name' => 'View Customer Details', 'slug' => 'customer-details', 'route' => '/admin#/customer/details'],
                ['name' => 'Import Customers', 'slug' => 'customer-import', 'route' => '/api/v1/customers/import'],
            ],
            'Hero Section' => [
                ['name' => 'View Hero Sections', 'slug' => 'hero-section-view', 'route' => '/admin#/hero-section/all'],
                ['name' => 'Create Hero Section', 'slug' => 'hero-section-create', 'route' => '/admin#/hero-section/create'],
                ['name' => 'Edit Hero Section', 'slug' => 'hero-section-edit', 'route' => '/admin#/hero-section/edit'],
                ['name' => 'Delete Hero Section', 'slug' => 'hero-section-delete', 'route' => '/api/v1/hero-sections/destroy'],
                ['name' => 'View Hero Section Details', 'slug' => 'hero-section-details', 'route' => '/admin#/hero-section/details'],
                ['name' => 'Import Hero Sections', 'slug' => 'hero-section-import', 'route' => '/api/v1/hero-sections/import'],
            ],
            'Testimonial' => [
                ['name' => 'View Testimonials', 'slug' => 'testimonial-view', 'route' => '/admin#/testimonial/all'],
                ['name' => 'Create Testimonial', 'slug' => 'testimonial-create', 'route' => '/admin#/testimonial/create'],
                ['name' => 'Edit Testimonial', 'slug' => 'testimonial-edit', 'route' => '/admin#/testimonial/edit'],
                ['name' => 'Delete Testimonial', 'slug' => 'testimonial-delete', 'route' => '/api/v1/testimonials/destroy'],
                ['name' => 'View Testimonial Details', 'slug' => 'testimonial-details', 'route' => '/admin#/testimonial/details'],
                ['name' => 'Import Testimonials', 'slug' => 'testimonial-import', 'route' => '/api/v1/testimonials/import'],
            ],
            'Banner' => [
                ['name' => 'View Banners', 'slug' => 'banner-view', 'route' => '/admin#/banner/all'],
                ['name' => 'Create Banner', 'slug' => 'banner-create', 'route' => '/admin#/banner/create'],
                ['name' => 'Edit Banner', 'slug' => 'banner-edit', 'route' => '/admin#/banner/edit'],
                ['name' => 'Delete Banner', 'slug' => 'banner-delete', 'route' => '/api/v1/banners/destroy'],
                ['name' => 'View Banner Details', 'slug' => 'banner-details', 'route' => '/admin#/banner/details'],
                ['name' => 'Import Banners', 'slug' => 'banner-import', 'route' => '/api/v1/banners/import'],
            ],
            'Benefit Card' => [
                ['name' => 'View Benefit Cards', 'slug' => 'benefit-card-view', 'route' => '/admin#/benefit-card/all'],
                ['name' => 'Create Benefit Card', 'slug' => 'benefit-card-create', 'route' => '/admin#/benefit-card/create'],
                ['name' => 'Edit Benefit Card', 'slug' => 'benefit-card-edit', 'route' => '/admin#/benefit-card/edit'],
                ['name' => 'Delete Benefit Card', 'slug' => 'benefit-card-delete', 'route' => '/api/v1/benefit-cards/destroy'],
                ['name' => 'View Benefit Card Details', 'slug' => 'benefit-card-details', 'route' => '/admin#/benefit-card/details'],
                ['name' => 'Import Benefit Cards', 'slug' => 'benefit-card-import', 'route' => '/api/v1/benefit-cards/import'],
            ],
            'How It Works Step' => [
                ['name' => 'View How It Works Steps', 'slug' => 'how-it-works-step-view', 'route' => '/admin#/how-it-works-step/all'],
                ['name' => 'Create How It Works Step', 'slug' => 'how-it-works-step-create', 'route' => '/admin#/how-it-works-step/create'],
                ['name' => 'Edit How It Works Step', 'slug' => 'how-it-works-step-edit', 'route' => '/admin#/how-it-works-step/edit'],
                ['name' => 'Delete How It Works Step', 'slug' => 'how-it-works-step-delete', 'route' => '/api/v1/how-it-works-steps/destroy'],
                ['name' => 'View How It Works Step Details', 'slug' => 'how-it-works-step-details', 'route' => '/admin#/how-it-works-step/details'],
                ['name' => 'Import How It Works Steps', 'slug' => 'how-it-works-step-import', 'route' => '/api/v1/how-it-works-steps/import'],
            ],
            'FAQ' => [
                ['name' => 'View FAQs', 'slug' => 'f-a-q-view', 'route' => '/admin#/faq/all'],
                ['name' => 'Create FAQ', 'slug' => 'f-a-q-create', 'route' => '/admin#/faq/create'],
                ['name' => 'Edit FAQ', 'slug' => 'f-a-q-edit', 'route' => '/admin#/faq/edit'],
                ['name' => 'Delete FAQ', 'slug' => 'f-a-q-delete', 'route' => '/api/v1/f-a-qs/destroy'],
                ['name' => 'View FAQ Details', 'slug' => 'f-a-q-details', 'route' => '/admin#/faq/details'],
                ['name' => 'Import FAQs', 'slug' => 'f-a-q-import', 'route' => '/api/v1/f-a-qs/import'],
            ],
            'Promo Code' => [
                ['name' => 'View Promo Codes', 'slug' => 'promo-code-view', 'route' => '/admin#/promo-code/all'],
                ['name' => 'Create Promo Code', 'slug' => 'promo-code-create', 'route' => '/admin#/promo-code/create'],
                ['name' => 'Edit Promo Code', 'slug' => 'promo-code-edit', 'route' => '/admin#/promo-code/edit'],
                ['name' => 'Delete Promo Code', 'slug' => 'promo-code-delete', 'route' => '/api/v1/promo-codes/destroy'],
                ['name' => 'View Promo Code Details', 'slug' => 'promo-code-details', 'route' => '/admin#/promo-code/details'],
                ['name' => 'Import Promo Codes', 'slug' => 'promo-code-import', 'route' => '/api/v1/promo-codes/import'],
            ],
            'Delivery Area' => [
                ['name' => 'View Delivery Areas', 'slug' => 'delivery-area-view', 'route' => '/admin#/delivery-area/all'],
                ['name' => 'Create Delivery Area', 'slug' => 'delivery-area-create', 'route' => '/admin#/delivery-area/create'],
                ['name' => 'Edit Delivery Area', 'slug' => 'delivery-area-edit', 'route' => '/admin#/delivery-area/edit'],
                ['name' => 'Delete Delivery Area', 'slug' => 'delivery-area-delete', 'route' => '/api/v1/delivery-areas/destroy'],
                ['name' => 'View Delivery Area Details', 'slug' => 'delivery-area-details', 'route' => '/admin#/delivery-area/details'],
                ['name' => 'Import Delivery Areas', 'slug' => 'delivery-area-import', 'route' => '/api/v1/delivery-areas/import'],
            ],
            'Review' => [
                ['name' => 'View Reviews', 'slug' => 'review-view', 'route' => '/admin#/review/all'],
                ['name' => 'Create Review', 'slug' => 'review-create', 'route' => '/admin#/review/create'],
                ['name' => 'Edit Review', 'slug' => 'review-edit', 'route' => '/admin#/review/edit'],
                ['name' => 'Delete Review', 'slug' => 'review-delete', 'route' => '/api/v1/reviews/destroy'],
                ['name' => 'View Review Details', 'slug' => 'review-details', 'route' => '/admin#/review/details'],
                ['name' => 'Import Reviews', 'slug' => 'review-import', 'route' => '/api/v1/reviews/import'],
            ],

            // Landing-page sections (Basic package)
            'At AGlance Stat' => [
                ['name' => 'View At AGlance Stat', 'slug' => 'at-a-glance-stat-view', 'route' => '/admin#/at-a-glance-stat/all'],
                ['name' => 'Create At AGlance Stat', 'slug' => 'at-a-glance-stat-create', 'route' => '/admin#/at-a-glance-stat/create'],
                ['name' => 'Edit At AGlance Stat', 'slug' => 'at-a-glance-stat-edit', 'route' => '/admin#/at-a-glance-stat/edit'],
                ['name' => 'Delete At AGlance Stat', 'slug' => 'at-a-glance-stat-delete', 'route' => '/api/v1/at-a-glance-stats/destroy'],
                ['name' => 'View Details of At AGlance Stat', 'slug' => 'at-a-glance-stat-details', 'route' => '/admin#/at-a-glance-stat/details'],
                ['name' => 'Import At AGlance Stat', 'slug' => 'at-a-glance-stat-import', 'route' => '/api/v1/at-a-glance-stats/import'],
            ],
            'Combo Price' => [
                ['name' => 'View Combo Price', 'slug' => 'combo-price-view', 'route' => '/admin#/combo-price/all'],
                ['name' => 'Create Combo Price', 'slug' => 'combo-price-create', 'route' => '/admin#/combo-price/create'],
                ['name' => 'Edit Combo Price', 'slug' => 'combo-price-edit', 'route' => '/admin#/combo-price/edit'],
                ['name' => 'Delete Combo Price', 'slug' => 'combo-price-delete', 'route' => '/api/v1/combo-prices/destroy'],
                ['name' => 'View Details of Combo Price', 'slug' => 'combo-price-details', 'route' => '/admin#/combo-price/details'],
                ['name' => 'Import Combo Price', 'slug' => 'combo-price-import', 'route' => '/api/v1/combo-prices/import'],
            ],
            'Faq Header' => [
                ['name' => 'View Faq Header', 'slug' => 'faq-header-view', 'route' => '/admin#/faq-header/all'],
                ['name' => 'Create Faq Header', 'slug' => 'faq-header-create', 'route' => '/admin#/faq-header/create'],
                ['name' => 'Edit Faq Header', 'slug' => 'faq-header-edit', 'route' => '/admin#/faq-header/edit'],
                ['name' => 'Delete Faq Header', 'slug' => 'faq-header-delete', 'route' => '/api/v1/faq-headers/destroy'],
                ['name' => 'View Details of Faq Header', 'slug' => 'faq-header-details', 'route' => '/admin#/faq-header/details'],
                ['name' => 'Import Faq Header', 'slug' => 'faq-header-import', 'route' => '/api/v1/faq-headers/import'],
            ],
            'How To Get' => [
                ['name' => 'View How To Get', 'slug' => 'how-to-get-view', 'route' => '/admin#/how-to-get/all'],
                ['name' => 'Create How To Get', 'slug' => 'how-to-get-create', 'route' => '/admin#/how-to-get/create'],
                ['name' => 'Edit How To Get', 'slug' => 'how-to-get-edit', 'route' => '/admin#/how-to-get/edit'],
                ['name' => 'Delete How To Get', 'slug' => 'how-to-get-delete', 'route' => '/api/v1/how-to-gets/destroy'],
                ['name' => 'View Details of How To Get', 'slug' => 'how-to-get-details', 'route' => '/admin#/how-to-get/details'],
                ['name' => 'Import How To Get', 'slug' => 'how-to-get-import', 'route' => '/api/v1/how-to-gets/import'],
            ],
            'Order Form' => [
                ['name' => 'View Order Form', 'slug' => 'order-form-view', 'route' => '/admin#/order-form/all'],
                ['name' => 'Create Order Form', 'slug' => 'order-form-create', 'route' => '/admin#/order-form/create'],
                ['name' => 'Edit Order Form', 'slug' => 'order-form-edit', 'route' => '/admin#/order-form/edit'],
                ['name' => 'Delete Order Form', 'slug' => 'order-form-delete', 'route' => '/api/v1/order-forms/destroy'],
                ['name' => 'View Details of Order Form', 'slug' => 'order-form-details', 'route' => '/admin#/order-form/details'],
                ['name' => 'Import Order Form', 'slug' => 'order-form-import', 'route' => '/api/v1/order-forms/import'],
            ],
            'Order Guide' => [
                ['name' => 'View Order Guide', 'slug' => 'order-guide-view', 'route' => '/admin#/order-guide/all'],
                ['name' => 'Create Order Guide', 'slug' => 'order-guide-create', 'route' => '/admin#/order-guide/create'],
                ['name' => 'Edit Order Guide', 'slug' => 'order-guide-edit', 'route' => '/admin#/order-guide/edit'],
                ['name' => 'Delete Order Guide', 'slug' => 'order-guide-delete', 'route' => '/api/v1/order-guides/destroy'],
                ['name' => 'View Details of Order Guide', 'slug' => 'order-guide-details', 'route' => '/admin#/order-guide/details'],
                ['name' => 'Import Order Guide', 'slug' => 'order-guide-import', 'route' => '/api/v1/order-guides/import'],
            ],
            'Price Highlight' => [
                ['name' => 'View Price Highlight', 'slug' => 'price-highlight-view', 'route' => '/admin#/price-highlight/all'],
                ['name' => 'Create Price Highlight', 'slug' => 'price-highlight-create', 'route' => '/admin#/price-highlight/create'],
                ['name' => 'Edit Price Highlight', 'slug' => 'price-highlight-edit', 'route' => '/admin#/price-highlight/edit'],
                ['name' => 'Delete Price Highlight', 'slug' => 'price-highlight-delete', 'route' => '/api/v1/price-highlights/destroy'],
                ['name' => 'View Details of Price Highlight', 'slug' => 'price-highlight-details', 'route' => '/admin#/price-highlight/details'],
                ['name' => 'Import Price Highlight', 'slug' => 'price-highlight-import', 'route' => '/api/v1/price-highlights/import'],
            ],
            'Product Detail' => [
                ['name' => 'View Product Detail', 'slug' => 'product-detail-view', 'route' => '/admin#/product-detail/all'],
                ['name' => 'Create Product Detail', 'slug' => 'product-detail-create', 'route' => '/admin#/product-detail/create'],
                ['name' => 'Edit Product Detail', 'slug' => 'product-detail-edit', 'route' => '/admin#/product-detail/edit'],
                ['name' => 'Delete Product Detail', 'slug' => 'product-detail-delete', 'route' => '/api/v1/product-details/destroy'],
                ['name' => 'View Details of Product Detail', 'slug' => 'product-detail-details', 'route' => '/admin#/product-detail/details'],
                ['name' => 'Import Product Detail', 'slug' => 'product-detail-import', 'route' => '/api/v1/product-details/import'],
            ],
            'Product Gallery' => [
                ['name' => 'View Product Gallery', 'slug' => 'product-gallery-view', 'route' => '/admin#/product-gallery/all'],
                ['name' => 'Create Product Gallery', 'slug' => 'product-gallery-create', 'route' => '/admin#/product-gallery/create'],
                ['name' => 'Edit Product Gallery', 'slug' => 'product-gallery-edit', 'route' => '/admin#/product-gallery/edit'],
                ['name' => 'Delete Product Gallery', 'slug' => 'product-gallery-delete', 'route' => '/api/v1/product-galleries/destroy'],
                ['name' => 'View Details of Product Gallery', 'slug' => 'product-gallery-details', 'route' => '/admin#/product-gallery/details'],
                ['name' => 'Import Product Gallery', 'slug' => 'product-gallery-import', 'route' => '/api/v1/product-galleries/import'],
            ],
            'Product Use Benefit' => [
                ['name' => 'View Product Use Benefit', 'slug' => 'product-use-benefit-view', 'route' => '/admin#/product-use-benefit/all'],
                ['name' => 'Create Product Use Benefit', 'slug' => 'product-use-benefit-create', 'route' => '/admin#/product-use-benefit/create'],
                ['name' => 'Edit Product Use Benefit', 'slug' => 'product-use-benefit-edit', 'route' => '/admin#/product-use-benefit/edit'],
                ['name' => 'Delete Product Use Benefit', 'slug' => 'product-use-benefit-delete', 'route' => '/api/v1/product-use-benefits/destroy'],
                ['name' => 'View Details of Product Use Benefit', 'slug' => 'product-use-benefit-details', 'route' => '/admin#/product-use-benefit/details'],
                ['name' => 'Import Product Use Benefit', 'slug' => 'product-use-benefit-import', 'route' => '/api/v1/product-use-benefits/import'],
            ],
            'Trust Strip Item' => [
                ['name' => 'View Trust Strip Item', 'slug' => 'trust-strip-item-view', 'route' => '/admin#/trust-strip-item/all'],
                ['name' => 'Create Trust Strip Item', 'slug' => 'trust-strip-item-create', 'route' => '/admin#/trust-strip-item/create'],
                ['name' => 'Edit Trust Strip Item', 'slug' => 'trust-strip-item-edit', 'route' => '/admin#/trust-strip-item/edit'],
                ['name' => 'Delete Trust Strip Item', 'slug' => 'trust-strip-item-delete', 'route' => '/api/v1/trust-strip-items/destroy'],
                ['name' => 'View Details of Trust Strip Item', 'slug' => 'trust-strip-item-details', 'route' => '/admin#/trust-strip-item/details'],
                ['name' => 'Import Trust Strip Item', 'slug' => 'trust-strip-item-import', 'route' => '/api/v1/trust-strip-items/import'],
            ],
            'Video Bottom Text' => [
                ['name' => 'View Video Bottom Text', 'slug' => 'video-bottom-text-view', 'route' => '/admin#/video-bottom-text/all'],
                ['name' => 'Create Video Bottom Text', 'slug' => 'video-bottom-text-create', 'route' => '/admin#/video-bottom-text/create'],
                ['name' => 'Edit Video Bottom Text', 'slug' => 'video-bottom-text-edit', 'route' => '/admin#/video-bottom-text/edit'],
                ['name' => 'Delete Video Bottom Text', 'slug' => 'video-bottom-text-delete', 'route' => '/api/v1/video-bottom-texts/destroy'],
                ['name' => 'View Details of Video Bottom Text', 'slug' => 'video-bottom-text-details', 'route' => '/admin#/video-bottom-text/details'],
                ['name' => 'Import Video Bottom Text', 'slug' => 'video-bottom-text-import', 'route' => '/api/v1/video-bottom-texts/import'],
            ],
            'Why From Us' => [
                ['name' => 'View Why From Us', 'slug' => 'why-from-us-view', 'route' => '/admin#/why-from-us/all'],
                ['name' => 'Create Why From Us', 'slug' => 'why-from-us-create', 'route' => '/admin#/why-from-us/create'],
                ['name' => 'Edit Why From Us', 'slug' => 'why-from-us-edit', 'route' => '/admin#/why-from-us/edit'],
                ['name' => 'Delete Why From Us', 'slug' => 'why-from-us-delete', 'route' => '/api/v1/why-from-uses/destroy'],
                ['name' => 'View Details of Why From Us', 'slug' => 'why-from-us-details', 'route' => '/admin#/why-from-us/details'],
                ['name' => 'Import Why From Us', 'slug' => 'why-from-us-import', 'route' => '/api/v1/why-from-uses/import'],
            ],
            'Content Management Setting' => [
                ['name' => 'View Content Management Setting', 'slug' => 'content-management-setting-view', 'route' => '/admin#/content-management-setting/all'],
                ['name' => 'Create Content Management Setting', 'slug' => 'content-management-setting-create', 'route' => '/admin#/content-management-setting/create'],
                ['name' => 'Edit Content Management Setting', 'slug' => 'content-management-setting-edit', 'route' => '/admin#/content-management-setting/edit'],
                ['name' => 'Delete Content Management Setting', 'slug' => 'content-management-setting-delete', 'route' => '/api/v1/content-management-settings/destroy'],
                ['name' => 'View Details of Content Management Setting', 'slug' => 'content-management-setting-details', 'route' => '/admin#/content-management-setting/details'],
                ['name' => 'Import Content Management Setting', 'slug' => 'content-management-setting-import', 'route' => '/api/v1/content-management-settings/import'],
            ],
            // Contact Management
            'Contact Management' => [
                ['name' => 'View Contacts', 'slug' => 'contact-view', 'route' => '/admin#/contact/all'],
                ['name' => 'View Contact Details', 'slug' => 'contact-details', 'route' => '/admin#/contact/details'],
                ['name' => 'Delete Contact', 'slug' => 'contact-delete', 'route' => '/api/v1/contacts/destroy'],
                ['name' => 'Import Contacts', 'slug' => 'contact-import', 'route' => '/api/v1/contacts/import'],
            ],
            // Credential Management
            'Credential Management' => [
                ['name' => 'View Credentials', 'slug' => 'credential-view', 'route' => '/admin#/credential/all'],
                ['name' => 'Create Credential', 'slug' => 'credential-create', 'route' => '/admin#/credential/create'],
                ['name' => 'Edit Credential', 'slug' => 'credential-edit', 'route' => '/admin#/credential/edit'],
                ['name' => 'Delete Credential', 'slug' => 'credential-delete', 'route' => '/api/v1/credentials/destroy'],
                ['name' => 'Import Credentials', 'slug' => 'credential-import', 'route' => '/api/v1/credentials/import'],
            ],
            // Personal Note Management
            'Personal Note Management' => [
                ['name' => 'View Notes', 'slug' => 'note-view', 'route' => '/admin#/note/all'],
                ['name' => 'Create Note', 'slug' => 'note-create', 'route' => '/admin#/note/create'],
                ['name' => 'Edit Note', 'slug' => 'note-edit', 'route' => '/admin#/note/edit'],
                ['name' => 'Delete Note', 'slug' => 'note-delete', 'route' => '/api/v1/notes/destroy'],
                ['name' => 'Import Notes', 'slug' => 'note-import', 'route' => '/api/v1/notes/import'],
            ],
            // Todo Management
            'Todo Management' => [
                ['name' => 'View Todos', 'slug' => 'todo-view', 'route' => '/admin#/todo/all'],
                ['name' => 'Create Todo', 'slug' => 'todo-create', 'route' => '/admin#/todo/create'],
                ['name' => 'Edit Todo', 'slug' => 'todo-edit', 'route' => '/admin#/todo/edit'],
                ['name' => 'Delete Todo', 'slug' => 'todo-delete', 'route' => '/api/v1/todos/destroy'],
                ['name' => 'Import Todos', 'slug' => 'todo-import', 'route' => '/api/v1/todos/import'],
            ],
            // Settings
            'Settings' => [
                ['name' => 'View Settings', 'slug' => 'settings-view', 'route' => '/admin#/settings'],
                ['name' => 'Edit Settings', 'slug' => 'settings-edit', 'route' => '/api/v1/settings/update'],
            ],
            // SaaS billing (shop owner only by default)
            'Billing' => [
                ['name' => 'Manage Billing', 'slug' => 'billing-manage', 'route' => '/admin#/billing'],
            ],
            // Dashboard
            'Dashboard' => [
                ['name' => 'View Dashboard', 'slug' => 'dashboard-view', 'route' => '/admin#/dashboard'],
            ],


            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Sim', 'slug' => 'sim-view', 'route' => '/admin#/sim/all'],
                ['name' => 'View Sim Details', 'slug' => 'sim-details', 'route' => '/admin#/sim/details'],
                ['name' => 'Create Sim', 'slug' => 'sim-create', 'route' => '/admin#/sim/create'],
                ['name' => 'Edit Sim', 'slug' => 'sim-edit', 'route' => '/admin#/sim/edit'],
                ['name' => 'Delete Sim', 'slug' => 'sim-delete', 'route' => '/api/v1/sims/destroy'],
                ['name' => 'Import Sim', 'slug' => 'sim-import', 'route' => '/api/v1/sims/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Storage Type', 'slug' => 'storage-type-view', 'route' => '/admin#/storage-type/all'],
                ['name' => 'View Storage Type Details', 'slug' => 'storage-type-details', 'route' => '/admin#/storage-type/details'],
                ['name' => 'Create Storage Type', 'slug' => 'storage-type-create', 'route' => '/admin#/storage-type/create'],
                ['name' => 'Edit Storage Type', 'slug' => 'storage-type-edit', 'route' => '/admin#/storage-type/edit'],
                ['name' => 'Delete Storage Type', 'slug' => 'storage-type-delete', 'route' => '/api/v1/storage-types/destroy'],
                ['name' => 'Import Storage Type', 'slug' => 'storage-type-import', 'route' => '/api/v1/storage-types/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Device Condition', 'slug' => 'device-condition-view', 'route' => '/admin#/device-condition/all'],
                ['name' => 'View Device Condition Details', 'slug' => 'device-condition-details', 'route' => '/admin#/device-condition/details'],
                ['name' => 'Create Device Condition', 'slug' => 'device-condition-create', 'route' => '/admin#/device-condition/create'],
                ['name' => 'Edit Device Condition', 'slug' => 'device-condition-edit', 'route' => '/admin#/device-condition/edit'],
                ['name' => 'Delete Device Condition', 'slug' => 'device-condition-delete', 'route' => '/api/v1/device-conditions/destroy'],
                ['name' => 'Import Device Condition', 'slug' => 'device-condition-import', 'route' => '/api/v1/device-conditions/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Country', 'slug' => 'country-view', 'route' => '/admin#/country/all'],
                ['name' => 'View Country Details', 'slug' => 'country-details', 'route' => '/admin#/country/details'],
                ['name' => 'Create Country', 'slug' => 'country-create', 'route' => '/admin#/country/create'],
                ['name' => 'Edit Country', 'slug' => 'country-edit', 'route' => '/admin#/country/edit'],
                ['name' => 'Delete Country', 'slug' => 'country-delete', 'route' => '/api/v1/countries/destroy'],
                ['name' => 'Import Country', 'slug' => 'country-import', 'route' => '/api/v1/countries/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Division', 'slug' => 'division-view', 'route' => '/admin#/division/all'],
                ['name' => 'View Division Details', 'slug' => 'division-details', 'route' => '/admin#/division/details'],
                ['name' => 'Create Division', 'slug' => 'division-create', 'route' => '/admin#/division/create'],
                ['name' => 'Edit Division', 'slug' => 'division-edit', 'route' => '/admin#/division/edit'],
                ['name' => 'Delete Division', 'slug' => 'division-delete', 'route' => '/api/v1/divisions/destroy'],
                ['name' => 'Import Division', 'slug' => 'division-import', 'route' => '/api/v1/divisions/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View District', 'slug' => 'district-view', 'route' => '/admin#/district/all'],
                ['name' => 'View District Details', 'slug' => 'district-details', 'route' => '/admin#/district/details'],
                ['name' => 'Create District', 'slug' => 'district-create', 'route' => '/admin#/district/create'],
                ['name' => 'Edit District', 'slug' => 'district-edit', 'route' => '/admin#/district/edit'],
                ['name' => 'Delete District', 'slug' => 'district-delete', 'route' => '/api/v1/districts/destroy'],
                ['name' => 'Import District', 'slug' => 'district-import', 'route' => '/api/v1/districts/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Upazila', 'slug' => 'upazila-view', 'route' => '/admin#/upazila/all'],
                ['name' => 'View Upazila Details', 'slug' => 'upazila-details', 'route' => '/admin#/upazila/details'],
                ['name' => 'Create Upazila', 'slug' => 'upazila-create', 'route' => '/admin#/upazila/create'],
                ['name' => 'Edit Upazila', 'slug' => 'upazila-edit', 'route' => '/admin#/upazila/edit'],
                ['name' => 'Delete Upazila', 'slug' => 'upazila-delete', 'route' => '/api/v1/upazilas/destroy'],
                ['name' => 'Import Upazila', 'slug' => 'upazila-import', 'route' => '/api/v1/upazilas/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Union', 'slug' => 'union-view', 'route' => '/admin#/union/all'],
                ['name' => 'View Union Details', 'slug' => 'union-details', 'route' => '/admin#/union/details'],
                ['name' => 'Create Union', 'slug' => 'union-create', 'route' => '/admin#/union/create'],
                ['name' => 'Edit Union', 'slug' => 'union-edit', 'route' => '/admin#/union/edit'],
                ['name' => 'Delete Union', 'slug' => 'union-delete', 'route' => '/api/v1/unions/destroy'],
                ['name' => 'Import Union', 'slug' => 'union-import', 'route' => '/api/v1/unions/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Email Configure', 'slug' => 'email-configure-view', 'route' => '/admin#/email-configure/all'],
                ['name' => 'View Email Configure Details', 'slug' => 'email-configure-details', 'route' => '/admin#/email-configure/details'],
                ['name' => 'Create Email Configure', 'slug' => 'email-configure-create', 'route' => '/admin#/email-configure/create'],
                ['name' => 'Edit Email Configure', 'slug' => 'email-configure-edit', 'route' => '/admin#/email-configure/edit'],
                ['name' => 'Delete Email Configure', 'slug' => 'email-configure-delete', 'route' => '/api/v1/email-configures/destroy'],
                ['name' => 'Import Email Configure', 'slug' => 'email-configure-import', 'route' => '/api/v1/email-configures/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Sms Gateway', 'slug' => 'sms-gateway-view', 'route' => '/admin#/sms-gateway/all'],
                ['name' => 'View Sms Gateway Details', 'slug' => 'sms-gateway-details', 'route' => '/admin#/sms-gateway/details'],
                ['name' => 'Create Sms Gateway', 'slug' => 'sms-gateway-create', 'route' => '/admin#/sms-gateway/create'],
                ['name' => 'Edit Sms Gateway', 'slug' => 'sms-gateway-edit', 'route' => '/admin#/sms-gateway/edit'],
                ['name' => 'Delete Sms Gateway', 'slug' => 'sms-gateway-delete', 'route' => '/api/v1/sms-gateways/destroy'],
                ['name' => 'Import Sms Gateway', 'slug' => 'sms-gateway-import', 'route' => '/api/v1/sms-gateways/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Payment Gateway', 'slug' => 'payment-gateway-view', 'route' => '/admin#/payment-gateway/all'],
                ['name' => 'View Payment Gateway Details', 'slug' => 'payment-gateway-details', 'route' => '/admin#/payment-gateway/details'],
                ['name' => 'Create Payment Gateway', 'slug' => 'payment-gateway-create', 'route' => '/admin#/payment-gateway/create'],
                ['name' => 'Edit Payment Gateway', 'slug' => 'payment-gateway-edit', 'route' => '/admin#/payment-gateway/edit'],
                ['name' => 'Delete Payment Gateway', 'slug' => 'payment-gateway-delete', 'route' => '/api/v1/payment-gateways/destroy'],
                ['name' => 'Import Payment Gateway', 'slug' => 'payment-gateway-import', 'route' => '/api/v1/payment-gateways/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Configuration Management:START]
            // Configuration Management
            'Configuration Management' => [
                ['name' => 'View Config Setup', 'slug' => 'config-setup-view', 'route' => '/admin#/config-setup/all'],
                ['name' => 'View Config Setup Details', 'slug' => 'config-setup-details', 'route' => '/admin#/config-setup/details'],
                ['name' => 'Create Config Setup', 'slug' => 'config-setup-create', 'route' => '/admin#/config-setup/create'],
                ['name' => 'Edit Config Setup', 'slug' => 'config-setup-edit', 'route' => '/admin#/config-setup/edit'],
                ['name' => 'Delete Config Setup', 'slug' => 'config-setup-delete', 'route' => '/api/v1/config-setups/destroy'],
                ['name' => 'Import Config Setup', 'slug' => 'config-setup-import', 'route' => '/api/v1/config-setups/import'],
            ],
            // [MODULE:Configuration Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Customer Category', 'slug' => 'customer-category-view', 'route' => '/admin#/customer-category/all'],
                ['name' => 'View Customer Category Details', 'slug' => 'customer-category-details', 'route' => '/admin#/customer-category/details'],
                ['name' => 'Create Customer Category', 'slug' => 'customer-category-create', 'route' => '/admin#/customer-category/create'],
                ['name' => 'Edit Customer Category', 'slug' => 'customer-category-edit', 'route' => '/admin#/customer-category/edit'],
                ['name' => 'Delete Customer Category', 'slug' => 'customer-category-delete', 'route' => '/api/v1/customer-categories/destroy'],
                ['name' => 'Import Customer Category', 'slug' => 'customer-category-import', 'route' => '/api/v1/customer-categories/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Customer Source Type', 'slug' => 'customer-source-type-view', 'route' => '/admin#/customer-source-type/all'],
                ['name' => 'View Customer Source Type Details', 'slug' => 'customer-source-type-details', 'route' => '/admin#/customer-source-type/details'],
                ['name' => 'Create Customer Source Type', 'slug' => 'customer-source-type-create', 'route' => '/admin#/customer-source-type/create'],
                ['name' => 'Edit Customer Source Type', 'slug' => 'customer-source-type-edit', 'route' => '/admin#/customer-source-type/edit'],
                ['name' => 'Delete Customer Source Type', 'slug' => 'customer-source-type-delete', 'route' => '/api/v1/customer-source-types/destroy'],
                ['name' => 'Import Customer Source Type', 'slug' => 'customer-source-type-import', 'route' => '/api/v1/customer-source-types/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Customer Contact History', 'slug' => 'customer-contact-history-view', 'route' => '/admin#/customer-contact-history/all'],
                ['name' => 'View Customer Contact History Details', 'slug' => 'customer-contact-history-details', 'route' => '/admin#/customer-contact-history/details'],
                ['name' => 'Create Customer Contact History', 'slug' => 'customer-contact-history-create', 'route' => '/admin#/customer-contact-history/create'],
                ['name' => 'Edit Customer Contact History', 'slug' => 'customer-contact-history-edit', 'route' => '/admin#/customer-contact-history/edit'],
                ['name' => 'Delete Customer Contact History', 'slug' => 'customer-contact-history-delete', 'route' => '/api/v1/customer-contact-histories/destroy'],
                ['name' => 'Import Customer Contact History', 'slug' => 'customer-contact-history-import', 'route' => '/api/v1/customer-contact-histories/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Customer Next Contact Date', 'slug' => 'customer-next-contact-date-view', 'route' => '/admin#/customer-next-contact-date/all'],
                ['name' => 'View Customer Next Contact Date Details', 'slug' => 'customer-next-contact-date-details', 'route' => '/admin#/customer-next-contact-date/details'],
                ['name' => 'Create Customer Next Contact Date', 'slug' => 'customer-next-contact-date-create', 'route' => '/admin#/customer-next-contact-date/create'],
                ['name' => 'Edit Customer Next Contact Date', 'slug' => 'customer-next-contact-date-edit', 'route' => '/admin#/customer-next-contact-date/edit'],
                ['name' => 'Delete Customer Next Contact Date', 'slug' => 'customer-next-contact-date-delete', 'route' => '/api/v1/customer-next-contact-dates/destroy'],
                ['name' => 'Import Customer Next Contact Date', 'slug' => 'customer-next-contact-date-import', 'route' => '/api/v1/customer-next-contact-dates/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Contact Request', 'slug' => 'contact-request-view', 'route' => '/admin#/contact-request/all'],
                ['name' => 'View Contact Request Details', 'slug' => 'contact-request-details', 'route' => '/admin#/contact-request/details'],
                ['name' => 'Create Contact Request', 'slug' => 'contact-request-create', 'route' => '/admin#/contact-request/create'],
                ['name' => 'Edit Contact Request', 'slug' => 'contact-request-edit', 'route' => '/admin#/contact-request/edit'],
                ['name' => 'Delete Contact Request', 'slug' => 'contact-request-delete', 'route' => '/api/v1/contact-requests/destroy'],
                ['name' => 'Import Contact Request', 'slug' => 'contact-request-import', 'route' => '/api/v1/contact-requests/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Subscribed User', 'slug' => 'subscribed-user-view', 'route' => '/admin#/subscribed-user/all'],
                ['name' => 'View Subscribed User Details', 'slug' => 'subscribed-user-details', 'route' => '/admin#/subscribed-user/details'],
                ['name' => 'Create Subscribed User', 'slug' => 'subscribed-user-create', 'route' => '/admin#/subscribed-user/create'],
                ['name' => 'Edit Subscribed User', 'slug' => 'subscribed-user-edit', 'route' => '/admin#/subscribed-user/edit'],
                ['name' => 'Delete Subscribed User', 'slug' => 'subscribed-user-delete', 'route' => '/api/v1/subscribed-users/destroy'],
                ['name' => 'Import Subscribed User', 'slug' => 'subscribed-user-import', 'route' => '/api/v1/subscribed-users/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Crm Management:START]
            // Crm Management
            'Crm Management' => [
                ['name' => 'View Support Ticket', 'slug' => 'support-ticket-view', 'route' => '/admin#/support-ticket/all'],
                ['name' => 'View Support Ticket Details', 'slug' => 'support-ticket-details', 'route' => '/admin#/support-ticket/details'],
                ['name' => 'Create Support Ticket', 'slug' => 'support-ticket-create', 'route' => '/admin#/support-ticket/create'],
                ['name' => 'Edit Support Ticket', 'slug' => 'support-ticket-edit', 'route' => '/admin#/support-ticket/edit'],
                ['name' => 'Delete Support Ticket', 'slug' => 'support-ticket-delete', 'route' => '/api/v1/support-tickets/destroy'],
                ['name' => 'Import Support Ticket', 'slug' => 'support-ticket-import', 'route' => '/api/v1/support-tickets/import'],
            ],
            // [MODULE:Crm Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View Outlet', 'slug' => 'outlet-view', 'route' => '/admin#/outlet/all'],
                ['name' => 'View Outlet Details', 'slug' => 'outlet-details', 'route' => '/admin#/outlet/details'],
                ['name' => 'Create Outlet', 'slug' => 'outlet-create', 'route' => '/admin#/outlet/create'],
                ['name' => 'Edit Outlet', 'slug' => 'outlet-edit', 'route' => '/admin#/outlet/edit'],
                ['name' => 'Delete Outlet', 'slug' => 'outlet-delete', 'route' => '/api/v1/outlets/destroy'],
                ['name' => 'Import Outlet', 'slug' => 'outlet-import', 'route' => '/api/v1/outlets/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View Promotional Banner', 'slug' => 'promotional-banner-view', 'route' => '/admin#/promotional-banner/all'],
                ['name' => 'View Promotional Banner Details', 'slug' => 'promotional-banner-details', 'route' => '/admin#/promotional-banner/details'],
                ['name' => 'Create Promotional Banner', 'slug' => 'promotional-banner-create', 'route' => '/admin#/promotional-banner/create'],
                ['name' => 'Edit Promotional Banner', 'slug' => 'promotional-banner-edit', 'route' => '/admin#/promotional-banner/edit'],
                ['name' => 'Delete Promotional Banner', 'slug' => 'promotional-banner-delete', 'route' => '/api/v1/promotional-banners/destroy'],
                ['name' => 'Import Promotional Banner', 'slug' => 'promotional-banner-import', 'route' => '/api/v1/promotional-banners/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View Side Banner', 'slug' => 'side-banner-view', 'route' => '/admin#/side-banner/all'],
                ['name' => 'View Side Banner Details', 'slug' => 'side-banner-details', 'route' => '/admin#/side-banner/details'],
                ['name' => 'Create Side Banner', 'slug' => 'side-banner-create', 'route' => '/admin#/side-banner/create'],
                ['name' => 'Edit Side Banner', 'slug' => 'side-banner-edit', 'route' => '/admin#/side-banner/edit'],
                ['name' => 'Delete Side Banner', 'slug' => 'side-banner-delete', 'route' => '/api/v1/side-banners/destroy'],
                ['name' => 'Import Side Banner', 'slug' => 'side-banner-import', 'route' => '/api/v1/side-banners/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View Custom Page', 'slug' => 'custom-page-view', 'route' => '/admin#/custom-page/all'],
                ['name' => 'View Custom Page Details', 'slug' => 'custom-page-details', 'route' => '/admin#/custom-page/details'],
                ['name' => 'Create Custom Page', 'slug' => 'custom-page-create', 'route' => '/admin#/custom-page/create'],
                ['name' => 'Edit Custom Page', 'slug' => 'custom-page-edit', 'route' => '/admin#/custom-page/edit'],
                ['name' => 'Delete Custom Page', 'slug' => 'custom-page-delete', 'route' => '/api/v1/custom-pages/destroy'],
                ['name' => 'Import Custom Page', 'slug' => 'custom-page-import', 'route' => '/api/v1/custom-pages/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View Video Gallery', 'slug' => 'video-gallery-view', 'route' => '/admin#/video-gallery/all'],
                ['name' => 'View Video Gallery Details', 'slug' => 'video-gallery-details', 'route' => '/admin#/video-gallery/details'],
                ['name' => 'Create Video Gallery', 'slug' => 'video-gallery-create', 'route' => '/admin#/video-gallery/create'],
                ['name' => 'Edit Video Gallery', 'slug' => 'video-gallery-edit', 'route' => '/admin#/video-gallery/edit'],
                ['name' => 'Delete Video Gallery', 'slug' => 'video-gallery-delete', 'route' => '/api/v1/video-galleries/destroy'],
                ['name' => 'Import Video Gallery', 'slug' => 'video-gallery-import', 'route' => '/api/v1/video-galleries/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View Terms And Policy', 'slug' => 'terms-and-policy-view', 'route' => '/admin#/terms-and-policy/all'],
                ['name' => 'View Terms And Policy Details', 'slug' => 'terms-and-policy-details', 'route' => '/admin#/terms-and-policy/details'],
                ['name' => 'Create Terms And Policy', 'slug' => 'terms-and-policy-create', 'route' => '/admin#/terms-and-policy/create'],
                ['name' => 'Edit Terms And Policy', 'slug' => 'terms-and-policy-edit', 'route' => '/admin#/terms-and-policy/edit'],
                ['name' => 'Delete Terms And Policy', 'slug' => 'terms-and-policy-delete', 'route' => '/api/v1/terms-and-policies/destroy'],
                ['name' => 'Import Terms And Policy', 'slug' => 'terms-and-policy-import', 'route' => '/api/v1/terms-and-policies/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Website Management:START]
            // Website Management
            'Website Management' => [
                ['name' => 'View About Page', 'slug' => 'about-page-view', 'route' => '/admin#/about-page/all'],
                ['name' => 'View About Page Details', 'slug' => 'about-page-details', 'route' => '/admin#/about-page/details'],
                ['name' => 'Create About Page', 'slug' => 'about-page-create', 'route' => '/admin#/about-page/create'],
                ['name' => 'Edit About Page', 'slug' => 'about-page-edit', 'route' => '/admin#/about-page/edit'],
                ['name' => 'Delete About Page', 'slug' => 'about-page-delete', 'route' => '/api/v1/about-pages/destroy'],
                ['name' => 'Import About Page', 'slug' => 'about-page-import', 'route' => '/api/v1/about-pages/import'],
            ],
            // [MODULE:Website Management:END]

            // [MODULE:Setting Management:START]
            // Setting Management
            'Setting Management' => [
                ['name' => 'View Google Recaptcha', 'slug' => 'google-recaptcha-view', 'route' => '/admin#/google-recaptcha/all'],
                ['name' => 'View Google Recaptcha Details', 'slug' => 'google-recaptcha-details', 'route' => '/admin#/google-recaptcha/details'],
                ['name' => 'Create Google Recaptcha', 'slug' => 'google-recaptcha-create', 'route' => '/admin#/google-recaptcha/create'],
                ['name' => 'Edit Google Recaptcha', 'slug' => 'google-recaptcha-edit', 'route' => '/admin#/google-recaptcha/edit'],
                ['name' => 'Delete Google Recaptcha', 'slug' => 'google-recaptcha-delete', 'route' => '/api/v1/google-recaptchas/destroy'],
                ['name' => 'Import Google Recaptcha', 'slug' => 'google-recaptcha-import', 'route' => '/api/v1/google-recaptchas/import'],
            ],
            // [MODULE:Setting Management:END]

            // [MODULE:Setting Management:START]
            // Setting Management
            'Setting Management' => [
                ['name' => 'View Social Login', 'slug' => 'social-login-view', 'route' => '/admin#/social-login/all'],
                ['name' => 'View Social Login Details', 'slug' => 'social-login-details', 'route' => '/admin#/social-login/details'],
                ['name' => 'Create Social Login', 'slug' => 'social-login-create', 'route' => '/admin#/social-login/create'],
                ['name' => 'Edit Social Login', 'slug' => 'social-login-edit', 'route' => '/admin#/social-login/edit'],
                ['name' => 'Delete Social Login', 'slug' => 'social-login-delete', 'route' => '/api/v1/social-logins/destroy'],
                ['name' => 'Import Social Login', 'slug' => 'social-login-import', 'route' => '/api/v1/social-logins/import'],
            ],
            // [MODULE:Setting Management:END]

            // [MODULE:Product Management:START]
            // Product Management
            'Product Management' => [
                ['name' => 'View Brand', 'slug' => 'brand-view', 'route' => '/admin#/brand/all'],
                ['name' => 'View Brand Details', 'slug' => 'brand-details', 'route' => '/admin#/brand/details'],
                ['name' => 'Create Brand', 'slug' => 'brand-create', 'route' => '/admin#/brand/create'],
                ['name' => 'Edit Brand', 'slug' => 'brand-edit', 'route' => '/admin#/brand/edit'],
                ['name' => 'Delete Brand', 'slug' => 'brand-delete', 'route' => '/api/v1/brands/destroy'],
                ['name' => 'Import Brand', 'slug' => 'brand-import', 'route' => '/api/v1/brands/import'],
            ],
            // [MODULE:Product Management:END]

            // [MODULE:Product Management:START]
            // Product Management
            'Product Management' => [
                ['name' => 'View Flag', 'slug' => 'flag-view', 'route' => '/admin#/flag/all'],
                ['name' => 'View Flag Details', 'slug' => 'flag-details', 'route' => '/admin#/flag/details'],
                ['name' => 'Create Flag', 'slug' => 'flag-create', 'route' => '/admin#/flag/create'],
                ['name' => 'Edit Flag', 'slug' => 'flag-edit', 'route' => '/admin#/flag/edit'],
                ['name' => 'Delete Flag', 'slug' => 'flag-delete', 'route' => '/api/v1/flags/destroy'],
                ['name' => 'Import Flag', 'slug' => 'flag-import', 'route' => '/api/v1/flags/import'],
            ],
            // [MODULE:Product Management:END]

            // [MODULE:Product Management:START]
            // Product Management
            'Product Management' => [
                ['name' => 'View Product Model', 'slug' => 'product-model-view', 'route' => '/admin#/product-model/all'],
                ['name' => 'View Product Model Details', 'slug' => 'product-model-details', 'route' => '/admin#/product-model/details'],
                ['name' => 'Create Product Model', 'slug' => 'product-model-create', 'route' => '/admin#/product-model/create'],
                ['name' => 'Edit Product Model', 'slug' => 'product-model-edit', 'route' => '/admin#/product-model/edit'],
                ['name' => 'Delete Product Model', 'slug' => 'product-model-delete', 'route' => '/api/v1/product-models/destroy'],
                ['name' => 'Import Product Model', 'slug' => 'product-model-import', 'route' => '/api/v1/product-models/import'],
            ],
            // [MODULE:Product Management:END]

            // [MODULE:Product Management:START]
            // Product Management
            'Product Management' => [
                ['name' => 'View Unit', 'slug' => 'unit-view', 'route' => '/admin#/unit/all'],
                ['name' => 'View Unit Details', 'slug' => 'unit-details', 'route' => '/admin#/unit/details'],
                ['name' => 'Create Unit', 'slug' => 'unit-create', 'route' => '/admin#/unit/create'],
                ['name' => 'Edit Unit', 'slug' => 'unit-edit', 'route' => '/admin#/unit/edit'],
                ['name' => 'Delete Unit', 'slug' => 'unit-delete', 'route' => '/api/v1/units/destroy'],
                ['name' => 'Import Unit', 'slug' => 'unit-import', 'route' => '/api/v1/units/import'],
            ],
            // [MODULE:Product Management:END]

            // [MODULE:Product Management:START]
            // Product Management
            'Product Management' => [
                ['name' => 'View Product Warranty', 'slug' => 'product-warranty-view', 'route' => '/admin#/product-warranty/all'],
                ['name' => 'View Product Warranty Details', 'slug' => 'product-warranty-details', 'route' => '/admin#/product-warranty/details'],
                ['name' => 'Create Product Warranty', 'slug' => 'product-warranty-create', 'route' => '/admin#/product-warranty/create'],
                ['name' => 'Edit Product Warranty', 'slug' => 'product-warranty-edit', 'route' => '/admin#/product-warranty/edit'],
                ['name' => 'Delete Product Warranty', 'slug' => 'product-warranty-delete', 'route' => '/api/v1/product-warranties/destroy'],
                ['name' => 'Import Product Warranty', 'slug' => 'product-warranty-import', 'route' => '/api/v1/product-warranties/import'],
            ],
            // [MODULE:Product Management:END]

            // [MODULE:Product Management:START]
            // Product Management
            'Product Management' => [
                ['name' => 'View Product Question Answer', 'slug' => 'product-question-answer-view', 'route' => '/admin#/product-question-answer/all'],
                ['name' => 'View Product Question Answer Details', 'slug' => 'product-question-answer-details', 'route' => '/admin#/product-question-answer/details'],
                ['name' => 'Create Product Question Answer', 'slug' => 'product-question-answer-create', 'route' => '/admin#/product-question-answer/create'],
                ['name' => 'Edit Product Question Answer', 'slug' => 'product-question-answer-edit', 'route' => '/admin#/product-question-answer/edit'],
                ['name' => 'Delete Product Question Answer', 'slug' => 'product-question-answer-delete', 'route' => '/api/v1/product-question-answers/destroy'],
                ['name' => 'Import Product Question Answer', 'slug' => 'product-question-answer-import', 'route' => '/api/v1/product-question-answers/import'],
            ],
            // [MODULE:Product Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Warehouse', 'slug' => 'product-warehouse-view', 'route' => '/admin#/product-warehouse/all'],
                ['name' => 'View Product Warehouse Details', 'slug' => 'product-warehouse-details', 'route' => '/admin#/product-warehouse/details'],
                ['name' => 'Create Product Warehouse', 'slug' => 'product-warehouse-create', 'route' => '/admin#/product-warehouse/create'],
                ['name' => 'Edit Product Warehouse', 'slug' => 'product-warehouse-edit', 'route' => '/admin#/product-warehouse/edit'],
                ['name' => 'Delete Product Warehouse', 'slug' => 'product-warehouse-delete', 'route' => '/api/v1/product-warehouses/destroy'],
                ['name' => 'Import Product Warehouse', 'slug' => 'product-warehouse-import', 'route' => '/api/v1/product-warehouses/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Warehouse Room', 'slug' => 'product-warehouse-room-view', 'route' => '/admin#/product-warehouse-room/all'],
                ['name' => 'View Product Warehouse Room Details', 'slug' => 'product-warehouse-room-details', 'route' => '/admin#/product-warehouse-room/details'],
                ['name' => 'Create Product Warehouse Room', 'slug' => 'product-warehouse-room-create', 'route' => '/admin#/product-warehouse-room/create'],
                ['name' => 'Edit Product Warehouse Room', 'slug' => 'product-warehouse-room-edit', 'route' => '/admin#/product-warehouse-room/edit'],
                ['name' => 'Delete Product Warehouse Room', 'slug' => 'product-warehouse-room-delete', 'route' => '/api/v1/product-warehouse-rooms/destroy'],
                ['name' => 'Import Product Warehouse Room', 'slug' => 'product-warehouse-room-import', 'route' => '/api/v1/product-warehouse-rooms/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Warehouse Room Carton', 'slug' => 'product-warehouse-room-carton-view', 'route' => '/admin#/product-warehouse-room-carton/all'],
                ['name' => 'View Product Warehouse Room Carton Details', 'slug' => 'product-warehouse-room-carton-details', 'route' => '/admin#/product-warehouse-room-carton/details'],
                ['name' => 'Create Product Warehouse Room Carton', 'slug' => 'product-warehouse-room-carton-create', 'route' => '/admin#/product-warehouse-room-carton/create'],
                ['name' => 'Edit Product Warehouse Room Carton', 'slug' => 'product-warehouse-room-carton-edit', 'route' => '/admin#/product-warehouse-room-carton/edit'],
                ['name' => 'Delete Product Warehouse Room Carton', 'slug' => 'product-warehouse-room-carton-delete', 'route' => '/api/v1/product-warehouse-room-cartons/destroy'],
                ['name' => 'Import Product Warehouse Room Carton', 'slug' => 'product-warehouse-room-carton-import', 'route' => '/api/v1/product-warehouse-room-cartons/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Supplier Source Type', 'slug' => 'supplier-source-type-view', 'route' => '/admin#/supplier-source-type/all'],
                ['name' => 'View Supplier Source Type Details', 'slug' => 'supplier-source-type-details', 'route' => '/admin#/supplier-source-type/details'],
                ['name' => 'Create Supplier Source Type', 'slug' => 'supplier-source-type-create', 'route' => '/admin#/supplier-source-type/create'],
                ['name' => 'Edit Supplier Source Type', 'slug' => 'supplier-source-type-edit', 'route' => '/admin#/supplier-source-type/edit'],
                ['name' => 'Delete Supplier Source Type', 'slug' => 'supplier-source-type-delete', 'route' => '/api/v1/supplier-source-types/destroy'],
                ['name' => 'Import Supplier Source Type', 'slug' => 'supplier-source-type-import', 'route' => '/api/v1/supplier-source-types/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Supplier', 'slug' => 'product-supplier-view', 'route' => '/admin#/product-supplier/all'],
                ['name' => 'View Product Supplier Details', 'slug' => 'product-supplier-details', 'route' => '/admin#/product-supplier/details'],
                ['name' => 'Create Product Supplier', 'slug' => 'product-supplier-create', 'route' => '/admin#/product-supplier/create'],
                ['name' => 'Edit Product Supplier', 'slug' => 'product-supplier-edit', 'route' => '/admin#/product-supplier/edit'],
                ['name' => 'Delete Product Supplier', 'slug' => 'product-supplier-delete', 'route' => '/api/v1/product-suppliers/destroy'],
                ['name' => 'Import Product Supplier', 'slug' => 'product-supplier-import', 'route' => '/api/v1/product-suppliers/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Purchase Other Charge', 'slug' => 'product-purchase-other-charge-view', 'route' => '/admin#/product-purchase-other-charge/all'],
                ['name' => 'View Product Purchase Other Charge Details', 'slug' => 'product-purchase-other-charge-details', 'route' => '/admin#/product-purchase-other-charge/details'],
                ['name' => 'Create Product Purchase Other Charge', 'slug' => 'product-purchase-other-charge-create', 'route' => '/admin#/product-purchase-other-charge/create'],
                ['name' => 'Edit Product Purchase Other Charge', 'slug' => 'product-purchase-other-charge-edit', 'route' => '/admin#/product-purchase-other-charge/edit'],
                ['name' => 'Delete Product Purchase Other Charge', 'slug' => 'product-purchase-other-charge-delete', 'route' => '/api/v1/product-purchase-other-charges/destroy'],
                ['name' => 'Import Product Purchase Other Charge', 'slug' => 'product-purchase-other-charge-import', 'route' => '/api/v1/product-purchase-other-charges/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Purchase Quotation', 'slug' => 'product-purchase-quotation-view', 'route' => '/admin#/product-purchase-quotation/all'],
                ['name' => 'View Product Purchase Quotation Details', 'slug' => 'product-purchase-quotation-details', 'route' => '/admin#/product-purchase-quotation/details'],
                ['name' => 'Create Product Purchase Quotation', 'slug' => 'product-purchase-quotation-create', 'route' => '/admin#/product-purchase-quotation/create'],
                ['name' => 'Edit Product Purchase Quotation', 'slug' => 'product-purchase-quotation-edit', 'route' => '/admin#/product-purchase-quotation/edit'],
                ['name' => 'Delete Product Purchase Quotation', 'slug' => 'product-purchase-quotation-delete', 'route' => '/api/v1/product-purchase-quotations/destroy'],
                ['name' => 'Import Product Purchase Quotation', 'slug' => 'product-purchase-quotation-import', 'route' => '/api/v1/product-purchase-quotations/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Purchase Order', 'slug' => 'product-purchase-order-view', 'route' => '/admin#/product-purchase-order/all'],
                ['name' => 'View Product Purchase Order Details', 'slug' => 'product-purchase-order-details', 'route' => '/admin#/product-purchase-order/details'],
                ['name' => 'Create Product Purchase Order', 'slug' => 'product-purchase-order-create', 'route' => '/admin#/product-purchase-order/create'],
                ['name' => 'Edit Product Purchase Order', 'slug' => 'product-purchase-order-edit', 'route' => '/admin#/product-purchase-order/edit'],
                ['name' => 'Delete Product Purchase Order', 'slug' => 'product-purchase-order-delete', 'route' => '/api/v1/product-purchase-orders/destroy'],
                ['name' => 'Import Product Purchase Order', 'slug' => 'product-purchase-order-import', 'route' => '/api/v1/product-purchase-orders/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Inventory Management:START]
            // Inventory Management
            'Inventory Management' => [
                ['name' => 'View Product Stock', 'slug' => 'product-stock-view', 'route' => '/admin#/product-stock/all'],
                ['name' => 'View Product Stock Details', 'slug' => 'product-stock-details', 'route' => '/admin#/product-stock/details'],
                ['name' => 'Create Product Stock', 'slug' => 'product-stock-create', 'route' => '/admin#/product-stock/create'],
                ['name' => 'Edit Product Stock', 'slug' => 'product-stock-edit', 'route' => '/admin#/product-stock/edit'],
                ['name' => 'Delete Product Stock', 'slug' => 'product-stock-delete', 'route' => '/api/v1/product-stocks/destroy'],
                ['name' => 'Import Product Stock', 'slug' => 'product-stock-import', 'route' => '/api/v1/product-stocks/import'],
            ],
            // [MODULE:Inventory Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Accounts Configuration', 'slug' => 'accounts-configuration-view', 'route' => '/admin#/accounts-configuration/all'],
                ['name' => 'View Accounts Configuration Details', 'slug' => 'accounts-configuration-details', 'route' => '/admin#/accounts-configuration/details'],
                ['name' => 'Create Accounts Configuration', 'slug' => 'accounts-configuration-create', 'route' => '/admin#/accounts-configuration/create'],
                ['name' => 'Edit Accounts Configuration', 'slug' => 'accounts-configuration-edit', 'route' => '/admin#/accounts-configuration/edit'],
                ['name' => 'Delete Accounts Configuration', 'slug' => 'accounts-configuration-delete', 'route' => '/api/v1/accounts-configurations/destroy'],
                ['name' => 'Import Accounts Configuration', 'slug' => 'accounts-configuration-import', 'route' => '/api/v1/accounts-configurations/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Account Type', 'slug' => 'account-type-view', 'route' => '/admin#/account-type/all'],
                ['name' => 'View Account Type Details', 'slug' => 'account-type-details', 'route' => '/admin#/account-type/details'],
                ['name' => 'Create Account Type', 'slug' => 'account-type-create', 'route' => '/admin#/account-type/create'],
                ['name' => 'Edit Account Type', 'slug' => 'account-type-edit', 'route' => '/admin#/account-type/edit'],
                ['name' => 'Delete Account Type', 'slug' => 'account-type-delete', 'route' => '/api/v1/account-types/destroy'],
                ['name' => 'Import Account Type', 'slug' => 'account-type-import', 'route' => '/api/v1/account-types/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Account Group', 'slug' => 'account-group-view', 'route' => '/admin#/account-group/all'],
                ['name' => 'View Account Group Details', 'slug' => 'account-group-details', 'route' => '/admin#/account-group/details'],
                ['name' => 'Create Account Group', 'slug' => 'account-group-create', 'route' => '/admin#/account-group/create'],
                ['name' => 'Edit Account Group', 'slug' => 'account-group-edit', 'route' => '/admin#/account-group/edit'],
                ['name' => 'Delete Account Group', 'slug' => 'account-group-delete', 'route' => '/api/v1/account-groups/destroy'],
                ['name' => 'Import Account Group', 'slug' => 'account-group-import', 'route' => '/api/v1/account-groups/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Account Subsidiary Ledger', 'slug' => 'account-subsidiary-ledger-view', 'route' => '/admin#/account-subsidiary-ledger/all'],
                ['name' => 'View Account Subsidiary Ledger Details', 'slug' => 'account-subsidiary-ledger-details', 'route' => '/admin#/account-subsidiary-ledger/details'],
                ['name' => 'Create Account Subsidiary Ledger', 'slug' => 'account-subsidiary-ledger-create', 'route' => '/admin#/account-subsidiary-ledger/create'],
                ['name' => 'Edit Account Subsidiary Ledger', 'slug' => 'account-subsidiary-ledger-edit', 'route' => '/admin#/account-subsidiary-ledger/edit'],
                ['name' => 'Delete Account Subsidiary Ledger', 'slug' => 'account-subsidiary-ledger-delete', 'route' => '/api/v1/account-subsidiary-ledgers/destroy'],
                ['name' => 'Import Account Subsidiary Ledger', 'slug' => 'account-subsidiary-ledger-import', 'route' => '/api/v1/account-subsidiary-ledgers/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Account Transaction', 'slug' => 'account-transaction-view', 'route' => '/admin#/account-transaction/all'],
                ['name' => 'View Account Transaction Details', 'slug' => 'account-transaction-details', 'route' => '/admin#/account-transaction/details'],
                ['name' => 'Create Account Transaction', 'slug' => 'account-transaction-create', 'route' => '/admin#/account-transaction/create'],
                ['name' => 'Edit Account Transaction', 'slug' => 'account-transaction-edit', 'route' => '/admin#/account-transaction/edit'],
                ['name' => 'Delete Account Transaction', 'slug' => 'account-transaction-delete', 'route' => '/api/v1/account-transactions/destroy'],
                ['name' => 'Import Account Transaction', 'slug' => 'account-transaction-import', 'route' => '/api/v1/account-transactions/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Payment Voucher', 'slug' => 'payment-voucher-view', 'route' => '/admin#/payment-voucher/all'],
                ['name' => 'View Payment Voucher Details', 'slug' => 'payment-voucher-details', 'route' => '/admin#/payment-voucher/details'],
                ['name' => 'Create Payment Voucher', 'slug' => 'payment-voucher-create', 'route' => '/admin#/payment-voucher/create'],
                ['name' => 'Edit Payment Voucher', 'slug' => 'payment-voucher-edit', 'route' => '/admin#/payment-voucher/edit'],
                ['name' => 'Delete Payment Voucher', 'slug' => 'payment-voucher-delete', 'route' => '/api/v1/payment-vouchers/destroy'],
                ['name' => 'Import Payment Voucher', 'slug' => 'payment-voucher-import', 'route' => '/api/v1/payment-vouchers/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Payment Type', 'slug' => 'payment-type-view', 'route' => '/admin#/payment-type/all'],
                ['name' => 'View Payment Type Details', 'slug' => 'payment-type-details', 'route' => '/admin#/payment-type/details'],
                ['name' => 'Create Payment Type', 'slug' => 'payment-type-create', 'route' => '/admin#/payment-type/create'],
                ['name' => 'Edit Payment Type', 'slug' => 'payment-type-edit', 'route' => '/admin#/payment-type/edit'],
                ['name' => 'Delete Payment Type', 'slug' => 'payment-type-delete', 'route' => '/api/v1/payment-types/destroy'],
                ['name' => 'Import Payment Type', 'slug' => 'payment-type-import', 'route' => '/api/v1/payment-types/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Tax', 'slug' => 'tax-view', 'route' => '/admin#/tax/all'],
                ['name' => 'View Tax Details', 'slug' => 'tax-details', 'route' => '/admin#/tax/details'],
                ['name' => 'Create Tax', 'slug' => 'tax-create', 'route' => '/admin#/tax/create'],
                ['name' => 'Edit Tax', 'slug' => 'tax-edit', 'route' => '/admin#/tax/edit'],
                ['name' => 'Delete Tax', 'slug' => 'tax-delete', 'route' => '/api/v1/taxes/destroy'],
                ['name' => 'Import Tax', 'slug' => 'tax-import', 'route' => '/api/v1/taxes/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Expense Category', 'slug' => 'expense-category-view', 'route' => '/admin#/expense-category/all'],
                ['name' => 'View Expense Category Details', 'slug' => 'expense-category-details', 'route' => '/admin#/expense-category/details'],
                ['name' => 'Create Expense Category', 'slug' => 'expense-category-create', 'route' => '/admin#/expense-category/create'],
                ['name' => 'Edit Expense Category', 'slug' => 'expense-category-edit', 'route' => '/admin#/expense-category/edit'],
                ['name' => 'Delete Expense Category', 'slug' => 'expense-category-delete', 'route' => '/api/v1/expense-categories/destroy'],
                ['name' => 'Import Expense Category', 'slug' => 'expense-category-import', 'route' => '/api/v1/expense-categories/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Expense', 'slug' => 'expense-view', 'route' => '/admin#/expense/all'],
                ['name' => 'View Expense Details', 'slug' => 'expense-details', 'route' => '/admin#/expense/details'],
                ['name' => 'Create Expense', 'slug' => 'expense-create', 'route' => '/admin#/expense/create'],
                ['name' => 'Edit Expense', 'slug' => 'expense-edit', 'route' => '/admin#/expense/edit'],
                ['name' => 'Delete Expense', 'slug' => 'expense-delete', 'route' => '/api/v1/expenses/destroy'],
                ['name' => 'Import Expense', 'slug' => 'expense-import', 'route' => '/api/v1/expenses/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Money Deposit', 'slug' => 'money-deposit-view', 'route' => '/admin#/money-deposit/all'],
                ['name' => 'View Money Deposit Details', 'slug' => 'money-deposit-details', 'route' => '/admin#/money-deposit/details'],
                ['name' => 'Create Money Deposit', 'slug' => 'money-deposit-create', 'route' => '/admin#/money-deposit/create'],
                ['name' => 'Edit Money Deposit', 'slug' => 'money-deposit-edit', 'route' => '/admin#/money-deposit/edit'],
                ['name' => 'Delete Money Deposit', 'slug' => 'money-deposit-delete', 'route' => '/api/v1/money-deposits/destroy'],
                ['name' => 'Import Money Deposit', 'slug' => 'money-deposit-import', 'route' => '/api/v1/money-deposits/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Money Transfer', 'slug' => 'money-transfer-view', 'route' => '/admin#/money-transfer/all'],
                ['name' => 'View Money Transfer Details', 'slug' => 'money-transfer-details', 'route' => '/admin#/money-transfer/details'],
                ['name' => 'Create Money Transfer', 'slug' => 'money-transfer-create', 'route' => '/admin#/money-transfer/create'],
                ['name' => 'Edit Money Transfer', 'slug' => 'money-transfer-edit', 'route' => '/admin#/money-transfer/edit'],
                ['name' => 'Delete Money Transfer', 'slug' => 'money-transfer-delete', 'route' => '/api/v1/money-transfers/destroy'],
                ['name' => 'Import Money Transfer', 'slug' => 'money-transfer-import', 'route' => '/api/v1/money-transfers/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Customer Payment', 'slug' => 'customer-payment-view', 'route' => '/admin#/customer-payment/all'],
                ['name' => 'View Customer Payment Details', 'slug' => 'customer-payment-details', 'route' => '/admin#/customer-payment/details'],
                ['name' => 'Create Customer Payment', 'slug' => 'customer-payment-create', 'route' => '/admin#/customer-payment/create'],
                ['name' => 'Edit Customer Payment', 'slug' => 'customer-payment-edit', 'route' => '/admin#/customer-payment/edit'],
                ['name' => 'Delete Customer Payment', 'slug' => 'customer-payment-delete', 'route' => '/api/v1/customer-payments/destroy'],
                ['name' => 'Import Customer Payment', 'slug' => 'customer-payment-import', 'route' => '/api/v1/customer-payments/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Supplier Payment', 'slug' => 'supplier-payment-view', 'route' => '/admin#/supplier-payment/all'],
                ['name' => 'View Supplier Payment Details', 'slug' => 'supplier-payment-details', 'route' => '/admin#/supplier-payment/details'],
                ['name' => 'Create Supplier Payment', 'slug' => 'supplier-payment-create', 'route' => '/admin#/supplier-payment/create'],
                ['name' => 'Edit Supplier Payment', 'slug' => 'supplier-payment-edit', 'route' => '/admin#/supplier-payment/edit'],
                ['name' => 'Delete Supplier Payment', 'slug' => 'supplier-payment-delete', 'route' => '/api/v1/supplier-payments/destroy'],
                ['name' => 'Import Supplier Payment', 'slug' => 'supplier-payment-import', 'route' => '/api/v1/supplier-payments/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Account Management:START]
            // Account Management
            'Account Management' => [
                ['name' => 'View Purchase Payment', 'slug' => 'purchase-payment-view', 'route' => '/admin#/purchase-payment/all'],
                ['name' => 'View Purchase Payment Details', 'slug' => 'purchase-payment-details', 'route' => '/admin#/purchase-payment/details'],
                ['name' => 'Create Purchase Payment', 'slug' => 'purchase-payment-create', 'route' => '/admin#/purchase-payment/create'],
                ['name' => 'Edit Purchase Payment', 'slug' => 'purchase-payment-edit', 'route' => '/admin#/purchase-payment/edit'],
                ['name' => 'Delete Purchase Payment', 'slug' => 'purchase-payment-delete', 'route' => '/api/v1/purchase-payments/destroy'],
                ['name' => 'Import Purchase Payment', 'slug' => 'purchase-payment-import', 'route' => '/api/v1/purchase-payments/import'],
            ],
            // [MODULE:Account Management:END]

            // [MODULE:Mlm Management:START]
            // Mlm Management
            'Mlm Management' => [
                ['name' => 'View Mlm Commission Setting', 'slug' => 'mlm-commission-setting-view', 'route' => '/admin#/mlm-commission-setting/all'],
                ['name' => 'View Mlm Commission Setting Details', 'slug' => 'mlm-commission-setting-details', 'route' => '/admin#/mlm-commission-setting/details'],
                ['name' => 'Create Mlm Commission Setting', 'slug' => 'mlm-commission-setting-create', 'route' => '/admin#/mlm-commission-setting/create'],
                ['name' => 'Edit Mlm Commission Setting', 'slug' => 'mlm-commission-setting-edit', 'route' => '/admin#/mlm-commission-setting/edit'],
                ['name' => 'Delete Mlm Commission Setting', 'slug' => 'mlm-commission-setting-delete', 'route' => '/api/v1/mlm-commission-settings/destroy'],
                ['name' => 'Import Mlm Commission Setting', 'slug' => 'mlm-commission-setting-import', 'route' => '/api/v1/mlm-commission-settings/import'],
            ],
            // [MODULE:Mlm Management:END]

            // [MODULE:Mlm Management:START]
            // Mlm Management
            'Mlm Management' => [
                ['name' => 'View Commission Rate', 'slug' => 'commission-rate-view', 'route' => '/admin#/commission-rate/all'],
                ['name' => 'View Commission Rate Details', 'slug' => 'commission-rate-details', 'route' => '/admin#/commission-rate/details'],
                ['name' => 'Create Commission Rate', 'slug' => 'commission-rate-create', 'route' => '/admin#/commission-rate/create'],
                ['name' => 'Edit Commission Rate', 'slug' => 'commission-rate-edit', 'route' => '/admin#/commission-rate/edit'],
                ['name' => 'Delete Commission Rate', 'slug' => 'commission-rate-delete', 'route' => '/api/v1/commission-rates/destroy'],
                ['name' => 'Import Commission Rate', 'slug' => 'commission-rate-import', 'route' => '/api/v1/commission-rates/import'],
            ],
            // [MODULE:Mlm Management:END]

            // [MODULE:Mlm Management:START]
            // Mlm Management
            'Mlm Management' => [
                ['name' => 'View Mlm Commission', 'slug' => 'mlm-commission-view', 'route' => '/admin#/mlm-commission/all'],
                ['name' => 'View Mlm Commission Details', 'slug' => 'mlm-commission-details', 'route' => '/admin#/mlm-commission/details'],
                ['name' => 'Create Mlm Commission', 'slug' => 'mlm-commission-create', 'route' => '/admin#/mlm-commission/create'],
                ['name' => 'Edit Mlm Commission', 'slug' => 'mlm-commission-edit', 'route' => '/admin#/mlm-commission/edit'],
                ['name' => 'Delete Mlm Commission', 'slug' => 'mlm-commission-delete', 'route' => '/api/v1/mlm-commissions/destroy'],
                ['name' => 'Import Mlm Commission', 'slug' => 'mlm-commission-import', 'route' => '/api/v1/mlm-commissions/import'],
            ],
            // [MODULE:Mlm Management:END]

            // [MODULE:Mlm Management:START]
            // Mlm Management
            'Mlm Management' => [
                ['name' => 'View Passive Income Content', 'slug' => 'passive-income-content-view', 'route' => '/admin#/passive-income-content/all'],
                ['name' => 'View Passive Income Content Details', 'slug' => 'passive-income-content-details', 'route' => '/admin#/passive-income-content/details'],
                ['name' => 'Create Passive Income Content', 'slug' => 'passive-income-content-create', 'route' => '/admin#/passive-income-content/create'],
                ['name' => 'Edit Passive Income Content', 'slug' => 'passive-income-content-edit', 'route' => '/admin#/passive-income-content/edit'],
                ['name' => 'Delete Passive Income Content', 'slug' => 'passive-income-content-delete', 'route' => '/api/v1/passive-income-contents/destroy'],
                ['name' => 'Import Passive Income Content', 'slug' => 'passive-income-content-import', 'route' => '/api/v1/passive-income-contents/import'],
            ],
            // [MODULE:Mlm Management:END]

            // [MODULE:Mlm Management:START]
            // Mlm Management
            'Mlm Management' => [
                ['name' => 'View Mlm Wallet Transaction', 'slug' => 'mlm-wallet-transaction-view', 'route' => '/admin#/mlm-wallet-transaction/all'],
                ['name' => 'View Mlm Wallet Transaction Details', 'slug' => 'mlm-wallet-transaction-details', 'route' => '/admin#/mlm-wallet-transaction/details'],
                ['name' => 'Create Mlm Wallet Transaction', 'slug' => 'mlm-wallet-transaction-create', 'route' => '/admin#/mlm-wallet-transaction/create'],
                ['name' => 'Edit Mlm Wallet Transaction', 'slug' => 'mlm-wallet-transaction-edit', 'route' => '/admin#/mlm-wallet-transaction/edit'],
                ['name' => 'Delete Mlm Wallet Transaction', 'slug' => 'mlm-wallet-transaction-delete', 'route' => '/api/v1/mlm-wallet-transactions/destroy'],
                ['name' => 'Import Mlm Wallet Transaction', 'slug' => 'mlm-wallet-transaction-import', 'route' => '/api/v1/mlm-wallet-transactions/import'],
            ],
            // [MODULE:Mlm Management:END]

            // [MODULE:Mlm Management:START]
            // Mlm Management
            'Mlm Management' => [
                ['name' => 'View Mlm Withdrawal Request', 'slug' => 'mlm-withdrawal-request-view', 'route' => '/admin#/mlm-withdrawal-request/all'],
                ['name' => 'View Mlm Withdrawal Request Details', 'slug' => 'mlm-withdrawal-request-details', 'route' => '/admin#/mlm-withdrawal-request/details'],
                ['name' => 'Create Mlm Withdrawal Request', 'slug' => 'mlm-withdrawal-request-create', 'route' => '/admin#/mlm-withdrawal-request/create'],
                ['name' => 'Edit Mlm Withdrawal Request', 'slug' => 'mlm-withdrawal-request-edit', 'route' => '/admin#/mlm-withdrawal-request/edit'],
                ['name' => 'Delete Mlm Withdrawal Request', 'slug' => 'mlm-withdrawal-request-delete', 'route' => '/api/v1/mlm-withdrawal-requests/destroy'],
                ['name' => 'Import Mlm Withdrawal Request', 'slug' => 'mlm-withdrawal-request-import', 'route' => '/api/v1/mlm-withdrawal-requests/import'],
            ],
            // [MODULE:Mlm Management:END]

            // [MODULE:Marketing Management:START]
            // Marketing Management
            'Marketing Management' => [
                ['name' => 'View Push Notification', 'slug' => 'push-notification-view', 'route' => '/admin#/push-notification/all'],
                ['name' => 'View Push Notification Details', 'slug' => 'push-notification-details', 'route' => '/admin#/push-notification/details'],
                ['name' => 'Create Push Notification', 'slug' => 'push-notification-create', 'route' => '/admin#/push-notification/create'],
                ['name' => 'Edit Push Notification', 'slug' => 'push-notification-edit', 'route' => '/admin#/push-notification/edit'],
                ['name' => 'Delete Push Notification', 'slug' => 'push-notification-delete', 'route' => '/api/v1/push-notifications/destroy'],
                ['name' => 'Import Push Notification', 'slug' => 'push-notification-import', 'route' => '/api/v1/push-notifications/import'],
            ],
            // [MODULE:Marketing Management:END]

            // [MODULE:Marketing Management:START]
            // Marketing Management
            'Marketing Management' => [
                ['name' => 'View Sms Template', 'slug' => 'sms-template-view', 'route' => '/admin#/sms-template/all'],
                ['name' => 'View Sms Template Details', 'slug' => 'sms-template-details', 'route' => '/admin#/sms-template/details'],
                ['name' => 'Create Sms Template', 'slug' => 'sms-template-create', 'route' => '/admin#/sms-template/create'],
                ['name' => 'Edit Sms Template', 'slug' => 'sms-template-edit', 'route' => '/admin#/sms-template/edit'],
                ['name' => 'Delete Sms Template', 'slug' => 'sms-template-delete', 'route' => '/api/v1/sms-templates/destroy'],
                ['name' => 'Import Sms Template', 'slug' => 'sms-template-import', 'route' => '/api/v1/sms-templates/import'],
            ],
            // [MODULE:Marketing Management:END]

            // [MODULE:Marketing Management:START]
            // Marketing Management
            'Marketing Management' => [
                ['name' => 'View Sms History', 'slug' => 'sms-history-view', 'route' => '/admin#/sms-history/all'],
                ['name' => 'View Sms History Details', 'slug' => 'sms-history-details', 'route' => '/admin#/sms-history/details'],
                ['name' => 'Create Sms History', 'slug' => 'sms-history-create', 'route' => '/admin#/sms-history/create'],
                ['name' => 'Edit Sms History', 'slug' => 'sms-history-edit', 'route' => '/admin#/sms-history/edit'],
                ['name' => 'Delete Sms History', 'slug' => 'sms-history-delete', 'route' => '/api/v1/sms-histories/destroy'],
                ['name' => 'Import Sms History', 'slug' => 'sms-history-import', 'route' => '/api/v1/sms-histories/import'],
            ],
            // [MODULE:Marketing Management:END]

            // [MODULE:Marketing Management:START]
            // Marketing Management
            'Marketing Management' => [
                ['name' => 'View Email Template', 'slug' => 'email-template-view', 'route' => '/admin#/email-template/all'],
                ['name' => 'View Email Template Details', 'slug' => 'email-template-details', 'route' => '/admin#/email-template/details'],
                ['name' => 'Create Email Template', 'slug' => 'email-template-create', 'route' => '/admin#/email-template/create'],
                ['name' => 'Edit Email Template', 'slug' => 'email-template-edit', 'route' => '/admin#/email-template/edit'],
                ['name' => 'Delete Email Template', 'slug' => 'email-template-delete', 'route' => '/api/v1/email-templates/destroy'],
                ['name' => 'Import Email Template', 'slug' => 'email-template-import', 'route' => '/api/v1/email-templates/import'],
            ],
            // [MODULE:Marketing Management:END]

            // [MODULE:Order Management:START]
            // Order Management
            'Order Management' => [
                ['name' => 'View Order Return', 'slug' => 'order-return-view', 'route' => '/admin#/order-return/all'],
                ['name' => 'View Order Return Details', 'slug' => 'order-return-details', 'route' => '/admin#/order-return/details'],
                ['name' => 'Create Order Return', 'slug' => 'order-return-create', 'route' => '/admin#/order-return/create'],
                ['name' => 'Edit Order Return', 'slug' => 'order-return-edit', 'route' => '/admin#/order-return/edit'],
                ['name' => 'Delete Order Return', 'slug' => 'order-return-delete', 'route' => '/api/v1/order-returns/destroy'],
                ['name' => 'Import Order Return', 'slug' => 'order-return-import', 'route' => '/api/v1/order-returns/import'],
            ],
            // [MODULE:Order Management:END]

            // [MODULE:Order Management:START]
            // Order Management
            'Order Management' => [
                ['name' => 'View Order Refund', 'slug' => 'order-refund-view', 'route' => '/admin#/order-refund/all'],
                ['name' => 'View Order Refund Details', 'slug' => 'order-refund-details', 'route' => '/admin#/order-refund/details'],
                ['name' => 'Create Order Refund', 'slug' => 'order-refund-create', 'route' => '/admin#/order-refund/create'],
                ['name' => 'Edit Order Refund', 'slug' => 'order-refund-edit', 'route' => '/admin#/order-refund/edit'],
                ['name' => 'Delete Order Refund', 'slug' => 'order-refund-delete', 'route' => '/api/v1/order-refunds/destroy'],
                ['name' => 'Import Order Refund', 'slug' => 'order-refund-import', 'route' => '/api/v1/order-refunds/import'],
            ],
            // [MODULE:Order Management:END]

            // [MODULE:Order Management:START]
            // Order Management
            'Order Management' => [
                ['name' => 'View Order Exchange', 'slug' => 'order-exchange-view', 'route' => '/admin#/order-exchange/all'],
                ['name' => 'View Order Exchange Details', 'slug' => 'order-exchange-details', 'route' => '/admin#/order-exchange/details'],
                ['name' => 'Create Order Exchange', 'slug' => 'order-exchange-create', 'route' => '/admin#/order-exchange/create'],
                ['name' => 'Edit Order Exchange', 'slug' => 'order-exchange-edit', 'route' => '/admin#/order-exchange/edit'],
                ['name' => 'Delete Order Exchange', 'slug' => 'order-exchange-delete', 'route' => '/api/v1/order-exchanges/destroy'],
                ['name' => 'Import Order Exchange', 'slug' => 'order-exchange-import', 'route' => '/api/v1/order-exchanges/import'],
            ],
            // [MODULE:Order Management:END]
        ];

        // Insert permissions
        foreach ($permissions as $category => $items) {
            foreach ($items as $permission) {
                Permission::firstOrCreate(
                    ['slug' => $permission['slug']],
                    [
                        'name' => $permission['name'],
                        'route' => $permission['route'],
                        'category' => $category,
                        'status' => 'active'
                    ]
                );
            }
        }
    }
}
