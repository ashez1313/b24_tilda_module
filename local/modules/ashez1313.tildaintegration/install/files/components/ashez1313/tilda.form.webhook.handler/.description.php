<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentDescription = [
    'NAME' => GetMessage('ASHEZ1313_CREATE_LEAD_FROM_TILDA_COMPONENT_NAME'),
    'DESCRIPTION' => GetMessage('ASHEZ1313_CREATE_LEAD_FROM_TILDA_COMPONENT_DESCRIPTION'),
    'PATH' => [
        'ID' => 'ashez1313_custom',
        'CHILD' => [
            'ID' => 'tilda_form_handler',
            'NAME' => GetMessage('ASHEZ1313_CREATE_LEAD_FROM_TILDA_COMPONENT_NAME'),
        ],
    ],
];
