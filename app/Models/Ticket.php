<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


class Ticket extends Model
{
    //
    use HasUuids;
    protected $keyType = 'string';
    public $incrementing = false;

    public $fillable = [
        'created_by',
        'assigned_to',
        'customer_package_id',
        'status',
        'description',
        'severity',
        'ticket_number',
        'evidence'
    ];

    public function ticketLogs()
    {
        return $this->hasMany(TicketLog::class, 'ticket_id', 'id');
    }

    public function customerPackage()
    {
        return $this->belongsTo(CustomerPackage::class, 'customer_package_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to', 'id');
    }
}
