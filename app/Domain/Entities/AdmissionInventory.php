<?php

namespace App\Domain\Entities;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdmissionInventory extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'created_by_id',
        'admission_date',
        'admission_type',
        'personal_items',
        'medications',
        'medical_notes',
        'special_considerations',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'admission_date' => 'datetime',
        'personal_items' => 'array',
        'medications' => 'array',
    ];

    /**
     * Get the client associated with this inventory.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the peer mentor who created this inventory.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(PeerMentor::class, 'created_by_id');
    }

    /**
     * Check if the client brought any medications.
     */
    public function hasMedications(): bool
    {
        return !empty($this->medications);
    }

    /**
     * Get count of personal items.
     */
    public function personalItemsCount(): int
    {
        return count($this->personal_items ?? []);
    }

    /**
     * Add a personal item to the inventory.
     */
    public function addPersonalItem(string $item, int $quantity = 1, string $description = null): self
    {
        $items = $this->personal_items ?? [];
        
        $items[] = [
            'item' => $item,
            'quantity' => $quantity,
            'description' => $description,
            'added_at' => now()->toDateTimeString(),
        ];
        
        $this->personal_items = $items;
        $this->save();
        
        return $this;
    }

    /**
     * Add a medication to the inventory.
     */
    public function addMedication(string $name, string $dosage, string $frequency, int $quantity = 1): self
    {
        $medications = $this->medications ?? [];
        
        $medications[] = [
            'name' => $name,
            'dosage' => $dosage,
            'frequency' => $frequency,
            'quantity' => $quantity,
            'added_at' => now()->toDateTimeString(),
        ];
        
        $this->medications = $medications;
        $this->save();
        
        return $this;
    }
}
