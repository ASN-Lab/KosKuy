<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class ImageResource extends JsonResource
{
    public function toArray($request): array
    {
        $type = str_starts_with(ltrim((string) $this->image_path, '/'), 'kos/') ? 'kos'
            : (str_starts_with(ltrim((string) $this->image_path, '/'), 'thrift/') ? 'thrift' : null);

        return [
            'id' => $this->id,
            'image_path' => $this->image_path,
            'url' => mediaUrl($this->image_path, $type, (int) ($this->kos_id ?? $this->thrift_id ?? $this->id ?? 0)),
        ];
    }
}
