<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'key',
        'service_class',
    ];

    /**
     * Get an instance of the service class.
     */
    public function getInstance(): object
    {
        if (! class_exists($this->service_class)) {
            throw new \RuntimeException("Service class {$this->service_class} does not exist.");
        }

        return app($this->service_class);
    }
}
