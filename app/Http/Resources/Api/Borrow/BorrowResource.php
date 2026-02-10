<?php

namespace App\Http\Resources\Api\Borrow;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\Member\MemberResource;
use App\Http\Resources\Api\Employee\EmployeeResource;
use App\Http\Resources\Api\Hall\HallResource;
use App\Http\Resources\Api\Lecture\LectureResource;

class BorrowResource extends JsonResource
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
            'id'=> $this->id,
            'member_id'=> $this->member_id,
            'member'=> new MemberResource($this->whenLoaded('member')),
            'employee_id'=> $this->employee_id,
            'employee'=> new EmployeeResource($this->whenLoaded('employee')),
            'hall_id'=> $this->hall_id,
            'hall'=> new HallResource($this->whenLoaded('hall')),
            'lectures'=> LectureResource::collection($this->whenLoaded('lectures')),
            'borrowStatus'=> new BorrowStatusResource($this->borrowStatus),
            'borrow_date'=> $this->created_at,
            'due_date'=> $this->due_date,
            'return_date'=> $this->return_date,
            'fine'=> (string) $this->fine . " Rial",
            'updated_at'=> $this->updated_at
        ];
    }
}
