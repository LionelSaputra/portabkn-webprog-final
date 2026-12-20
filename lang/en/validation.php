<?php

return [
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute field must be a string.',
    'email' => 'The :attribute field must be a valid email address.',
    'unique' => 'The :attribute has already been taken.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'integer' => 'The :attribute field must be an integer.',
    'date' => 'The :attribute field must be a valid date.',
    'url' => 'The :attribute field must be a valid URL.',
    'digits' => 'The :attribute field must be exactly :digits digits.',
    'exists' => 'The selected :attribute is invalid.',
    'in' => 'The selected :attribute is invalid.',
    'size' => [
        'string' => 'The :attribute field must be :size characters.',
    ],
    'min' => [
        'numeric' => 'The :attribute field must be at least :min.',
        'string' => 'The :attribute field must be at least :min characters.',
    ],
    'max' => [
        'numeric' => 'The :attribute field must not be greater than :max.',
        'string' => 'The :attribute field must not be greater than :max characters.',
    ],

    'attributes' => [
        'title' => 'event title',
        'category_id' => 'category',
        'speaker_id' => 'speaker',
        'description' => 'description',
        'location' => 'location',
        'event_date' => 'event date',
        'quota' => 'quota',
        'image_url' => 'poster URL',
        'webinar_url' => 'webinar URL',
        'material_url' => 'material URL',
        'status' => 'status',
        'name' => 'full name',
        'email' => 'email',
        'password' => 'password',
        'institution' => 'institution',
        'nik' => 'NIK',
        'live_token' => 'Live Token',
        'questionText' => 'question',
        'badge_color' => 'badge color',
    ],
];
