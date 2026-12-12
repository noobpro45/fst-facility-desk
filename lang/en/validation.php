<?php

return [
    'required' => 'The :attribute field is required.',
    'email' => 'The :attribute field must be a valid email address.',
    'unique' => 'This :attribute is already registered to another account.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'current_password' => 'The current password is incorrect.',
    'in' => 'The selected :attribute is invalid.',
    'string' => 'The :attribute field must be text.',
    'max' => [
        'string' => 'The :attribute field must not exceed :max characters.',
    ],
    'min' => [
        'string' => 'The :attribute field must be at least :min characters.',
    ],
    'password' => [
        'letters' => 'The :attribute field must contain at least one letter.',
        'mixed' => 'The :attribute field must contain uppercase and lowercase letters.',
        'numbers' => 'The :attribute field must contain at least one number.',
    ],
    'attributes' => [
        'name' => 'full name',
        'email' => 'email address',
        'password' => 'password',
        'current_password' => 'current password',
        'identity_number' => 'identity number',
        'phone' => 'phone number',
        'unit_or_department' => 'department or program',
        'preferred_locale' => 'preferred language',
    ],
];
