<?php

/*
|--------------------------------------------------------------------------
| Role serial numbers (roles.serial_no)
|--------------------------------------------------------------------------
| Roles belong to a shop, so their ids differ per shop: look them up by
| serial_no, never by id. Signup (RegisterTenant) creates Owner / Manager /
| Staff; the local demo shops (Role\Seeder) use super_admin / admin / demo.
| serial_no 1 is the shop owner and bypasses permission checks in its own
| shop only. The read-only demo account is the role *named* "demo"
| (EnforceDemoReadOnly), not every serial_no 3.
*/
return [
    'owner'   => 1,   // signup: Owner   · demo shops: super_admin
    'manager' => 2,   // signup: Manager · demo shops: admin
    'staff'   => 3,   // signup: Staff   · demo shops: demo (read-only)
];
