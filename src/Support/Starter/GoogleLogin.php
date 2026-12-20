<?php

namespace Aldhi88\StarterKit\Support\Starter;

use Aldhi88\StarterKit\Models\Starter\ClientLogin;

class GoogleLogin
{
    public const SESSION_VERIFIED_LOGIN_ID = 'starter.google_verified_login_id';

    public static function usesGoogleSecurity(ClientLogin $login): bool
    {
        if ($login->must_change_password || blank($login->google_subject_hash ?? null)) {
            return false;
        }

        return blank($login->password)
            || session(self::SESSION_VERIFIED_LOGIN_ID) === $login->getKey();
    }

    public static function enabled(): bool
    {
        return (bool) config('starter.google.enabled') && filled(config('starter.google.client_id'))
            && filled(config('starter.google.client_secret'));
    }
}
