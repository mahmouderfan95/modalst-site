<?php
namespace App\Repositories\Front;
use App\Models\AdminContact;

class ContactRepository
{
    public function createContact($data)
    {
        return $this->getModel()::query()->create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'content' => $data['content'],
        ]);
    }
    private function getModel() : AdminContact
    {
        return new AdminContact();
    }
}
