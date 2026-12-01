<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Laravel's test client trims trailing slashes, but this site keeps WordPress-style
     * "/slug/" permalinks (slashless URLs 301 to the slashed form). Preserve the slash.
     */
    protected function prepareUrlForRequest($uri)
    {
        $url = parent::prepareUrlForRequest($uri);
        $path = parse_url($uri, PHP_URL_PATH) ?? '';

        if ($path !== '' && $path !== '/' && str_ends_with($path, '/') && ! str_contains($uri, '?')) {
            return rtrim($url, '/').'/';
        }

        return $url;
    }
}
