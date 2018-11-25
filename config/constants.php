<?php

return [
    'password' => [
        'ALPHA' => 'im@GEMHEAD!'
    ],
    'attribute_types' => [
        'OPTIONS' => 0,
        'NUMERIC' => 1,
        'TEXT' => 2,
    ],
    'activity_status' => [
        'ACTIVE' => 'active',
        'INACTIVE' => 'inactive',
        'DELETED' => 'deleted',
    ],
    'expirations' => [
        'INITIAL' => '+6 months'
    ],
    'conditions' => [
        '0' => 'Any',
        '1' => 'Used',
        '2' => 'Brand New'
    ],
    'table' => [
        'NONE' => 'None',
        'ATTRIBUTE' => 'Attribute',
        'ATTRIBUTE_VALUES' => 'Attribute Values',
        'CATEGORY' => 'Category',
        'LISTING' => 'Listing',
        'LOCATION' => 'Location',
        'CONVERSATION' => 'Conversation',
        'MESSAGE' => 'Message',
        'USER' => 'User'
    ],
    'action' => [
        'CREATE' => 'Create',
        'READ' => 'Read',
        'UPDATE' => 'Update',
        'DELETE' => 'Delete',
        'SEARCHALL' => 'Search All',
        'SEARCHCAT' => 'Search Category',
        'ACTIVATE' => 'Activate',
        'DEACTIVATE' => 'Deactivate',
        'ADD_ATTRIBUTE' => 'Add Attribute',
        'REMOVE_ATTRIBUTE' => 'Remove Attribute',
        'LOGIN' => 'Login',
        'LOGOUT' => 'Logout',
        'REGISTER' => 'Register',
        'VERIFY' => 'Verify',
        'REQUEST' => 'Request',
    ],
    'default' => [
        'COUNTRY' => 'Philippines'
    ],
    'seo' => [
        'DEFAULT' => [
            'PRIMARY' => [
                'TITLE' => 'Gemhead — Post what you\'re looking for',
                'DESCRIPTION' => 'Gemhead is a listing platform where people can post what they\'re looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.'
            ],
            'OG' => [
                'TYPE' => 'website',
                'URL' => 'https://metatags.io/',
                'TITLE' => 'Gemhead — Post what you\'re looking for',
                'DESCRIPTION' => 'Gemhead is a listing platform where people can post what they\'re looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.',
                'IMAGE' => '/images/gemhead-thumbnail.jpg',
            ],
            'TWITTER' => [
                'CARD' => 'summary_large_image',
                'URL' => 'https://metatags.io/',
                'TITLE' => 'Gemhead — Post what you\'re looking for',
                'DESCRIPTION' => 'Gemhead is a listing platform where people can post what they\'re looking for. We give sellers the opportunity to speak to these interested buyers, hoping to have a win-win situation for both parties.',
                'IMAGE' => '/images/gemhead-thumbnail.jpg',
            ]
        ],
    ]
];