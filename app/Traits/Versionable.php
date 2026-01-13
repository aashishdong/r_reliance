<?php

namespace App\Traits;

use App\Models\ContentVersion;
use Illuminate\Support\Facades\Auth;

trait Versionable
{
    /**
     * Boot the trait.
     */
    protected static function bootVersionable()
    {
        static::updated(function ($model) {
            $model->createVersion();
        });
    }

    /**
     * Get all versions of this model.
     */
    public function versions()
    {
        return $this->morphMany(ContentVersion::class, 'versionable')->orderBy('version_number', 'desc');
    }

    /**
     * Create a new version of this model.
     */
    public function createVersion(string $changeSummary = null)
    {
        $latestVersion = $this->versions()->first();
        $versionNumber = $latestVersion ? $latestVersion->version_number + 1 : 1;

        return $this->versions()->create([
            'user_id' => Auth::id(),
            'version_number' => $versionNumber,
            'content' => $this->toArray(),
            'change_summary' => $changeSummary ?? 'Updated ' . class_basename($this),
        ]);
    }

    /**
     * Restore a specific version.
     */
    public function restoreVersion(int $versionNumber)
    {
        $version = $this->versions()->where('version_number', $versionNumber)->first();

        if (!$version) {
            return false;
        }

        $this->fill($version->content);
        $this->save();

        return true;
    }

    /**
     * Get the latest version number.
     */
    public function getLatestVersionNumber(): int
    {
        $latestVersion = $this->versions()->first();
        return $latestVersion ? $latestVersion->version_number : 0;
    }

    /**
     * Compare two versions.
     */
    public function compareVersions(int $version1, int $version2): array
    {
        $v1 = $this->versions()->where('version_number', $version1)->first();
        $v2 = $this->versions()->where('version_number', $version2)->first();

        if (!$v1 || !$v2) {
            return [];
        }

        $differences = [];
        foreach ($v1->content as $key => $value) {
            if (isset($v2->content[$key]) && $v2->content[$key] !== $value) {
                $differences[$key] = [
                    'old' => $value,
                    'new' => $v2->content[$key],
                ];
            }
        }

        return $differences;
    }
}
