<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'case_number',
        'title',
        'client_name',
        'client_email',
        'client_phone',
        'client_address',
        'client_user_id',
        'defendant_name',
        'defendant_email',
        'defendant_phone',
        'defendant_address',
        'type',
        'status',
        'notes',
        'created_by',
        'assigned_to',
        'file_path',
        'file_name',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function clientUser()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function hearings()
    {
        return $this->hasMany(Hearing::class, 'case_id');
    }
}