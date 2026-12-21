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
