<?php

namespace App\Traits;

trait Schedulable
{
    /**
     * Scope a query to only include scheduled content.
     */
    public function scopeScheduled($query)
    {
        return $query->where('is_scheduled', true)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '>', now());
    }

    /**
     * Scope a query to only include content ready to publish.
     */
    public function scopeReadyToPublish($query)
    {
        return $query->where('is_scheduled', true)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->where('status', 0); // Assuming 0 is draft
    }

    /**
     * Check if content is scheduled.
     */
    public function isScheduled(): bool
    {
        return $this->is_scheduled && $this->scheduled_at && $this->scheduled_at->isFuture();
    }

    /**
     * Schedule content for future publication.
     */
    public function scheduleFor($datetime)
    {
        $this->scheduled_at = $datetime;
        $this->is_scheduled = true;
        $this->status = 0; // Set to draft
        $this->save();

        return $this;
    }

    /**
     * Publish scheduled content.
     */
    public function publishScheduled()
    {
        if ($this->is_scheduled && $this->scheduled_at && $this->scheduled_at->isPast()) {
            $this->status = 1; // Set to published
            $this->is_scheduled = false;
            $this->published_date = now();
            $this->save();

            return true;
        }

        return false;
    }

    /**
     * Cancel scheduled publication.
     */
    public function cancelSchedule()
    {
        $this->is_scheduled = false;
        $this->scheduled_at = null;
        $this->save();

        return $this;
    }
}
