<?php

namespace App\Http\Controllers;

/**
 * Compatibility placeholder: the original addon controller was not included
 * in the uploaded archive. Replace this class with the addon implementation
 * before enabling its routes in production.
 */
class SellerPackageController extends Controller
{
    public function __call($method, $parameters)
    {
        throw new \RuntimeException('The SellerPackageController addon controller is not included in this project archive.');
    }
}
