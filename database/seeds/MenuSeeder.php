<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Clear previous data
        Menu::truncate();

        // Parent Menus
        $menus = [
            ['name' => 'Dashboard', 'route' => 'home', 'icon' => 'ni ni-tv-2 text-primary'],
            ['name' => 'Parking Facilities', 'route' => 'facilities', 'icon' => 'ni ni-spaceship text-info'],
            ['name' => 'Vehicle Type', 'route' => 'vehicle_type', 'icon' => 'ni ni-spaceship text-info'],
            ['name' => 'Rate Chart', 'route' => 'rate_chart', 'icon' => 'ni ni-single-copy-04 text-danger'],
            ['name' => 'Parking Owner', 'route' => 'parkingOwner', 'icon' => 'ni ni-circle-08 text-danger'],
            ['name' => 'Parking User', 'route' => 'parkingUser', 'icon' => 'ni ni-single-02 text-success'],
            ['name' => 'Membership', 'route' => 'membership', 'icon' => 'ni ni-briefcase-24 text-warning'],
            ['name' => 'Membership History', 'route' => 'membership_history', 'icon' => 'ni ni-cart text-info'],
            ['name' => 'Reports', 'route' => null, 'icon' => 'ni ni-chart-bar-32 text-primary'],
            ['name' => 'Notification Template', 'route' => 'notification_template', 'icon' => 'ni ni-single-copy-04 text-danger'],
            ['name' => 'FAQ', 'route' => 'faq', 'icon' => 'ni ni-settings-gear-65 text-success'],
            ['name' => 'Contact Us', 'route' => 'contactus', 'icon' => 'ni ni-settings-gear-65 text-success'],
            ['name' => 'Website Content', 'route' => 'website_content', 'icon' => 'ni ni-settings-gear-65 text-success'],
            ['name' => 'Setting', 'route' => 'setting', 'icon' => 'ni ni-settings-gear-65 text-success'],
        ];

        foreach ($menus as $menuData) {
            $menu = Menu::create([
                'name' => $menuData['name'],
                'route' => $menuData['route'],
                'icon' => $menuData['icon'],
                'parent_id' => null
            ]);

            // Add Submenus for Reports
            if ($menuData['name'] == 'Reports') {
                $submenus = [
                    ['name' => 'Collection Report', 'route' => 'reports/collection-report', 'icon' => 'ni ni-money-coins text-success'],
                    ['name' => 'Parking Summary Report', 'route' => 'reports/parking-report', 'icon' => 'ni ni-building text-primary'],
                    ['name' => 'Operator Expense Report', 'route' => 'reports/expense-report', 'icon' => 'ni ni-basket text-danger'],
                    ['name' => 'ANPR Comparison Report', 'route' => 'reports/anpr-report', 'icon' => 'ni ni-camera-compact text-info'],
                    ['name' => 'Enforcement Report', 'route' => 'reports/enforcement-report', 'icon' => 'ni ni-badge text-warning'],
                    ['name' => 'Enforcement Summary Report', 'route' => 'reports/enforcement-summary-report', 'icon' => 'ni ni-paper-diploma text-success'],
                ];

                foreach ($submenus as $submenuData) {
                    Menu::create([
                        'name' => $submenuData['name'],
                        'route' => $submenuData['route'],
                        'icon' => $submenuData['icon'],
                        'parent_id' => $menu->id
                    ]);
                }
            }
        }
    }
}
