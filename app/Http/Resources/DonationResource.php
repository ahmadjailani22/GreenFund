<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'donor_name' => $this->donor_name,
            'amount' => $this->amount,
            'amount_formatted' => 'Rp ' . number_format($this->amount, 0, ',', '.'),
            'tree_type' => $this->tree_type,
            'status' => $this->status,
            'donation_date' => $this->donation_date?->format('Y-m-d'),
            'user' => new UserResource($this->whenLoaded('user')),
            'tree' => new TreeResource($this->whenLoaded('tree')),
            'created_at' => $this->created_at,
        ];
    }
}
