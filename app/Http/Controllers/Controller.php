<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    description: 'API documentation for Foodics Pay - Online wallet application for receiving and sending money',
    title: 'Foodics Pay API',
    contact: new OA\Contact(
        name: 'Foodics Pay API Support'
    )
)]
#[OA\Server(
    url: '/',
    description: 'API Server'
)]
abstract class Controller
{
    //
}
