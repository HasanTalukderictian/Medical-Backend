<?php

namespace App\Http\Resources;

use App\Models\AboutSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (AboutSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['story_paragraphs'] = $this->storyParagraphs();
        $out['hero_image_url'] = AboutSetting::urlFor($this->hero_image_path);
        $out['story_image_url'] = AboutSetting::urlFor($this->story_image_path);
        $out['updated_at'] = optional($this->updated_at)->toIso8601String();

        return $out;
    }
}
