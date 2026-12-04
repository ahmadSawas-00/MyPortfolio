<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->getTranslated('title'),
            'type' => $this->type,
            'overview' => $this->getTranslated('brief'),
            'case_study' => [
                'challenge' => $this->getTranslated('technical_challenge'),
                'solution' => $this->getTranslated('solution'),
            ],
            'links' => [
                'github' => $this->github_url,
            ],
            'technologies' => $this->whenLoaded('technologies', fn () => $this->technologies->pluck('name')),
        ];
    }
}