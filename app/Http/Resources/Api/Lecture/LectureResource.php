<?php

namespace App\Http\Resources\Api\Lecture;

use App\Http\Resources\Api\Category\CategoryResource;
use App\Http\Resources\Api\Storage\StorageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LectureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return
        [
            'id' => $this->id,
            'name'=> $this->name,
            'author'=> $this->author,
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'storage_id' => $this->storage_id,
            'storage'=> new StorageResource($this->whenLoaded('storage')),
            'status'=> $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
