<?php

namespace App;

enum UserRole: string
{
    case Worker = 'worker';
    case Manager = 'manager';
    case HR = 'hr';
    case Admin = 'admin';
}
