<?php

namespace App\Data;

use Spatie\LaravelData\Data;
Use App\Enums\UserStatusEnum;

class UserData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public UserStatusEnum $status,
        public ?RoleData $role,

    ) {
    }
}