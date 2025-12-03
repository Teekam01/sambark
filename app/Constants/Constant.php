<?php

namespace App\Constants;

class Constant
{
    const APP_NAME = 'Sambark';
    const ACTIVE = 1;
    const IN_ACTIVE = 0;

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_MEMBER = 'member';
    const ROLE_SALES = 'sales';
    const ROLE_MANAGER = 'manager';


    const PANEL_ACCESS_ROLE  = [
        Constant::ROLE_SUPER_ADMIN,
        Constant::ROLE_ADMIN,
        Constant::ROLE_MEMBER,
        Constant::ROLE_SALES,
        Constant::ROLE_MANAGER,
    ];
}
