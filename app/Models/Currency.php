<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['iso', 'image'])]
class Currency extends Model
{
    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    /* protected $attributes = [
        'primaryKey' => 'iso',
        'incrementing' => false,
        'keyType' => 'string',
    ]; */

    /**
     * La llave primaria asociada a la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'iso';

    /**
     * Indica si el ID es autoincremental.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * El tipo de dato de la llave primaria.
     *
     * @var string
     */
    protected $keyType = 'string';
}
