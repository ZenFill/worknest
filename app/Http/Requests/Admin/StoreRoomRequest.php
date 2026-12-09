<?php

namespace App\Http\Requests\Admin;

class StoreRoomRequest extends RoomRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->roomRules(photoRequired: true);
    }
}
