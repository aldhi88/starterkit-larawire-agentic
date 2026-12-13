<?php

namespace Aldhi88\StarterKit\Models\Starter;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $name
 * @property ?string $description
 * @property int $revision
 * @property ?int $created_by
 */
class ModuleGroup extends Model
{
    protected $table = 'starter_module_groups';

    /** @return BelongsToMany<AppMod, $this> */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(AppMod::class, 'starter_group_modules')->withTimestamps();
    }

    /** @return BelongsToMany<ClientRole, $this> */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(ClientRole::class, 'starter_role_groups')->withTrashed()->withTimestamps();
    }
}
