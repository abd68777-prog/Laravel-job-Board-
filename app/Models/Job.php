<?php

namespace App\Models;

use Laravel\Pail\Options;


class Job 
{
    public static function all(){
            return [
        ['title'=>'SoftWare Engineer', 'Salary'=>'2000$'],
        ['title'=>'graphic Deisgner','Salary'=> '1000$'],
    ];  
    }
};
