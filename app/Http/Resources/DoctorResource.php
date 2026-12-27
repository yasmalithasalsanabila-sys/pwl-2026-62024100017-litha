<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'doctor_code' => $this->doctor_code,
            'name' => $this->name,
            'specialization' => $this->specialization,
            'phone' => $this->phone,
            'is_active' => (bool) $this->is_active,
            'poli_id' => $this->poli_id,
            'poli' => $this->whenLoaded('poli', function () {
                if (!$this->poli) {
                    return null;
                }

                return [
                    'id' => $this->poli->id,
                    'code' => $this->poli->code,
                    'name' => $this->poli->name,
                ];
            }),
        ];
    }
}