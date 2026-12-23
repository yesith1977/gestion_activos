<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken;

class TokenAccesoCentral extends PersonalAccessToken
{
    protected $connection = 'pgsql';

    protected $table = 'personal_access_tokens';
}
