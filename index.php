<?php

class MatematikHelper
{

    // 1. Static Property
    public static $pi = 3.14159;

    // 2. Static Method 
    public static function kiraLuasBulatan($jejari)
    {

        //Guna 'self::$pi' untuk capai static property di dalam class
        return self::$pi * ($jejari * $jejari);
    }

}


    // --- CARA GUNA ---

    // Perhatikan: TIADA '$helper = new MatematikHelper();' dilakukan!
    // Kita guna Scope Resolution Operator (::) terus pada nama class.

    echo "Nilai PI: " . MatematikHelper::$pi;
    // Output : Nilai PI : 3.14159

    echo "\nLuas Bulatan: " . MatematikHelper::kiraLuasBulatan(7);
    // Output: Luas Bulatan: 153.93791

