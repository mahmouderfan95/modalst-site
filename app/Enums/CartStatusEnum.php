<?php
namespace App\Enums;
enum CartStatusEnum: string
{
    const PENDING = 'pending';
    const ORDERED = 'ordered';
    const COMPLETED = 'completed';
    const CANCELLED = 'cancelled';
}
