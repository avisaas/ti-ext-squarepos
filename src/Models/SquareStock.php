<?php

declare(strict_types=1);

namespace IgniterLabs\SquarePOS\Models;

use Igniter\Flame\Database\Model;
use IgniterLabs\SquarePOS\Traits\ResolvesSquareOwner;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;

#[Unguarded]
#[WithoutTimestamps]
class SquareStock extends Model
{
    use ResolvesSquareOwner;

    public $table = 'squarepos_stocks';

    protected static function ownerRelationName(): string
    {
        return 'squareStock';
    }

    protected function casts(): array
    {
        return [
            'square_synced_at' => 'datetime',
        ];
    }
}
