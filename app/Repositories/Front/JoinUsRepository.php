<?php
namespace App\Repositories\Front;
use App\Models\JoinUs;

class JoinUsRepository
{
    public function create($data)
    {
        return $this->getModel()::query()->create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone_code' => $data['phone_code'],
            'mobile' => $data['mobile'],
            'country' => $data['country'],
            'details' => $data['details'],
            'instagram' => $data['instagram'],
            'status' => $data['status'],
        ]);
    }
    private function getModel() : JoinUs
    {
        return new JoinUs();
    }
}
