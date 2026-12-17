<?php

declare(strict_types=1);

namespace IgniterLabs\SquarePOS\Models;

use Igniter\Flame\Database\Model;
use IgniterLabs\SquarePOS\Traits\ResolvesSquareOwner;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;

#[Unguarded]
#[WithoutTimestamps]
class SquareOrder extends Model
{
    use ResolvesSquareOwner;

    public $table = 'squarepos_orders';

    protected static function ownerRelationName(): string
    {
        return 'squareOrder';
    }
}
