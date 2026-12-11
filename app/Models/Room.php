<?php

namespace App\Models;

use App\Enums\RoomStatus;
use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'type',
    'capacity',
    'floor_location',
    'facilities',
    'price_per_hour',
    'description',
    'photo_path',
    'status',
])]
class Room extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @return list<string>
     */
    public static function availableFacilities(): array
    {
        return [
            'High-Speed Wi-Fi',
            '4K Projector',
            'Smart TV',
            'Whiteboard',
            'Air Conditioning',
            'Coffee & Tea',
            'Soundproof',
            'Power Outlets',
        ];
    }

    protected function casts(): array
    {
        return [
            'type' => RoomType::class,
            'status' => RoomStatus::class,
            'facilities' => 'array',
            'capacity' => 'integer',
            'price_per_hour' => 'integer',
        ];
    }

    /**
     * Resolve rooms by slug in public and admin URLs instead of exposing numeric IDs.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', RoomStatus::Available->value);
    }

    /**
     * Return the public asset URL directly without hitting the filesystem on every card render.
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->photo_path
            ? asset('storage/'.$this->photo_path)
            : asset('images/room-placeholder.svg'));
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(
            fn (): string => 'Rp '.number_format($this->price_per_hour, 0, ',', '.')
        );
    }

    /**
     * Generate a unique slug across active and soft-deleted rooms so restored spaces never collide.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'space';
        $slug = $base;
        $counter = 2;

        while (
            self::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
