<?php

namespace App\Http\Resources;

use App\Models\ContactSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (ContactSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['phone_link'] = ContactSetting::telLink($this->phone);
        $out['whatsapp_link'] = ContactSetting::waLink($this->whatsapp);
        foreach (array_keys(ContactSetting::LISTS) as $key) {
            $out[$key] = is_array($this->{$key}) ? array_values($this->{$key}) : [];
        }
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
