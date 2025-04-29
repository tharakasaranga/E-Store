<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'EmployeeID';

    protected $fillable = [
         'name', 'email','gender','address','mobile','password','role'
    ];
}
