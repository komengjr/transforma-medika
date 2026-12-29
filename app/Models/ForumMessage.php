<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumMessage extends Model
{
   protected $fillable = [
        'forum_device_id',
        'reply_to_id',
        'channel',
        'type',
        'sticker_code',
        'body',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(ForumDevice::class, 'forum_device_id');
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(ForumMessage::class, 'reply_to_id')->with('device');
    }
}
