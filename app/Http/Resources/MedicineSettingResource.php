<?php

namespace App\Http\Resources;

use App\Models\MedicineSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (MedicineSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['hotline_link'] = MedicineSetting::telLink($this->hotline);
        $out['whatsapp_link'] = MedicineSetting::waLink($this->whatsapp);
        foreach (array_keys(MedicineSetting::LISTS) as $key) {
            $out[$key] = is_array($this->{$key}) ? array_values($this->{$key}) : [];
        }
        $out['track_show'] = (bool) $this->track_show;
        $out['track_done'] = (int) $this->track_done;
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
