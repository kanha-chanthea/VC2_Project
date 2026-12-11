<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            ['name' => 'login', 'display_name' => 'Login', 'group' => 'Authentication'],
            ['name' => 'logout', 'display_name' => 'Logout', 'group' => 'Authentication'],
            ['name' => 'change-password', 'display_name' => 'Change Password', 'group' => 'Authentication'],
            ['name' => 'update-own-profile', 'display_name' => 'Update Own Profile', 'group' => 'Authentication'],

            ['name' => 'view-users', 'display_name' => 'View Users', 'group' => 'User Management'],
            ['name' => 'create-users', 'display_name' => 'Create Users', 'group' => 'User Management'],
            ['name' => 'edit-users', 'display_name' => 'Edit Users', 'group' => 'User Management'],
            ['name' => 'delete-users', 'display_name' => 'Delete Users', 'group' => 'User Management'],
            ['name' => 'deactivate-users', 'display_name' => 'Deactivate Users', 'group' => 'User Management'],
            ['name' => 'assign-roles', 'display_name' => 'Assign Roles', 'group' => 'User Management'],

            ['name' => 'view-roles', 'display_name' => 'View Roles', 'group' => 'Role & Permission Management'],
            ['name' => 'create-roles', 'display_name' => 'Create Roles', 'group' => 'Role & Permission Management'],
            ['name' => 'edit-roles', 'display_name' => 'Edit Roles', 'group' => 'Role & Permission Management'],
            ['name' => 'delete-roles', 'display_name' => 'Delete Roles', 'group' => 'Role & Permission Management'],
            ['name' => 'assign-permissions', 'display_name' => 'Assign Permissions', 'group' => 'Role & Permission Management'],

            ['name' => 'view-partners', 'display_name' => 'View Partners', 'group' => 'Partner Organization Management'],
            ['name' => 'register-partner', 'display_name' => 'Register Partner', 'group' => 'Partner Organization Management'],
            ['name' => 'edit-partner', 'display_name' => 'Edit Partner', 'group' => 'Partner Organization Management'],
            ['name' => 'archive-partner', 'display_name' => 'Archive Partner', 'group' => 'Partner Organization Management'],
            ['name' => 'delete-partner', 'display_name' => 'Delete Partner', 'group' => 'Partner Organization Management'],

            ['name' => 'view-contacts', 'display_name' => 'View Contacts', 'group' => 'Contact Person Management'],
            ['name' => 'add-contact', 'display_name' => 'Add Contact', 'group' => 'Contact Person Management'],
            ['name' => 'edit-contact', 'display_name' => 'Edit Contact', 'group' => 'Contact Person Management'],
            ['name' => 'delete-contact', 'display_name' => 'Delete Contact', 'group' => 'Contact Person Management'],

            ['name' => 'view-partnership-categories', 'display_name' => 'View Partnership Categories', 'group' => 'Partnership Categories'],
            ['name' => 'create-partnership-categories', 'display_name' => 'Create Partnership Categories', 'group' => 'Partnership Categories'],
            ['name' => 'edit-partnership-categories', 'display_name' => 'Edit Partnership Categories', 'group' => 'Partnership Categories'],
            ['name' => 'delete-partnership-categories', 'display_name' => 'Delete Partnership Categories', 'group' => 'Partnership Categories'],

            ['name' => 'view-agreement-categories', 'display_name' => 'View Agreement Categories', 'group' => 'Agreement Categories'],
            ['name' => 'create-agreement-categories', 'display_name' => 'Create Agreement Categories', 'group' => 'Agreement Categories'],
            ['name' => 'edit-agreement-categories', 'display_name' => 'Edit Agreement Categories', 'group' => 'Agreement Categories'],
            ['name' => 'delete-agreement-categories', 'display_name' => 'Delete Agreement Categories', 'group' => 'Agreement Categories'],

            ['name' => 'view-agreements', 'display_name' => 'View Agreements', 'group' => 'MoU / Agreement Management'],
            ['name' => 'create-agreement', 'display_name' => 'Create Agreement', 'group' => 'MoU / Agreement Management'],
            ['name' => 'edit-agreement', 'display_name' => 'Edit Agreement', 'group' => 'MoU / Agreement Management'],
            ['name' => 'renew-agreement', 'display_name' => 'Renew Agreement', 'group' => 'MoU / Agreement Management'],
            ['name' => 'upload-agreement', 'display_name' => 'Upload Agreement', 'group' => 'MoU / Agreement Management'],
            ['name' => 'delete-agreement', 'display_name' => 'Delete Agreement', 'group' => 'MoU / Agreement Management'],
            ['name' => 'track-agreement-status', 'display_name' => 'Track Agreement Status', 'group' => 'MoU / Agreement Management'],

            ['name' => 'view-meetings', 'display_name' => 'View Meetings', 'group' => 'Meeting Management'],
            ['name' => 'record-meeting', 'display_name' => 'Record Meeting', 'group' => 'Meeting Management'],
            ['name' => 'edit-meeting', 'display_name' => 'Edit Meeting', 'group' => 'Meeting Management'],
            ['name' => 'delete-meeting', 'display_name' => 'Delete Meeting', 'group' => 'Meeting Management'],

            ['name' => 'view-activities', 'display_name' => 'View Activities', 'group' => 'Follow-up Activities'],
            ['name' => 'create-activities', 'display_name' => 'Create Activities', 'group' => 'Follow-up Activities'],
            ['name' => 'edit-activities', 'display_name' => 'Edit Activities', 'group' => 'Follow-up Activities'],
            ['name' => 'delete-activities', 'display_name' => 'Delete Activities', 'group' => 'Follow-up Activities'],
            ['name' => 'schedule-activities', 'display_name' => 'Schedule Activities', 'group' => 'Follow-up Activities'],
            ['name' => 'update-activity-status', 'display_name' => 'Update Activity Status', 'group' => 'Follow-up Activities'],

            ['name' => 'view-outcomes', 'display_name' => 'View Outcomes', 'group' => 'Partnership Outcomes'],
            ['name' => 'add-outcomes', 'display_name' => 'Add Outcomes', 'group' => 'Partnership Outcomes'],
            ['name' => 'edit-outcomes', 'display_name' => 'Edit Outcomes', 'group' => 'Partnership Outcomes'],
            ['name' => 'delete-outcomes', 'display_name' => 'Delete Outcomes', 'group' => 'Partnership Outcomes'],

            ['name' => 'upload-files', 'display_name' => 'Upload Files', 'group' => 'Supporting Documents'],
            ['name' => 'download-files', 'display_name' => 'Download Files', 'group' => 'Supporting Documents'],
            ['name' => 'delete-files', 'display_name' => 'Delete Files', 'group' => 'Supporting Documents'],

            ['name' => 'admin-dashboard', 'display_name' => 'Admin Dashboard', 'group' => 'Dashboard'],
            ['name' => 'manager-dashboard', 'display_name' => 'Manager Dashboard', 'group' => 'Dashboard'],
            ['name' => 'partnership-dashboard', 'display_name' => 'Partnership Dashboard', 'group' => 'Dashboard'],
            ['name' => 'executive-dashboard', 'display_name' => 'Executive Dashboard', 'group' => 'Dashboard'],
            ['name' => 'view-kpis', 'display_name' => 'View KPIs', 'group' => 'Dashboard'],

            ['name' => 'view-reports', 'display_name' => 'View Reports', 'group' => 'Reports'],
            ['name' => 'generate-reports', 'display_name' => 'Generate Reports', 'group' => 'Reports'],
            ['name' => 'export-reports', 'display_name' => 'Export Reports', 'group' => 'Reports'],
            ['name' => 'partnership-statistics', 'display_name' => 'Partnership Statistics', 'group' => 'Reports'],
            ['name' => 'organization-performance-trends', 'display_name' => 'Organization Performance Trends', 'group' => 'Reports'],
            ['name' => 'partnership-impact-reports', 'display_name' => 'Partnership Impact Reports', 'group' => 'Reports'],

            ['name' => 'view-notifications', 'display_name' => 'View Notifications', 'group' => 'Notifications'],
            ['name' => 'configure-notifications', 'display_name' => 'Configure Notifications', 'group' => 'Notifications'],

            ['name' => 'view-settings', 'display_name' => 'View Settings', 'group' => 'System Settings'],
            ['name' => 'update-settings', 'display_name' => 'Update Settings', 'group' => 'System Settings'],
            ['name' => 'upload-system-documents', 'display_name' => 'Upload System Documents', 'group' => 'System Settings'],
            ['name' => 'backup-restore-system', 'display_name' => 'Backup/Restore System', 'group' => 'System Settings'],
            ['name' => 'audit-logs', 'display_name' => 'Audit Logs', 'group' => 'System Settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name'], 'guard_name' => 'web'],
                ['display_name' => $permission['display_name'], 'group' => $permission['group']]
            );
        }

        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            'Admin' => [],
            'Partnership Officer' => [
                'login', 'logout', 'change-password', 'update-own-profile',
                'view-partners', 'register-partner', 'edit-partner', 'archive-partner',
                'view-contacts', 'add-contact', 'edit-contact', 'delete-contact',
                'view-partnership-categories',
                'view-agreement-categories',
                'view-agreements', 'create-agreement', 'edit-agreement', 'renew-agreement',
                'upload-agreement', 'track-agreement-status',
                'view-meetings', 'record-meeting', 'edit-meeting',
                'view-activities', 'create-activities', 'edit-activities',
                'schedule-activities', 'update-activity-status',
                'view-activities', 'schedule-activities', 'update-activity-status',
                'view-outcomes', 'add-outcomes', 'edit-outcomes',
                'upload-files', 'download-files', 'delete-files',
                'partnership-dashboard', 'view-kpis',
                'view-reports', 'partnership-statistics',
                'view-notifications',
            ],
            'Manager' => [
                'login', 'logout', 'change-password', 'update-own-profile',
                'view-users',
                'view-partners',
                'view-contacts',
                'view-partnership-categories',
                'view-agreement-categories',
                'view-agreements', 'track-agreement-status',
                'view-meetings',
                'view-activities',
                'view-outcomes',
                'download-files',
                'manager-dashboard', 'executive-dashboard', 'view-kpis',
                'view-reports', 'generate-reports', 'export-reports', 'partnership-statistics',
                'organization-performance-trends', 'partnership-impact-reports',
                'view-notifications',
                'audit-logs',
            ],
        ];

        foreach ($roles as $roleName => $permissionNames) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($permissionNames);
        }
    }
}
