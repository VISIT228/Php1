<?php

return [
    'regions' => [
        ['id' => 1, 'name' => 'Kyiw area'], 
        ['id' => 2, 'name' => 'Lviv area'], 
    ], 
    'districts' => [
        ['id' => 101, 'parent_id' => 1, 'name' => 'Bilocerkivskyi rayon'], 
        ['id' => 102, 'parent_id' => 1, 'name' => 'Buchanskyi rayon'],

        ['id' => 201, 'parent_id' => 2, 'name' => 'Lvivskyi rayon'], 
        ['id' => 202, 'parent_id' => 2, 'name' => 'Struyskyi rayon'], 
    ], 
    'communities' => [
        ['id' => 1001, 'parent_id' => 101, 'name' => 'Bilo TG'], 
        ['id' => 1002, 'parent_id' => 101, 'name' => 'Uzin TG'],

        ['id' => 1003, 'parent_id' => 102, 'name' => 'Bucha TG'], 
        ['id' => 1004, 'parent_id' => 102, 'name' => 'Irpin TG'], 

        ['id' => 2001, 'parent_id' => 201, 'name' => "Lviv TG"], 

        ['id' => 2002, 'parent_id' => 202, 'name' => "Strui TG"],
    ]
];