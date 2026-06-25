<?php
namespace App\Repositories\Front;
use App\Enums\StatusEnum;
use App\Models\User;

class AuthRepository
{
    public function createUser($data) : ?User
    {
        return $this->getModel()::query()->create($data);
    }
    public function createUserDetails($user,$data)
    {
        return $user->userDetails()->create($data);
    }
    public function getModelByEmail($email) : ?User
    {
       return  $this->getModel()::query()
           ->where('email', $email)
           ->where('role_id',2)
           ->where('status',StatusEnum::ACTIVE)
           ->first();
    }
    private function getModel() : User
    {
        return new User();
    }
}
