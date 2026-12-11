<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoomStatus;
use App\Enums\RoomType;
use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Shared validation rules for creating and updating rooms (photo is required only on creation).
 */
abstract class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    protected function roomRules(bool $photoRequired): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::enum(RoomType::class)],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
            'floor_location' => ['required', 'string', 'max:100'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', Rule::in(Room::availableFacilities())],
            'price_per_hour' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
            'status' => ['required', Rule::enum(RoomStatus::class)],
            'photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
