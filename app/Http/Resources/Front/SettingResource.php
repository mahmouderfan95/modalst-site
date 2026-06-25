<?php

namespace App\Http\Resources\Front;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ar_name' => $this->ar_name,
            'en_name' => $this->en_name,
            'ar_description' => $this->ar_description,
            'en_description' => $this->en_description,
            'ar_company_name' => $this->ar_company_name,
            'en_company_name' => $this->en_company_name,
            'ar_address' => $this->ar_address,
            'en_address' => $this->en_address,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'fax' => $this->fax,
            'telephone' => $this->telephone,
            'whatsapp' => $this->whatsapp,
            'viber' => $this->viber,
            'snapchat' => $this->snapchat,
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'instagram' => $this->instagram,
            'google' => $this->google,
            'linkedin' => $this->linkedin,
            'youtube' => $this->youtube,
            'tiktok' => $this->tiktok,
            'google_play_url' => $this->google_play_url,
            'app_store_url' => $this->app_store_url,
            'application_commission' => $this->application_commission,
            'app_logo' => 'https://modalst.b-cdn.net' . $this->app_logo,
            'store_type' => $this->store_type,
            'loyalty_program_status' => $this->loyalty_program_status,
            'allow_show_visitors_in_application_home' => $this->allow_show_visitors_in_application_home,
            'home_visitor_count' => $this->home_visitor_count,
            'status' => $this->status,
        ];
    }
}
