<?php

namespace App\Http\Requests\Admin;

class UpdateRoomRequest extends RoomRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->roomRules(photoRequired: false);
    }
}
