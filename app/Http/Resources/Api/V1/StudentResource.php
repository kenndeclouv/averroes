<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nis' => $this->nis,
            'nisn' => $this->nisn,
            'name' => $this->full_name ?? $this->name,
            'gender' => $this->gender,
            'birth_place' => $this->birth_place,
            'birth_date' => $this->birth_date,
            'phone' => $this->phone,
            'address' => $this->address,
            'student_status' => $this->student_status,
            'major' => $this->major,
            'quran_memorization' => $this->quran_memorization,
            'achievements' => $this->achievements,
            'class' => $this->Classes ? [
                'id' => $this->Classes->id,
                'name' => $this->Classes->name,
            ] : null,
            'room' => $this->Room ? [
                'id' => $this->Room->id,
                'name' => $this->Room->name,
            ] : null,
            'user' => $this->User ? [
                'username' => $this->User->username,
                'email' => $this->User->email,
                'photo' => $this->User->photo,
                'status' => $this->User->status,
            ] : null,
            'parent' => [
                'father_name' => $this->father_name,
                'mother_name' => $this->mother_name,
                'whatsapp' => $this->parent_whatsapp,
            ],
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

