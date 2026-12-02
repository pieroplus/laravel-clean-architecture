<?php

namespace App\Adapters\Resources;

use App\Application\Dtos\Authors\AuthorResponseDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property AuthorResponseDto $resource
 */
class AuthorResource extends JsonResource
{
    /**
     * @return array{id: string, name: string, createdAt: string, updatedAt: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'createdAt' => $this->resource->createdAt->format(DATE_ATOM),
            'updatedAt' => $this->resource->updatedAt->format(DATE_ATOM),
        ];
    }
}
