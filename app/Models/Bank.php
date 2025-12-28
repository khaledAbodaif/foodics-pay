<?php

namespace App\Models;

use App\Contracts\Services\BankServiceInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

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
     *
     * @throws \RuntimeException
     */
    public function getInstance(): BankServiceInterface
    {
        if (! class_exists($this->service_class)) {
            throw new \RuntimeException("Service class {$this->service_class} does not exist.");
        }

        $instance = app($this->service_class);

        if (! $instance instanceof BankServiceInterface) {
            throw new \RuntimeException("Service class {$this->service_class} must implement BankServiceInterface.");
        }

        return $instance;
    }
}
