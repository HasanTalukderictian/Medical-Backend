<?php

namespace App\Http\Resources;

use App\Models\AppointmentSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (AppointmentSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        foreach (AppointmentSetting::LIST_FIELDS as $key) {
            $out[$key] = is_array($this->{$key}) ? array_values($this->{$key}) : [];
        }
        $out['online_enabled'] = (bool) $this->online_enabled;
        $out['booking_days'] = (int) $this->booking_days;
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
