<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'photo_url' => $this->photo ? asset('storage/' . $this->photo) : null,
            'total_donations' => $this->whenLoaded('donasis', fn () => $this->donasis->count()),
            'total_donated' => $this->whenLoaded('donasis', fn () => $this->donasis->sum('amount')),
            'total_trees' => $this->whenLoaded('trees', fn () => $this->trees->count()),
            'created_at' => $this->created_at,
        ];
    }
}
