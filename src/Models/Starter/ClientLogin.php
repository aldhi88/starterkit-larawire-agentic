<?php

namespace Aldhi88\StarterKit\Models\Starter;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $client_role_id
 * @property string $name
 * @property string $username
 * @property Carbon|null $username_self_changed_at
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string|null $google_subject_hash
 * @property string|null $password
 * @property string|null $two_factor_secret
 * @property list<string>|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $notification_sound
 * @property string|null $notification_sound_path
 * @property string|null $profile_photo
 * @property string $status
 * @property bool $must_change_password
 * @property Carbon|null $password_changed_at
 * @property int $failed_login_count
 * @property Carbon|null $locked_until
 * @property Carbon|null $last_login_at
 * @property string|null $last_login_ip
 * @property string|null $remember_token
 * @property int $auth_version
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read ClientRole $role
 */
#[Fillable([
    'client_role_id',
    'name',
    'username',
    'username_self_changed_at',
    'email',
    'email_verified_at',
    'password',
    'two_factor_secret',
    'two_factor_recovery_codes',
    'two_factor_confirmed_at',
    'profile_photo',
    'notification_sound',
    'notification_sound_path',
    'status',
    'must_change_password',
    'password_changed_at',
    'failed_login_count',
    'locked_until',
    'last_login_at',
    'last_login_ip',
    'remember_token',
    'auth_version',
])]
#[Hidden(['google_subject_hash', 'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class ClientLogin extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'starter_client_logins';

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'username_self_changed_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'locked_until' => 'datetime',
            'must_change_password' => 'boolean',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'auth_version' => 'integer',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && ($this->locked_until === null || $this->locked_until->isPast());
    }

    public function hasTwoFactorAuthenticationEnabled(): bool
    {
        return filled($this->two_factor_secret) && $this->two_factor_confirmed_at !== null;
    }

    public function canChangeOwnUsername(): bool
    {
        return ! $this->role->isSuperuser() && $this->username_self_changed_at === null;
    }

    /**
     * Get the role assigned to this login account.
     */
    /** @return BelongsTo<ClientRole, $this> */
    public function role(): BelongsTo
    {
        return $this->belongsTo(ClientRole::class, 'client_role_id');
    }
}
