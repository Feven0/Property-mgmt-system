<?php
return [
    'attachement_types' => [
        'id' => 'ID / PASSPORT',
        'liscence' => 'liscence',
        'aggrement' => 'aggrement',
        'guarantee_letter'=>'Guarantee letter',
        'other'=>'other'
     ],
     'document_type'=>[
        'payment' => 'payment',
        'invoice' => 'invoice'
     ],
     'purchase_types' => [
        'item' => 'Item',
        'fixed_asset' => 'Fixed Asset',
        'service' => 'Service',
    ],
    'payment_types' => [
        'cash' => 'Cash',
        'credit' => 'Credit',
    ],
    'vat_percentage' => [
        '15' => '15%',
        '0' => 'No VAT',
        'tot' => 'TOT',
    ],
    'withhold_types' => [
        '0' => 'No WithHold',
        '1' => 'WithHold',
    ],
    'invoice_types' => [
        '0' => 'rent',
        '1' => 'utility',
    ],

    'maintenance_request_types' => [
    '0' => 'plumbing',
    '1' => 'electrical',
    '2' => 'heating',
    '3' => 'air_conditioning',
    '4' => 'appliance_repair',
    '5' => 'painting',
    '6' => 'cleaning',
    '7' => 'landscaping',
    '8' => 'pest_control',
    '9' => 'roofing',
    '10' => 'flooring',
    '11' => 'water_damage',
    '12' => 'locksmith',
    '13' => 'furniture_moving',
    '14' => 'window_repair',
    ],
   
    'status' => [
        'pending'=>'pending',
        'in_progress'=>'in_progress',
        'completed'=>'completed',
        'rejected'=>'rejected',
        'converted'=>'converted',
        'approved'=>'approved',
        'owner_approved'=>'Owner Approved',
    ],

    'gender'=>[
        'female',
        'male'
    ],

    'block_type'=>[
        'Shop'=>'Shop',
        'Apartment'=>'Apartment',
        'Office'=>'Office',
        'Storage'=>'Storage'
    ],

    'utility_type'=>[
        'electricity'=>'electricity',
        'water'=>'water',
        'generator'=>'generator',
        'internet'=>'internet',
    
    ],
    'first_payment'=>[
        '2'=>'for 2 months',
        '3'=>'for 3 months',
        '4'=>'for 4 months',
        '6'=>'for 6 months',
        '12'=>'for a year',
    
    ],

];

