<?php

namespace Modules\Management\UserManagement\User\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class Seeder extends SeederClass
{
    /**
     * Run the database seeds.
     php artisan db:seed --class="\Modules\Management\UserManagement\User\Seeder\Seeder"
     */
    static $model = \Modules\Management\UserManagement\User\Database\Models\Model::class;

    public function run(): void
    {
        $faker = Faker::create();

        self::$model::create([
            'name' => "super",
            'name' => "super",
            'email' => "superadmin@gmail.com",
            'password' => Hash::make('@12345678'),
            'image' => 'avatar.png',
            'role_id' => self::roleId(1),
        ]);
        self::$model::create([
            'name' => "admin",
            'name' => "admin",
            'email' => "admin@gmail.com",
            'password' => Hash::make('@12345678'),
            'image' => 'avatar.png',
            'role_id' => self::roleId(2),
        ]);
        self::$model::create([
            'name' => "student",
            'name' => "student",
            'email' => "student@gmail.com",
            'password' => Hash::make('@12345678'),
            'image' => 'avatar.png',
            'role_id' => self::roleId(3),
        ]);
        self::$model::create([
            'name' => "demo",
            'email' => "demo@user.com",
            'password' => Hash::make('12345678'),
            'image' => 'avatar.png',
            'role_id' => self::roleId(3),
        ]);
    }

    /** Role id by serial_no inside the current shop (ids differ per tenant). */
    private static function roleId(int $serialNo): ?int
    {
        return \Modules\Management\UserManagement\Role\Database\Models\Model::where('serial_no', $serialNo)->value('id');
    }
}
