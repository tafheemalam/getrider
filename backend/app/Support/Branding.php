<?php

namespace App\Support;

use App\Models\SiteSetting;
use Throwable;

class Branding
{
    /** Default logo files (public/images), generated from the GetRider logo. */
    public const LOGO_MARK = '/images/logo-mark.svg';
    public const LOGO_FULL = '/images/logo.jpg';

    /**
     * URL of a favicon uploaded in the admin, or null to use the built-in set.
     * Never throws: error pages use this too, possibly while the database is down.
     */
    public static function customFavicon(): ?string
    {
        try {
            return Media::url(SiteSetting::get('favicon'));
        } catch (Throwable) {
            return null;
        }
    }

    /** URL of a logo uploaded in the admin, or null to use the built-in logo. */
    public static function customLogo(): ?string
    {
        try {
            return Media::url(SiteSetting::get('logo'));
        } catch (Throwable) {
            return null;
        }
    }
}
