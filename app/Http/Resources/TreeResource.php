<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TreeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tree_type' => $this->tree_type,
            'tree_code' => $this->tree_code,
            'status' => $this->status,
            'species' => $this->species,
            'latitude' => $this->lat,
            'longitude' => $this->lng,
            'image_url' => $this->image ? asset('storage/' . $this->image) : null,
            'planted_date' => $this->created_at?->format('Y-m-d H:i:s'),
            'planter' => new UserResource($this->whenLoaded('planter')),
            'donation' => new DonationResource($this->whenLoaded('donation')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
