<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'phone', 'email', 'subject', 'message', 'status', 'admin_notes', 'ip_address', 'user_agent', 'status_changed_at'])]
class ContactInquiry extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_RESOLVED = 'resolved';

    protected function casts(): array
    {
        return [
            'status_changed_at' => 'datetime',
        ];
    }

    public static function statuses(): array
    {
        return config('getrider.inquiry_statuses');
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $status && array_key_exists($status, static::statuses())
            ? $query->where('status', $status)
            : $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('subject', 'like', $like)
                ->orWhere('message', 'like', $like);
        });
    }

    public function statusLabel(): string
    {
        return static::statuses()[$this->status] ?? ucfirst($this->status);
    }

    /** Digits-only international number for WhatsApp / tel links to the customer. */
    public function whatsappNumber(): string
    {
        return \App\Support\Phone::toInternational($this->phone);
    }
}
