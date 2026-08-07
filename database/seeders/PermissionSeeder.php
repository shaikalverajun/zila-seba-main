<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Define Permissions
        $permissions = [
            // Users
            'view_any_user', 'view_user', 'create_user', 'update_user', 'delete_user',
            // Roles
            'view_any_role', 'view_role', 'create_role', 'update_role', 'delete_role',
            // Permissions
            'view_any_permission', 'view_permission', 'create_permission', 'update_permission', 'delete_permission',
            // Marketplace
            'view_any_marketplace_post', 'view_marketplace_post', 'create_marketplace_post', 'update_marketplace_post', 'delete_marketplace_post',
            // Donors
            'view_any_donor', 'view_donor', 'create_donor', 'update_donor', 'delete_donor',
            // Blood Requests
            'view_any_blood_request', 'view_blood_request', 'create_blood_request', 'update_blood_request', 'delete_blood_request',
            // Notices
            'view_any_notice', 'view_notice', 'create_notice', 'update_notice', 'delete_notice',
            // Blog
            'view_any_blog_post', 'view_blog_post', 'create_blog_post', 'update_blog_post', 'delete_blog_post',
            'view_any_blog_category', 'view_blog_category', 'create_blog_category', 'update_blog_category', 'delete_blog_category',
            // Pages
            'view_any_page', 'view_page', 'create_page', 'update_page', 'delete_page',
            // Shop
            'view_any_product', 'view_product', 'create_product', 'update_product', 'delete_product',
            'view_any_product_category', 'view_product_category', 'create_product_category', 'update_product_category', 'delete_product_category',
            'view_any_attribute', 'view_attribute', 'create_attribute', 'update_attribute', 'delete_attribute',
            'view_any_order', 'view_order', 'create_order', 'update_order', 'delete_order',
            // Service Directory
            'view_any_service_category', 'view_service_category', 'create_service_category', 'update_service_category', 'delete_service_category',
            'view_any_service_entry', 'view_service_entry', 'create_service_entry', 'update_service_entry', 'delete_service_entry',
            // Jobs
            'view_any_job_post', 'view_job_post', 'create_job_post', 'update_job_post', 'delete_job_post',
            'view_any_job_category', 'view_job_category', 'create_job_category', 'update_job_category', 'delete_job_category',
            // Healthcare
            'view_any_medical_facility', 'view_medical_facility', 'create_medical_facility', 'update_medical_facility', 'delete_medical_facility',
            'view_any_doctor', 'view_doctor', 'create_doctor', 'update_doctor', 'delete_doctor',
            // Banners
            'view_any_banner', 'view_banner', 'create_banner', 'update_banner', 'delete_banner',
            // Merchants (Zila Hat)
            'view_any_merchant', 'view_merchant', 'create_merchant', 'update_merchant', 'delete_merchant',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Create Super Admin Role
        $superAdminRole = Role::findOrCreate('super_admin');
        // Super Admin gets everything via Gate::before in AppServiceProvider

        // Create Moderator Role
        $moderatorRole = Role::findOrCreate('moderator');
        $moderatorRole->syncPermissions([
            'view_any_marketplace_post', 'view_marketplace_post', 'update_marketplace_post', 'delete_marketplace_post',
            'view_any_donor', 'view_donor', 'update_donor', 'delete_donor',
            'view_any_blood_request', 'view_blood_request', 'update_blood_request', 'delete_blood_request',
            'view_any_notice', 'view_notice', 'create_notice', 'update_notice', 'delete_notice',
            'view_any_job_post', 'view_job_post', 'update_job_post', 'delete_job_post',
            'view_any_medical_facility', 'view_medical_facility', 'update_medical_facility', 'delete_medical_facility',
            'view_any_merchant', 'view_merchant', 'update_merchant', 'delete_merchant',
        ]);

        // Assign Super Admin role to the first admin
        $admin = User::where('user_type', 'admin')->first();
        if ($admin) {
            $admin->assignRole($superAdminRole);
        }

        // Assign Moderator role to existing moderators
        $moderators = User::where('user_type', 'moderator')->get();
        foreach ($moderators as $moderator) {
            $moderator->assignRole($moderatorRole);
        }
    }
}
