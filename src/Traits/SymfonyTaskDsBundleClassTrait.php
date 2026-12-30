<?php

namespace Wexample\SymfonyTaskDs\Traits;

use Wexample\SymfonyHelpers\Traits\BundleClassTrait;
use Wexample\SymfonyTaskDs\WexampleSymfonyTaskDsBundle;

trait SymfonyTaskDsBundleClassTrait
{
    use BundleClassTrait;

    public static function getBundleClassName(): string
    {
        return WexampleSymfonyTaskDsBundle::class;
    }
}
