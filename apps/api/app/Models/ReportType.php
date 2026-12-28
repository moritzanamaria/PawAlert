<?php

namespace App\Models;

use Database\Factories\ReportTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description'])]
class ReportType extends Model
{
    /** @use HasFactory<ReportTypeFactory> */
    use HasFactory;
}
