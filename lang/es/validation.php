<?php

/*
| Mensajes de validación en español.
|
| La app móvil muestra al usuario el primer error de validación que devuelve
| la API, así que estos textos deben ser comprensibles por sí solos. Laravel
| reemplaza :attribute por el nombre del campo definido en "attributes" (al
| final del archivo) y :min, :max, etc. por el valor de la regla.
*/

return [

    'array' => 'El campo :attribute no es válido.',
    'boolean' => 'El campo :attribute debe ser sí o no.',
    'confirmed' => 'Las contraseñas ingresadas no coinciden.',
    'current_password' => 'La contraseña no es correcta.',
    'date' => 'El campo :attribute no es una fecha válida.',
    'decimal' => 'El campo :attribute debe tener :decimal decimales.',
    'digits' => 'El campo :attribute debe tener :digits dígitos.',
    'distinct' => 'El campo :attribute tiene un valor repetido.',
    'email' => 'Ingresa un correo electrónico válido.',
    'exists' => 'El :attribute seleccionado no existe.',
    'gt' => [
        'numeric' => 'El campo :attribute debe ser mayor que :value.',
    ],
    'gte' => [
        'numeric' => 'El campo :attribute debe ser mayor o igual que :value.',
    ],
    'image' => 'El archivo debe ser una imagen.',
    'in' => 'El valor de :attribute no es válido.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'lt' => [
        'numeric' => 'El campo :attribute debe ser menor que :value.',
    ],
    'lte' => [
        'numeric' => 'El campo :attribute debe ser menor o igual que :value.',
    ],
    'max' => [
        'array' => 'El campo :attribute no puede tener más de :max elementos.',
        'file' => 'El archivo :attribute no puede pesar más de :max kilobytes.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'mimes' => 'El archivo :attribute debe ser de tipo: :values.',
    'min' => [
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
        'file' => 'El archivo :attribute debe pesar al menos :min kilobytes.',
        'numeric' => 'El campo :attribute debe ser mayor o igual que :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric' => 'El campo :attribute debe ser un número.',
    'regex' => 'El formato de :attribute no es válido.',
    'required' => 'El campo :attribute es obligatorio.',
    'required_with' => 'El campo :attribute es obligatorio cuando se indica :values.',
    'size' => [
        'numeric' => 'El campo :attribute debe ser :size.',
        'string' => 'El campo :attribute debe tener :size caracteres.',
    ],
    'string' => 'El campo :attribute debe ser texto.',
    'unique' => 'Ya existe un registro con ese :attribute.',
    'uploaded' => 'No se pudo subir el archivo :attribute.',

    /*
    | Mensajes específicos por campo y regla.
    */

    'custom' => [
        'name' => [
            'regex' => 'El nombre solo puede contener letras y espacios.',
        ],
        'last_name' => [
            'regex' => 'El apellido solo puede contener letras y espacios.',
        ],
        'email' => [
            'unique' => 'Ya existe una cuenta registrada con este correo.',
        ],
    ],

    /*
    | Nombre legible de cada campo, para reemplazar :attribute.
    */

    'attributes' => [
        'code' => 'código',
        'currency' => 'moneda',
        'current_password' => 'contraseña actual',
        'default_margin' => 'margen de ganancia',
        'description' => 'descripción',
        'design_id' => 'diseño',
        'discount_percentage' => 'porcentaje de descuento',
        'email' => 'correo electrónico',
        'image' => 'imagen',
        'include_benefits' => 'incluir prestaciones',
        'include_indirect_costs' => 'incluir costos indirectos',
        'last_name' => 'apellido',
        'margin' => 'margen de ganancia',
        'material_category_id' => 'categoría',
        'materials' => 'materiales',
        'materials.*.material_id' => 'material',
        'materials.*.quantity' => 'cantidad del material',
        'monthly_amount' => 'valor mensual',
        'monthly_production' => 'piezas productivas mensuales',
        'monthly_salary' => 'salario mensual',
        'monthly_working_hours' => 'horas productivas mensuales',
        'name' => 'nombre',
        'packaging_id' => 'empaque',
        'packaging_quantity' => 'cantidad de empaques',
        'password' => 'contraseña',
        'percentage' => 'porcentaje',
        'phone' => 'teléfono',
        'production_time_minutes' => 'tiempo de producción',
        'quantity' => 'cantidad',
        'reference' => 'referencia',
        'stock' => 'cantidad disponible',
        'theme' => 'tema',
        'unit' => 'unidad de medida',
        'unit_cost' => 'costo unitario',
        'cost_type_id' => 'tipo de costo',
        'benefit_type_id' => 'tipo de prestación',
    ],

];
