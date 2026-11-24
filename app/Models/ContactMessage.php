<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A message sent through the storefront contact form. Stored as well as
 * emailed, so nothing is lost if the shop's SMTP settings are wrong.
 */
class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'ip_address',
        'user_agent',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }
}
