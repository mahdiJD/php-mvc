<?php

namespace Base\Models;

class Model
{
    protected function validQuery($query): ?array
    {
        if ($query === null ) return null;
        $validKey = [
            'first_name',
            'last_name',
            'category_name',
            'title',
        ] ;
        $result = [];
        foreach ($query as $value) {
            $exploded = explode('=', $value);
            if (in_array($exploded[0], $validKey))
                $result[$exploded[0]] = $exploded[1];
        }
        return $result;
    }
}