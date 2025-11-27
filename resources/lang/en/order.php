<?php

return [
    'list' => [
        'header' => 'Orders',
        'table-col' => [
            'id' => 'Id',
            'title' => 'Title',
            'message' => 'Message',
            'status' => 'Status',
            'delivery_date' => 'Delivery day',
            'sent' => 'Sent',
            'created_at' => 'Created',
            'actions' => 'Actions',
        ],
        'form' => [
            'date_form' => 'Date From',
            'date_to' => 'Date to',
            'status' => 'Status',
            'send' => 'Show',
        ]
    ],
    'info' => [
        'header' => 'Order #:id',
        'header_return' => 'Return #:id',
        'title' => 'Title',
        'status' => 'Status',
        'created_at' => 'Created',
        'sent_at' => 'Sent',
        'delivery_date' => 'Delivery day',
        'message' => 'Message',
        'items' => 'Items',
        'name' => 'Name',
        'amount' => 'Amount',
        'id' => 'Id',
        'cancel_order' => 'Cancel',
        'cancel_confirm' => 'Are you sure?',
        'docs' => 'Docs',
        'object_name' => 'Object name',
        'customer_message' => 'Customer message',
        'city' => 'City',
        'zip' => 'Zip',
        'address' => 'Address',
        'contact_name' => 'Contact name',
        'contact_email' => 'Contact email',
        'contact_phone' => 'Contact phone',
        'shipping_name' => 'Shipping',
        'secondary_name' => 'Secondary name',
        'secondary_phone' => 'Secondary phone',
        'fast_buy' => 'Fast buy'
    ],
    'status' => [
        'all' => 'All',
        'new' => 'New',
        'sent' => 'Sent'
    ],
    'ordered_for_selected_period' => 'Total amount of orders during chosen period',
    'amount_orders' => 'Total amount of orders',
    'amount_rents' => 'Total amount of tools on rental',
    'amount_rents_period' => 'Total amount of tools on rental during chosen period',
];
