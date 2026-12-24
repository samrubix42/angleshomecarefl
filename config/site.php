<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Business details
    |--------------------------------------------------------------------------
    */

    'name' => 'Angels Home Care, Florida',
    'short_name' => 'Angels Home Care',
    'license' => '299995482',
    'phone' => '+1 352 729 5459',
    'phone_href' => '+13527295459',
    'email' => env('SITE_CONTACT_EMAIL', 'info@angelshomecarefl.com'),
    'address' => '3400, CR 19-A, Mt Dora, FL 32757, U. S.',
    'tagline' => 'We provide personalized, non-medical care for seniors and individuals at home, ensuring their safety, independence, and comfort with our compassionate, rigorously trained caregivers.',
    'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3496.1706149012844!2d-81.64501039999999!3d28.8039891!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88e7a3a616e31e15%3A0xf9e4d888116a92df!2sAngels%20Around%20You%20Home%20Care%20LLC!5e0!3m2!1sen!2sus!4v1734009975248!5m2!1sen!2sus',

    'socials' => [
        'instagram' => 'https://www.instagram.com/angelshomecarefl/',
        'facebook' => 'https://www.facebook.com/angelshomecarefl',
        'x' => 'https://x.com/angelshcfl',
        'pinterest' => 'https://www.pinterest.com/angelshomecarefl/',
    ],

    'hours' => [
        'Monday - Friday' => '8:00 AM - 4:30 PM',
        'Saturday' => 'Closed',
        'Sunday' => 'Closed',
    ],

    /*
    |--------------------------------------------------------------------------
    | Home page hero slides
    |--------------------------------------------------------------------------
    */

    'slides' => [
        ['image' => 'images/slide-1.jpg', 'title' => 'Personalized Care Plans for Seniors'],
        ['image' => 'images/slide-2.jpg', 'title' => 'Worry-free care for loved ones'],
        ['image' => 'images/slide-3.jpg', 'title' => 'Helping Seniors Live with Dignity'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Services (slug => details)
    |--------------------------------------------------------------------------
    */

    'services' => [
        'dressing-personal-hygiene' => [
            'title' => 'Dressing & Personal Hygiene',
            'image' => 'images/svc-dressing.jpg',
            'items' => [
                'Bath/Shower Assistance',
                'Lotion Applied as Needed',
                'Teeth Brushing and Dental Appliance Cleaning',
                'Shaving',
                'Brushing/Styling Hair',
                'Finger & Toenail Care',
                'Physical Assistance Dressing',
                'Toileting Assistance/Reminders',
                'Monitor & Change Incontinence Undergarments',
                'Assistance With Bed Pans/Bedside Commode',
            ],
        ],
        'medication-reminders-management' => [
            'title' => 'Medication Reminders & Management',
            'image' => 'images/svc-medication.jpg',
            'items' => [
                'Remind and Assist in Taking Medications',
                'Monitor and Keep Record of Blood Pressure, Blood Sugar Readings Etc.',
                'Assist With Home Exercises',
                'Attend Medical Appointments & Relay Updates to Office',
            ],
        ],
        'meal-prep-nutritional-services' => [
            'title' => 'Meal Prep & Nutritional Services',
            'image' => 'images/svc-meal.jpg',
            'items' => [
                'Encourage Healthy Options for Meals',
                'Meal Prep and Planning',
                'Assistance With Eating',
                'Prepare Meals & Snacks',
                'Encourage Liquid Intake',
            ],
        ],
        'transportation' => [
            'title' => 'Transportation',
            'image' => 'images/svc-transportation.jpg',
            'items' => [
                'Caregivers Can Drive Client\'s Vehicle or Personal',
                'Doctors Appointments, Grocery Shopping, Social Activities, Church, Shopping Etc.',
            ],
        ],
        'temporary-long-term-services' => [
            'title' => 'Temporary/Long Term Services',
            'image' => 'images/svc-temporary.jpg',
            'items' => [
                'Adjustable Schedule To 24 Hour Care',
            ],
        ],
        'companionship' => [
            'title' => 'Companionship',
            'image' => 'images/svc-companionship.jpg',
            'items' => [
                'Engage For Conversation, Play Games, Read, Play Cards, Crafts Etc.',
                'Encourage To Assist in Daily Activities in The Home',
                'Emotional Support',
                'Accompany On Walks',
            ],
        ],
        'light-housework' => [
            'title' => 'Light Housework',
            'image' => 'images/svc-housework.jpg',
            'items' => [
                'Clean Kitchen, Do Dishes and Run Dishwasher',
                'Vacuum, Sweep and Mop Floors',
                'Do Laundry and Put Away',
                'Take Out Trash',
                'Change Bed Linens (As Needed)',
                'Wipe Down Bathroom, Sink and Shower',
                'Retrieve Mail',
                'Organization Skills',
                'Pet Care',
                'Dust Furniture, Lamps, Picture Frames',
                'Wipe Out Fridge',
            ],
        ],
        'special-care-situations' => [
            'title' => 'Special Care Situations',
            'image' => 'images/svc-special.jpg',
            'items' => [
                'Alzheimer\'s and Dementia Care',
                'Parkinson\'s Care',
                'Post-Surgery Care',
                'Catheter Care',
                'Colostomy Care',
                'End Of Life Care',
            ],
        ],
        'transitional-care-memory-care-alf-rehab' => [
            'title' => 'Transitional Care-Memory Care, ALF, Rehab',
            'image' => 'images/svc-transitional.jpg',
            'items' => [
                'Unpack Belongings',
                'Support While Acclimating to New Environment',
                'Plan For Activities in New Living Environment',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Why choose us
    |--------------------------------------------------------------------------
    */

    'why_choose_us' => [
        ['title' => 'Personalized Care Plans Tailored to You', 'text' => 'We design customized care plans that meet the unique needs of each individual, ensuring comfort, dignity, and independence.'],
        ['title' => 'Highly Trained & Compassionate Caregivers', 'text' => 'Our caregivers are not only skilled but also compassionate, providing respectful and empathetic care that feels like family.'],
        ['title' => 'Comprehensive Services for Complete Peace of Mind', 'text' => 'From daily personal care to specialized medical support, we offer a full range of services to keep your loved ones safe and comfortable.'],
        ['title' => 'Flexible Care Options to Fit Your Schedule', 'text' => 'Whether you need temporary assistance or 24-hour care, our flexible scheduling ensures we’re there when you need us most.'],
        ['title' => 'Trusted Support for Complex Medical Needs', 'text' => 'Our team has experience in providing care for Alzheimer’s, Parkinson’s, post-surgery recovery, and other complex health conditions, ensuring the highest standard of care.'],
        ['title' => 'Dedicated Emotional and Social Support', 'text' => 'We go beyond physical care by offering companionship, encouraging social activities, and providing emotional support to promote mental and emotional well-being.'],
    ],

    'differences' => [
        ['title' => 'Personalized Care Plans', 'text' => 'Tailored services to meet the specific needs of each individual, ensuring optimal care and well-being.'],
        ['title' => 'Experienced and Compassionate Caregivers', 'text' => 'Our team is highly skilled, reliable, and dedicated to offering respectful, compassionate support.'],
        ['title' => 'Wide Range of Services', 'text' => 'From personal hygiene assistance and medication management to companionship and light housekeeping, we offer comprehensive services.'],
        ['title' => 'Flexible Care Options', 'text' => 'We provide both short-term and long-term care, with schedules that can adapt to your needs, including 24-hour care.'],
        ['title' => 'Local & Trusted', 'text' => 'Proudly serving the Mount Dora, Florida community with a commitment to exceptional care and building trust with families.'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Testimonials
    |--------------------------------------------------------------------------
    */

    'testimonials' => [
        ['name' => 'Lisa R.', 'text' => 'Dr. Raj and his staff are wonderful! A situation arose quickly with my Mom and they had support in my home that night. I needed 8 hours a day, 7 days a week and they covered all my needs. Dr. Raj’s wife even came one evening. I highly recommend this company.'],
        ['name' => 'Tina D.', 'text' => 'Dr Raj and the Clinical staff at Angels Around You Home Care were quick to respond, flexible and available anytime we needed a care companion. Day or Night schedules available with timely notification. This team has worked diligently to be there for us to help provide basic private duty home care for my mother when I was not able to. Helping to put my mind at ease as I can work from home while caring for my mother. They truly help fill in for my family when necessary.'],
        ['name' => 'Alpa D.', 'text' => 'Angels Around You is a gem. We needed around the clock care for my dad and Dr Raj and his company came through for us. All of the home aides who came provided such gentle and loving care to my dad, especially Kat. Dr Raj and his wife Stephanie went above and beyond to make sure our needs were covered and that we were satisfied with the care we were getting. The best part is their flexible scheduling which allows you to schedule fewer than 4 hour chunks at a time. I highly recommend Angels Around You.'],
        ['name' => 'Swati T.', 'text' => 'For the past 18 months, Angels Around You Home Care has been helping me with my elderly mother so she can continue to live at the independent retirement community she loves. She has numerous health issues and is also somewhat of a challenging personality. However, the agency has been extremely patient, kind, and responsive to changes in her situation and needs. I have been impressed at how hard they try to find a great fit for a caretaker for Mom. Their communication has been excellent - they keep me updated with any changes to the caretaker who will be going to Mom as well as any issues the caretakers may be encountering. Every agent with whom I have spoken has been extremely compassionate and understanding. I would strongly recommend this agency to anyone who has an elderly loved one who needs assistance. Thank you for all you do, Angels!'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Blog posts (slug => details). Bodies live in resources/views/blogs/posts.
    |--------------------------------------------------------------------------
    */

    'blogs' => [
        'the-role-of-in-home-care-in-alzheimers-and-dementia-support' => [
            'title' => 'The Role of In-Home Care in Alzheimer’s and Dementia Support',
            'image' => 'images/blog-alzheimers.jpg',
            'date' => '2025-03-15',
            'excerpt' => 'Caring for a loved one with Alzheimer’s or dementia can be an emotionally and physically challenging experience.',
        ],
        'how-home-care-improves-recovery-after-surgery-or-hospital-stays' => [
            'title' => 'How Home Care Improves Recovery After Surgery or Hospital Stays',
            'image' => 'images/blog-recovery.jpg',
            'date' => '2025-03-15',
            'excerpt' => 'Recovering from surgery or a hospital stay can be challenging for anyone, but for seniors, the process often requires additional support.',
        ],
        '5-signs-its-time-to-consider-in-home-care-for-your-loved-one' => [
            'title' => '5 Signs It’s Time to Consider In-Home Care for Your Loved One',
            'image' => 'images/blog-5-signs.jpg',
            'date' => '2025-03-15',
            'excerpt' => 'As our loved ones age, it’s natural for their needs to evolve. While we all want our seniors to maintain their independence, there may come a time when in-home care becomes necessary.',
        ],
    ],

];
