<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hearing extends Model
{
    protected $fillable = [
        'case_id', 'title', 'location',
        'scheduled_at', 'status', 'notes', 'created_by'
    ];

    public function legalCase() {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}