<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absent extends Model
{
    use HasFactory;

    protected $guarded = ['id'], $casts=[
        'tanggal_masuk'=> 'datetime: Y-m-d',
        'tanggal_pulang'=> 'datetime: Y-m-d',
        'jam_masuk' => 'datetime: H:i',
        'jam_pulang' => 'datetime: H:i',
    ];
    // protected $dates = ['jam_masuk', 'jam_pulang'];

    public function getColumn1Attribute($value)
    {
        $time = Carbon::parse($value);
        return $time->format('H:i');
    }

    public function getColumn2Attribute($value)
    {
        $time = Carbon::parse($value);
        return $time->format('h:i A');
    }

    public function getMutatedAttributes()
    {
        $attributes = parent::getMutatedAttributes();
        $attributes[] = 'jam_masuk';
        $attributes[] = 'jam_pulang';
        return $attributes;
    }

    
    /**
     * Get the user that owns the Absent
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
