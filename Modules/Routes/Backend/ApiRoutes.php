<?php

/*
|--------------------------------------------------------------------------
| Auth Management Module
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/Auth/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/Dashboard/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Setting Management Module
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/SettingManagement/WebsiteSettings/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| User Management Module
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/UserManagement/User/Routes/Route.php");
include base_path("Modules/Management/UserManagement/Role/Routes/Route.php");









































include base_path("Modules/Management/BlogManagement/BlogCategory/Routes/Route.php");

include base_path("Modules/Management/BlogManagement/BlogTag/Routes/Route.php");

include base_path("Modules/Management/BlogManagement/BlogWriter/Routes/Route.php");

include base_path("Modules/Management/BlogManagement/Blog/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| SaaS: platform admin (platform host), signup (central host), shop billing
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/SaaSManagement/PlatformAdmin/Routes/Route.php");
include base_path("Modules/Management/SaaSManagement/Signup/Routes/Route.php");
include base_path("Modules/Management/SaaSManagement/Tenant/Routes/Route.php");
