<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — DESTINATION CONTENT
|--------------------------------------------------------------------------
| gallery_categories separates destination imagery from accommodation.
| Every destination has an accommodation category, even when empty.
| The legacy gallery field is retained for compatibility and excludes
| accommodation photographs.
|--------------------------------------------------------------------------
*/

return [



'irecha' => [
    'name' => 'Irecha',
    'category' => 'Culture & Festivals',

    'description' => 'Experience Irecha, the Oromo thanksgiving festival celebrating gratitude, renewal, unity and the connection between people and nature. Discover the cultural traditions, colorful celebrations, traditional clothing, music and community gatherings that make this important Ethiopian festival a remarkable cultural experience.',

    'image' => 'irecha1.jpg',

    'video' => 'irrechaa.mp4',

    'videos' => [
        'irrechaa.mp4',
        'irecha_ethiopia.mp4',
    ],

    'gallery' => [
        'irecha1.jpg',
        'irecha2.jpg',
        'irecha3.jpg',
        'irecha4.jpg',
    ],

    'gallery_categories' => [
        'culture' => [
            'title' => 'Irecha Festival & Oromo Culture',
            'description' => 'Discover the traditions, celebrations and cultural heritage of Irecha.',
            'images' => [
                'irecha1.jpg',
                'irecha2.jpg',
                'irecha3.jpg',
                'irecha4.jpg',
            ],
        ],

        'accommodation' => [
            'title' => 'Hotels & Accommodation',
            'description' => 'Accommodation options for visitors attending Irecha celebrations.',
            'images' => [],
        ],
    ],

    'highlights' => [
        'Oromo thanksgiving traditions',
        'Cultural celebrations and community gatherings',
        'Traditional Oromo clothing and music',
        'Cultural heritage and community unity',
    ],

    'experiences' => [
        'Discover the meaning and traditions of Irecha',
        'Experience traditional Oromo music and celebrations',
        'Explore Oromo cultural heritage',
        'Learn about the festival from local communities',
    ],
],



    'lalibela' => [
        'name' => 'Lalibela',
        'category' => 'Historic Heritage',
        'description' => 'Step into the extraordinary history of Lalibela, home to eleven remarkable medieval rock-hewn churches carved directly into solid volcanic rock. Discover the spiritual traditions, ancient architecture and living religious heritage that make this UNESCO World Heritage Site one of Ethiopia’s most treasured destinations.',
        'image' => 'lalibela.png',
        'video' => 'lalibela-ethiopia(1080p).mp4',

        'gallery' => [
            'lalibela_1.jpg',
            'lalibela_2.jpg',
            'lalibela_3.jpg',
            'bete_medhane_alem.jpg',
            'lalibela_hurches-saint-gorge.avif',
            'Stewart-Mcpherson-Lalibela-2.avif',
            'Stewart-Mcpherson-Lalibela-5.avif',
            'lalibela_image1.avif',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'Churches & Historic Landmarks',
                'description' => 'Discover Lalibela’s extraordinary rock-hewn churches and historic religious architecture.',
                'images' => [
                    'lalibela_1.jpg',
                    'lalibela_2.jpg',
                    'lalibela_3.jpg',
                    'bete_medhane_alem.jpg',
                    'lalibela_hurches-saint-gorge.avif',
                    'Stewart-Mcpherson-Lalibela-2.avif',
                    'Stewart-Mcpherson-Lalibela-5.avif',
                    'lalibela_image1.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Explore places to stay around Lalibela, from welcoming lodges to distinctive highland retreats.',
                'images' => [
                    'lalibela_hudad-lodge-7.avif',
                    'lalibela_hudad-lodge-12.avif',
                ],
            ],
        ],

        'highlights' => [
            'Biete Medhane Alem',
            'Biete Giyorgis (Church of Saint George)',
            'Biete Maryam',
            'The Northern and Eastern Church Groups',
            'Traditional Ethiopian Orthodox Christian heritage',
        ],

        'experiences' => [
            'Explore the remarkable rock-hewn churches with a knowledgeable local guide',
            'Discover traditional religious ceremonies and spiritual heritage respectfully',
            'Learn about medieval Ethiopian architecture and craftsmanship',
            'Experience traditional coffee ceremonies and local cuisine',
        ],
    ],

    'simien-mountains' => [
        'name' => 'Simien Mountains',
        'category' => 'Nature & Adventure',
        'description' => 'Journey through the spectacular Simien Mountains, where towering peaks, dramatic escarpments and deep valleys create one of Africa’s most breathtaking highland landscapes. Discover extraordinary trekking routes and the remarkable wildlife of the Ethiopian highlands, including the endemic Gelada baboon and Walia ibex.',
        'image' => 'simien-mountains.jpg',

        'gallery' => [
            'semein1.jpg',
            'semein2.jpg',
            'semein3.jpg',
            'semein4.jpg',
            'semein5.jpg',
            'Simien-Mountains-5.avif',
            'Jinbar_falls_Simiens.avif',
            'simien-mountains-landscape-4.avif',
            'Tom-Simiens-10.avif',
            'Tom-Simiens-6.avif',
            'Tom-Simiens-_rest_visitors_4.avif',
            'E_ALL_looking-over-simiens.avif',
            'Afretnoonsun_imiens-12.avif',
            'campsite-in-the-simien-mountains-ethiopia.avif',
            'simien-mountains-viewpoint_takingbreak.avif',
            'simien-mountains-viewpoint-roof_2.avif',
            'simien-mountains-gelada-monkey-2.avif',
            'armscout_simien-mountains-landscape-5.avif',
            'monkey-Simien-Mountains-5.avif',
            'Marc-Simien-Mountains-3.avif',
            'Community-Trekking-14.avif',
            'Simiens-kib-7.avif',
            'Simiens-kib-10.avif',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Mountain Landscapes & Wildlife',
                'description' => 'Explore dramatic highland scenery, wildlife habitats and spectacular mountain viewpoints.',
                'images' => [
                    'semein1.jpg',
                    'semein2.jpg',
                    'semein3.jpg',
                    'semein4.jpg',
                    'semein5.jpg',
                    'Simien-Mountains-5.avif',
                    'Jinbar_falls_Simiens.avif',
                    'simien-mountains-landscape-4.avif',
                    'Tom-Simiens-10.avif',
                    'Tom-Simiens-6.avif',
                    'E_ALL_looking-over-simiens.avif',
                    'Afretnoonsun_imiens-12.avif',
                    'simien-mountains-gelada-monkey-2.avif',
                    'armscout_simien-mountains-landscape-5.avif',
                    'monkey-Simien-Mountains-5.avif',
                    'Marc-Simien-Mountains-3.avif',
                ],
            ],
            'experiences' => [
                'title' => 'Trekking & Outdoor Experiences',
                'description' => 'See the trails, campsites and outdoor experiences that make the Simien highlands memorable.',
                'images' => [
                    'Tom-Simiens-_rest_visitors_4.avif',
                    'campsite-in-the-simien-mountains-ethiopia.avif',
                    'simien-mountains-viewpoint_takingbreak.avif',
                    'simien-mountains-viewpoint-roof_2.avif',
                    'Community-Trekking-14.avif',
                    'Simiens-kib-7.avif',
                    'Simiens-kib-10.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Mountain Lodges',
                'description' => 'Discover accommodation options for exploring the Simien Mountains.',
                'images' => [
                    'sismienlodge_Limalimo3-1.avif',
                ],
            ],
        ],

        'highlights' => [
            'Ras Dashen, Ethiopia’s highest mountain',
            'Jinbar Waterfall',
            'Imet Gogo viewpoint',
            'The dramatic Simien escarpment',
            'Gelada baboon and Walia ibex habitats',
        ],

        'experiences' => [
            'Enjoy guided highland trekking and multi-day hiking routes',
            'Observe Gelada baboons in their natural habitat',
            'Discover spectacular mountain viewpoints and valleys',
            'Experience camping beneath the Ethiopian highland skies',
        ],
    ],

    'bale-mountains' => [
        'name' => 'Bale Mountains',
        'category' => 'Nature & Wildlife',
        'description' => 'Explore the remarkable wilderness of Bale Mountains National Park, famous for its Afro-alpine moorlands, ancient forests and extraordinary biodiversity. Discover the Sanetti Plateau, scenic mountain trails and habitats of rare wildlife, including the Ethiopian wolf and mountain nyala.',
        'image' => 'bale_mount_1.jpg',
        'video' => 'bale_ethiopia(1080p).mp4',

        'gallery' => [
            'bale_mount_2.jpg',
            'bale_mount_3.jpg',
            'bale_mount_4.jpg',
            'bale_mount_5.jpg',
            'bale_mount_senetti.jpg',
            'bale_mount_senetti_2.jpg',
            'bale-mountains-national-park-sanetti-plateau.avif',
            'bale-mountains-national-park.avif',
            'bale-mountains-national-park-grasslands.avif',
            'bale-mountains-national-park-mist.avif',
            'bale-mountains-ethiopian-wolf.avif',
            'bale-mountains-ethiopian-wolf-in-sanetti-plateau.avif',
            'bale-mountains-harenna-forest.avif',
            'bale-mountains-tulu-dimtu.avif',
            'bale-mountains-waterfall.avif',
            'bale-mountains-lake.avif',
            'bale-mountains-landscape.avif',
            'bale-mountains-mountain-sky.avif',
            'bale-mountains-mountain-backdrop.avif',
            'bale-mountains-mountains-and-trees.avif',
            'bale-mountains-field.avif',
            'bale-mountains-flower.avif',
            'bale-mountains-fauna-2.avif',
            'bale-mountains-bird-in-tree.avif',
            'bale-mountains-monkey.avif',
            'bale-mountains-monkey-in-tree.avif',
            'bale-mountains-view-from-mountain-road.avif',
            'bale-mountains-coffee-beans.avif',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Landscapes & National Park',
                'description' => 'Explore the Sanetti Plateau, Harenna Forest and the diverse landscapes of Bale.',
                'images' => [
                    'bale_mount_2.jpg',
                    'bale_mount_3.jpg',
                    'bale_mount_4.jpg',
                    'bale_mount_5.jpg',
                    'bale_mount_senetti.jpg',
                    'bale_mount_senetti_2.jpg',
                    'bale-mountains-national-park-sanetti-plateau.avif',
                    'bale-mountains-national-park.avif',
                    'bale-mountains-national-park-grasslands.avif',
                    'bale-mountains-national-park-mist.avif',
                    'bale-mountains-harenna-forest.avif',
                    'bale-mountains-tulu-dimtu.avif',
                    'bale-mountains-waterfall.avif',
                    'bale-mountains-lake.avif',
                    'bale-mountains-landscape.avif',
                    'bale-mountains-mountain-sky.avif',
                    'bale-mountains-mountain-backdrop.avif',
                    'bale-mountains-mountains-and-trees.avif',
                    'bale-mountains-field.avif',
                    'bale-mountains-flower.avif',
                    'bale-mountains-view-from-mountain-road.avif',
                ],
            ],
            'wildlife' => [
                'title' => 'Wildlife & Biodiversity',
                'description' => 'Discover the wildlife and birdlife of this remarkable highland ecosystem.',
                'images' => [
                    'bale-mountains-ethiopian-wolf.avif',
                    'bale-mountains-ethiopian-wolf-in-sanetti-plateau.avif',
                    'bale-mountains-fauna-2.avif',
                    'bale-mountains-bird-in-tree.avif',
                    'bale-mountains-monkey.avif',
                    'bale-mountains-monkey-in-tree.avif',
                ],
            ],
            'culture' => [
                'title' => 'Local Character & Coffee',
                'description' => 'Discover details of the wider Bale region and its local character.',
                'images' => [
                    'bale-mountains-coffee-beans.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Mountain Lodges',
                'description' => 'Explore places to stay while discovering Bale Mountains National Park.',
                'images' => [
                    'bale-mountains-national-park-lodge-view.avif',
                    'Bale-Mountains-Lodge-1.avif',
                    'bale-mountains-lodge-4.avif',
                ],
            ],
        ],

        'highlights' => [
            'Sanetti Plateau',
            'Harenna Forest',
            'Tullu Dimtu mountain area',
            'Ethiopian wolf habitat',
            'Mountain nyala and highland wildlife',
        ],

        'experiences' => [
            'Explore the Sanetti Plateau on a guided wildlife excursion',
            'Look for Ethiopian wolves with experienced local guides',
            'Discover the forests and waterfalls of the Harenna region',
            'Enjoy birdwatching, photography and mountain hiking',
        ],
    ],

    'danakil' => [
        'name' => 'Danakil Depression',
        'category' => 'Natural Wonders',
        'description' => 'Enter one of the planet’s most extraordinary geological landscapes, where colorful mineral terraces, active volcanic features and vast salt flats create an almost otherworldly environment. Discover the remarkable formations of Dallol, the dramatic landscape around Erta Ale and the traditional salt-mining heritage of the Afar region.',
        'image' => 'danakil.png',
        'video' => 'ertale_ethiopia(1080p).mp4',

        'gallery' => [
            'danakil1.jpg',
            'danakil2.jpg',
            'danakil3.jpg',
            'dallol1.jpg',
            'dallol2.jpg',
            'dallol3.jpg',
            'Danakil-Depression-23.avif',
            'Danakil-Depression-26.avif',
            'Danakil-depression-marc-dallol.avif',
            'danakil_camels.avif',
            'Stewart-Mcpherson-Dallol.avif',
            'Stewart-Mcpherson-Lake-Karum.avif',
            'salt-pool-danakil-depression.avif',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Desert Landscapes & Geological Wonders',
                'description' => 'Explore the extraordinary colors, salt formations and volcanic landscapes of the Danakil region.',
                'images' => [
                    'danakil1.jpg',
                    'danakil2.jpg',
                    'danakil3.jpg',
                    'dallol1.jpg',
                    'dallol2.jpg',
                    'dallol3.jpg',
                    'Danakil-Depression-23.avif',
                    'Danakil-Depression-26.avif',
                    'Danakil-depression-marc-dallol.avif',
                    'Stewart-Mcpherson-Dallol.avif',
                    'Stewart-Mcpherson-Lake-Karum.avif',
                    'salt-pool-danakil-depression.avif',
                ],
            ],
            'culture' => [
                'title' => 'Afar Culture & Desert Traditions',
                'description' => 'Discover the region’s traditional desert travel and salt-mining heritage.',
                'images' => [
                    'danakil_camels.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Desert Accommodation',
                'description' => 'Accommodation information for guided journeys through the Danakil region.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Dallol hydrothermal landscape',
            'Erta Ale volcanic area',
            'Lake Asale salt flats',
            'Traditional Afar salt-mining landscapes',
            'The colorful mineral formations of the Danakil region',
        ],

        'experiences' => [
            'Explore the geological formations with an authorized local tour operator',
            'Discover the history and traditions of Afar salt mining',
            'Experience guided desert excursions',
            'Photograph the extraordinary volcanic and mineral landscapes',
        ],
    ],



    'lake-langano' => [
        'name' => 'Lake Langano',
        'category' => 'Lakes & Nature',

        'description' => 'Discover Lake Langano, one of Ethiopia’s beautiful Rift Valley lakes in the Oromia Region. Surrounded by scenic landscapes and lakeside resorts, Langano offers a relaxing escape with opportunities for nature exploration, birdwatching, photography and lakeside recreation. Experience the natural beauty and welcoming atmosphere of this remarkable Ethiopian destination.',

        'image' => 'langano1.jpg',

        'video' => 'langano_ethiopia(720p).mp4',

        'gallery' => [
            'langano1.jpg',
            'langano2.jpg',
            'langano3.jpg',
            'langano_detail9.webp',
        ],

        'gallery_categories' => [

            'nature' => [
                'title' => 'Lake Views & Natural Landscapes',
                'description' => 'Explore the beautiful shoreline, scenic surroundings and natural landscapes of Lake Langano.',
                'images' => [
                    'langano1.jpg',
                    'langano2.jpg',
                    'langano3.jpg',
                    'langano_detail9.webp',
                ],
            ],

            'accommodation' => [
                'title' => 'Hotels, Resorts & Accommodation',
                'description' => 'Discover lakeside accommodation and relaxing resort experiences around Lake Langano.',
                'images' => [],
            ],

        ],

        'highlights' => [
            'Beautiful Rift Valley lake scenery',
            'Lakeside resorts and relaxation',
            'Birdwatching and nature exploration',
            'Photography and scenic viewpoints',
            'Outdoor recreation and lakeside experiences',
        ],

        'experiences' => [
            'Enjoy the scenic shores of Lake Langano',
            'Discover lakeside resorts and accommodation',
            'Experience birdwatching and nature photography',
            'Relax and enjoy the natural surroundings',
            'Explore the wider Ethiopian Rift Valley landscape',
        ],
    ],


    'lake-langano' => [
        'name' => 'Lake Langano',
        'category' => 'Lakes & Nature',

        'description' => 'Discover Lake Langano, a beautiful Rift Valley lake in the Oromia Region of Ethiopia. Known for its scenic shoreline, surrounding landscapes and lakeside resorts, Langano offers a relaxing escape for visitors seeking nature, recreation and outdoor experiences. Enjoy the peaceful atmosphere, explore the lakeside surroundings and discover one of Ethiopia’s popular natural destinations.',

        'image' => 'langano1.jpg',

        'video' => 'langano_ethiopia(720p).mp4',

        'gallery' => [
            'langano1.jpg',
            'langano2.jpg',
            'langano3.jpg',
            'langano_detail9.webp',
            'Boats-in-lake-langano.avif',
            'Hara-langano-lodge-lakeside-view.avif',
            'Lake-Langano-Hara-Langano-Lodge.avif',
        ],

        'gallery_categories' => [

            'nature' => [
                'title' => 'Lake Views & Natural Landscapes',
                'description' => 'Explore the beautiful lake, shoreline and surrounding Rift Valley scenery.',
                'images' => [
                    'langano1.jpg',
                    'langano2.jpg',
                    'langano3.jpg',
                    'langano_detail9.webp',
                    'Boats-in-lake-langano.avif',
                ],
            ],

            'accommodation' => [
                'title' => 'Hotels & Lakeside Resorts',
                'description' => 'Discover lakeside accommodation and relaxing resort experiences around Lake Langano.',
                'images' => [
                    'Hara-langano-lodge-lakeside-view.avif',
                    'Lake-Langano-Hara-Langano-Lodge.avif',
                ],
            ],

        ],

        'highlights' => [
            'Beautiful Ethiopian Rift Valley lake',
            'Scenic lakeside landscapes',
            'Lakeside resorts and relaxation',
            'Birdwatching and nature exploration',
            'Outdoor recreation and photography',
        ],

        'experiences' => [
            'Enjoy the scenic shores of Lake Langano',
            'Discover lakeside resorts and accommodation',
            'Explore the surrounding natural landscapes',
            'Enjoy birdwatching and nature photography',
            'Relax and experience the beauty of the Rift Valley',
        ],
    ],



    'gondar' => [
        'name' => 'Gondar',
        'category' => 'Historic Heritage',
        'description' => 'Travel into Ethiopia’s imperial past in Gondar, once the capital of the Ethiopian Empire. Explore the magnificent Royal Enclosure with its historic castles and palaces, admire the remarkable murals of Debre Berhan Selassie Church and discover the architectural legacy of the city’s royal dynasties.',
        'image' => 'gondarine1.jpg',
        'video' => 'gondar_ethiopia(720p).mp4',

        'gallery' => [
            'gondar_detail1.jpg',
            'gondar_detail2.jpg',
            'gondar_detail3.jpg',
            'gondar_detail4.jpg',
            'gondar_detail5.jpg',
            'gondar_detail6.jpg',
            'gondar_detail7.jpg',
            'fasil-ghebbi-royal-enclosure-gondar.avif',
            'fasil-ghebbi-royal-enclosure-gondar-3.avif',
            'fasil-ghebbi-royal-enclosure-gondar-4.avif',
            'fasil-ghebbi-royal-enclosure-gondar-5.avif',
            'fasil-ghebbi-royal-enclosure-gondar-9.avif',
            'debre-birhan-selassie-church-gondar.avif',
            'debre-birhan-selassie-church-gondar-3.avif',
            'gonder-fasiladas-bath.avif',
            'gonder-fasiladas-bath-5.avif',
            'gonder-castles-3.avif',
            'gonder-castles-4.avif',
            'Gondar-13.avif',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'Castles & Historic Landmarks',
                'description' => 'Explore the royal architecture and historic landmarks of Gondar.',
                'images' => [
                    'gondar_detail1.jpg',
                    'gondar_detail2.jpg',
                    'gondar_detail3.jpg',
                    'gondar_detail4.jpg',
                    'gondar_detail5.jpg',
                    'gondar_detail6.jpg',
                    'gondar_detail7.jpg',
                    'fasil-ghebbi-royal-enclosure-gondar.avif',
                    'fasil-ghebbi-royal-enclosure-gondar-3.avif',
                    'fasil-ghebbi-royal-enclosure-gondar-4.avif',
                    'fasil-ghebbi-royal-enclosure-gondar-5.avif',
                    'fasil-ghebbi-royal-enclosure-gondar-9.avif',
                    'gonder-fasiladas-bath.avif',
                    'gonder-fasiladas-bath-5.avif',
                    'gonder-castles-3.avif',
                    'gonder-castles-4.avif',
                    'Gondar-13.avif',
                ],
            ],
            'culture' => [
                'title' => 'Churches & Religious Heritage',
                'description' => 'Discover Gondar’s distinctive religious art and historic church heritage.',
                'images' => [
                    'debre-birhan-selassie-church-gondar.avif',
                    'debre-birhan-selassie-church-gondar-3.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Explore accommodation options for your stay in the Gondar region.',
                'images' => [
                    'Limalimo-kib-gondar-3.avif',
                    'Limalimo-kib-5.avif',
                ],
            ],
        ],

        'highlights' => [
            'Fasil Ghebbi Royal Enclosure',
            'Fasilides Castle',
            'Debre Berhan Selassie Church',
            'Fasilides Bath',
            'Qusquam historic complex',
        ],

        'experiences' => [
            'Explore the historic royal castles with a local guide',
            'Discover Ethiopian imperial architecture and history',
            'Admire traditional religious murals and church heritage',
            'Experience Gondar’s local food and cultural traditions',
        ],
    ],



    'gadaa-cultural-heritage' => [
        'name' => 'Gadaa Cultural Heritage',
        'category' => 'Culture & Heritage',

        'description' => 'Discover the Gadaa system, the traditional democratic social, political and cultural system of the Oromo people. Recognized by UNESCO as an Intangible Cultural Heritage of Humanity, Gadaa represents generations of indigenous knowledge, leadership, social organization, conflict resolution and community values. Explore the traditions and cultural identity that continue to shape Oromo society.',

        'image' => 'gadaa_detail1.jpg',

        'gallery' => [
            'gadaa_detail1.jpg',
            'gadaa_detail2.jpg',
            'gadaa_detail3.jpg',
            'gadaa_detail4.jpg',
            'gadaa_detail5.jpg',
            'gadaa_detail6.jpg',
            'gadaa_detail7.jpg',
            'gadaa_detail8.jpg',
            'gadaa_detail9.jpg',
            'gadaa_detail10.jpg',
        ],

        'gallery_categories' => [

            'culture' => [
                'title' => 'Gadaa Traditions & Cultural Heritage',
                'description' => 'Explore the traditions, ceremonies, values and cultural identity of the Oromo people.',
                'images' => [
                    'gadaa_detail1.jpg',
                    'gadaa_detail2.jpg',
                    'gadaa_detail3.jpg',
                    'gadaa_detail4.jpg',
                    'gadaa_detail5.jpg',
                    'gadaa_detail6.jpg',
                    'gadaa_detail7.jpg',
                    'gadaa_detail8.jpg',
                    'gadaa_detail9.jpg',
                    'gadaa_detail10.jpg',
                ],
            ],

            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Explore accommodation options when planning a cultural journey through Oromia.',
                'images' => [],
            ],

        ],

        'highlights' => [
            'UNESCO-recognized Oromo Gadaa system',
            'Traditional Oromo leadership and governance',
            'Indigenous knowledge and cultural values',
            'Community traditions and ceremonies',
            'Oromo history and cultural identity',
        ],

        'experiences' => [
            'Learn about the traditional Gadaa governance system',
            'Discover Oromo cultural traditions and values',
            'Explore indigenous knowledge and community heritage',
            'Understand traditional systems of leadership and social organization',
        ],
    ],




    'axum' => [
        'name' => 'Axum',
        'category' => 'Ancient History',
        'description' => 'Discover the ancient Kingdom of Aksum, one of the great civilizations of the ancient world. Explore monumental granite obelisks, royal tombs and archaeological remains that reveal a powerful trading empire and the early history of Christianity in Ethiopia.',
        'image' => 'aksum_1.jpg',
        'video' => 'axum_ethiopia(1080p).mp4',

        'gallery' => [
            'aksum_2.jpg',
            'aksum_3.jpg',
            'aksum_5.jpg',
            'aksumitestate1.jpg',
            'aksumitestate2.jpg',
            'aksumitestate3.jpg',
            'Axum-3.avif',
            'New-year-special-axum.avif',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'Ancient Monuments & Archaeology',
                'description' => 'Discover the monuments and archaeological heritage of the ancient Aksumite kingdom.',
                'images' => [
                    'aksum_2.jpg',
                    'aksum_3.jpg',
                    'aksum_5.jpg',
                    'aksumitestate1.jpg',
                    'aksumitestate2.jpg',
                    'aksumitestate3.jpg',
                    'Axum-3.avif',
                    'New-year-special-axum.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Explore accommodation options in and around Axum.',
                'images' => [
                    'yared-zema_axumhotel.avif',
                    'yared-zema-2.avif',
                    'yared-zema-3.avif',
                    'yared-zema-4.avif',
                    'yared-zema-6.avif',
                    'yared-zema-7.avif',
                    'yared-zema-twin-beds.avif',
                ],
            ],
        ],

        'highlights' => [
            'Northern Stelae Park',
            'King Ezana’s Inscription',
            'Archaeological remains of the ancient Aksumite city',
            'Tombs of ancient kings',
            'Church of St Mary of Zion',
        ],

        'experiences' => [
            'Explore ancient monuments and archaeological sites',
            'Learn about the Aksumite Kingdom and its trading history',
            'Discover the history of Christianity in Ethiopia',
            'Visit local cultural and historical museums',
        ],
    ],

    'harar' => [
        'name' => 'Harar',
        'category' => 'Cultural Heritage',
        'description' => 'Lose yourself in the fascinating walled city of Harar Jugol, celebrated for its colorful traditional houses, narrow alleyways, historic mosques and lively markets. Discover the city’s distinctive Harari culture, centuries-old trading traditions and famous evening hyena-feeding experience.',
        'image' => 'hararjugol1.jpg',

        'gallery' => [
            'hararjugol2.jpg',
            'hararjugol3.jpg',
            'Harar_Jugol_1.jpg',
            'Harar-Wall.avif',
            'Harar-1.avif',
            'Feeding-hyenas-Harar.avif',
            'hyena_feeding.webp',
            'STE_4_Stewart_McPherson_ALL_Hyena.avif',
            'STE_4_Stewart_McPherson_ALL_hyena-man.avif',
        ],

        'gallery_categories' => [
            'culture' => [
                'title' => 'Harari Culture & Old Town',
                'description' => 'Explore the historic walled city, traditional architecture and distinctive local culture.',
                'images' => [
                    'hararjugol2.jpg',
                    'hararjugol3.jpg',
                    'Harar_Jugol_1.jpg',
                    'Harar-Wall.avif',
                    'Harar-1.avif',
                ],
            ],
            'experiences' => [
                'title' => 'Local Traditions & Wildlife Encounters',
                'description' => 'Discover the region’s well-known hyena-feeding tradition through responsible local experiences.',
                'images' => [
                    'Feeding-hyenas-Harar.avif',
                    'hyena_feeding.webp',
                    'STE_4_Stewart_McPherson_ALL_Hyena.avif',
                    'STE_4_Stewart_McPherson_ALL_hyena-man.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for exploring Harar and its historic old town.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Harar Jugol historic walled city',
            'Traditional Harari houses',
            'Arthur Rimbaud Cultural Centre',
            'Historic Jami Mosque and surrounding old-town streets',
            'Harar traditional markets',
        ],

        'experiences' => [
            'Walk through the historic alleyways with a local guide',
            'Discover traditional Harari homes and cultural heritage',
            'Explore colorful markets and local craftsmanship',
            'Learn about the famous hyena-feeding tradition through responsible local operators',
        ],
    ],

    'omo-valley' => [
        'name' => 'Omo Valley',
        'category' => 'Culture & Heritage',
        'description' => 'Experience the extraordinary cultural diversity of Ethiopia’s Lower Omo Valley, home to communities with distinctive languages, traditions, craftsmanship and ways of life. Discover the region’s landscapes, local markets and cultural heritage through respectful visits guided by local communities.',
        'image' => 'omovalley1.jpg',
        'video' => 'omo_valley_ethiopia1(1080p).mp4',

        'gallery' => [
            'omovalley2.jpg',
            'omovalley3.jpg',
            'Mark-Omo-Valley-Karo.avif',
            'Mark-Omo-Valley.avif',
            'Omo-valley-pic-2.avif',
            'Omo-valley-pic-3.avif',
            'Omo-dancing.avif',
            'Omo-body-paint-WE.avif',
            'Omo_Valley_Banner_Ste.avif',
            'Omo_valley_banner_ste_2.avif',
            'Customer-imagery-omo.avif',
            'Customer-imagery-omo-4.avif',
            'Omo-gallery.avif',
            'places-to-visit-omo-valley-thumb.avif',
        ],

        'gallery_categories' => [
            'culture' => [
                'title' => 'People, Culture & Traditions',
                'description' => 'Discover the diversity of communities, cultural expression and traditions of the Lower Omo Valley.',
                'images' => [
                    'omovalley2.jpg',
                    'omovalley3.jpg',
                    'Mark-Omo-Valley-Karo.avif',
                    'Mark-Omo-Valley.avif',
                    'Omo-valley-pic-2.avif',
                    'Omo-valley-pic-3.avif',
                    'Omo-dancing.avif',
                    'Omo-body-paint-WE.avif',
                    'Omo_Valley_Banner_Ste.avif',
                    'Omo_valley_banner_ste_2.avif',
                    'Customer-imagery-omo.avif',
                    'Customer-imagery-omo-4.avif',
                    'Omo-gallery.avif',
                    'places-to-visit-omo-valley-thumb.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels, Lodges & Camps',
                'description' => 'Explore places to stay while discovering the Lower Omo Valley.',
                'images' => [
                    'paradise-lodge-view-from-restaurant-omo-valley.avif',
                    'lales-camp-omo-valley-ethiopia.avif',
                    'lales-camp-in-omo-valley-ethiopia.avif',
                ],
            ],
        ],

        'highlights' => [
            'Lower Omo Valley cultural landscape',
            'Local community markets',
            'Traditional village architecture',
            'Omo River landscapes',
            'Distinctive regional crafts and cultural traditions',
        ],

        'experiences' => [
            'Arrange respectful community-led cultural visits',
            'Learn about local crafts and traditional knowledge',
            'Explore regional markets with local guides',
            'Discover the landscapes and wildlife of the Lower Omo region',
        ],
    ],

    'wenchi' => [
        'name' => 'Wenchi Crater Lake',
        'category' => 'Nature & Adventure',
        'description' => 'Discover the peaceful beauty of Wenchi Crater Lake, a spectacular volcanic lake surrounded by green highlands and rolling hills. Enjoy scenic hiking trails, horseback riding, lakeside views and visits to small islands and historic monastery sites within this remarkable natural setting.',
        'image' => 'wanchi_1.jpg',
        'video' => 'wenchi_ethiopia(720p).mp4',

        'gallery' => [
            'wanchi_2.jpg',
            'wanchi_3.jpg',
            'wanchi_4.jpg',
            'wanchi_5.jpg',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Crater Lake & Highland Landscapes',
                'description' => 'Enjoy the lake, green hills and scenic highland views of Wenchi.',
                'images' => [
                    'wanchi_2.jpg',
                    'wanchi_3.jpg',
                    'wanchi_4.jpg',
                    'wanchi_5.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for a relaxing visit to Wenchi.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Wenchi volcanic crater lake',
            'Green highland landscapes',
            'Lake islands',
            'Historic monastery sites',
            'Scenic lakeside viewpoints',
        ],

        'experiences' => [
            'Enjoy guided hiking around the crater landscape',
            'Experience horseback riding with local guides',
            'Explore the lake and its surroundings by boat where available',
            'Discover local communities and traditional highland life',
        ],
    ],


    'addis-ababa' => [
        'name' => 'Addis Ababa',
        'category' => 'City & Culture',
        'description' => 'Experience the energy and character of Addis Ababa, Ethiopia’s vibrant capital and cultural heart. Visit the National Museum, explore the historic streets of Piazza, discover the city’s coffee culture and traditional cuisine, and enjoy panoramic views from the surrounding highlands.',
        'image' => 'addis_detail1.jpg',

        'video' => 'addis_ababa.mp4',
        'videos' => [
            'addis_ababa.mp4',
            'addis_ababa1.mp4',
        ],

        'gallery' => [
            'addis_detail2.jpg',
            'addis_detail3.jpg',
            'addis_detail4.jpg',
            'addis_detail5.jpg',
            'addis_detail6.jpg',
            'Addis-Lucy-museun.avif',
            'Meskel-Square-addis-ababa.avif',
            'Addis-Coffee-1.avif',
            'Cuisine-banner.avif',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'City Attractions & Museums',
                'description' => 'Explore Addis Ababa’s landmarks, museums and historic city spaces.',
                'images' => [
                    'addis_detail2.jpg',
                    'addis_detail3.jpg',
                    'addis_detail4.jpg',
                    'addis_detail5.jpg',
                    'addis_detail6.jpg',
                    'Addis-Lucy-museun.avif',
                    'Meskel-Square-addis-ababa.avif',
                ],
            ],
            'culture' => [
                'title' => 'Coffee, Food & City Culture',
                'description' => 'Experience the capital’s distinctive coffee culture and culinary traditions.',
                'images' => [
                    'Addis-Coffee-1.avif',
                    'Cuisine-banner.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Luxury Accommodation',
                'description' => 'Explore hotel rooms and accommodation options in Ethiopia’s capital.',
                'images' => [
                    'addis-executive-room-sheraton.avif',
                    'Two-Bedroom-Executive-Suite-Marriot-Addis-Ababa.avif',
                    'Addissiniahotel-double-room-balcony-addis.avif',
                    'wegoss-master-suite-2-addis.avif',
                ],
            ],
        ],

        'highlights' => [
            'National Museum of Ethiopia',
            'Holy Trinity Cathedral',
            'Addis Ababa Museum',
            'Mount Entoto viewpoints',
            'Historic Piazza district',
        ],

        'experiences' => [
            'Explore museums and Ethiopia’s national history',
            'Discover traditional coffee ceremonies',
            'Enjoy Ethiopian cuisine and local restaurants',
            'Explore markets, galleries and cultural neighborhoods',
        ],
    ],

        'fichee-chambalaalla' => [
        'name' => 'Fichee-Chambalaalla',
        'category' => 'Culture & Festivals',

        'description' => 'Discover Fichee-Chambalaalla, the Sidama New Year celebration and an extraordinary expression of Ethiopia’s cultural heritage. Experience the traditions, music, dancing, colorful cultural clothing, community gatherings and ceremonial practices that welcome the beginning of a new year among the Sidama people.',

        'image' => 'Fichee-Chambalaalla1.jpg',

        'gallery' => [
            'Fichee-Chambalaalla1.jpg',
            'Fichee-Chambalaalla2.jpg',
            'Fichee-Chambalaalla3.jpg',
            'Fichee-Chambalaalla4.jpg',
            'Fichee-Chambalaalla5.jpg',
            'Fichee-Chambalaalla6.jpg',
            'Fichee-Chambalaalla7.jpg',
            'Fichee-Chambalaalla8.jpg',
            'Fichee-Chambalaalla9.jpg',
            'Fichee-Chambalaalla10.jpg',
            'Fichee-Chambalaalla11.jpg',
            'Fichee-Chambalaalla12.jpg',
            'Fichee-Chambalaalla13.jpg',
        ],

        'gallery_categories' => [
            'culture' => [
                'title' => 'Sidama Culture & Fichee-Chambalaalla',
                'description' => 'Explore the cultural traditions, ceremonies, music, clothing and celebrations of the Sidama New Year.',
                'images' => [
                    'Fichee-Chambalaalla1.jpg',
                    'Fichee-Chambalaalla2.jpg',
                    'Fichee-Chambalaalla3.jpg',
                    'Fichee-Chambalaalla4.jpg',
                    'Fichee-Chambalaalla5.jpg',
                    'Fichee-Chambalaalla6.jpg',
                    'Fichee-Chambalaalla7.jpg',
                    'Fichee-Chambalaalla8.jpg',
                    'Fichee-Chambalaalla9.jpg',
                    'Fichee-Chambalaalla10.jpg',
                    'Fichee-Chambalaalla11.jpg',
                    'Fichee-Chambalaalla12.jpg',
                    'Fichee-Chambalaalla13.jpg',
                ],
            ],

            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Discover accommodation options for visitors exploring Sidama and attending Fichee-Chambalaalla.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Sidama New Year celebration',
            'Traditional Sidama music and dancing',
            'Colorful cultural clothing and ceremonies',
            'Traditional food and community gatherings',
            'Sidama cultural heritage and traditions',
        ],

        'experiences' => [
            'Discover the history and meaning of Fichee-Chambalaalla',
            'Experience traditional Sidama music and cultural performances',
            'Explore Sidama cuisine and traditional food',
            'Learn about Sidama customs and cultural heritage',
            'Experience the New Year celebration with local communities',
        ],
    ],


    'entoto' => [
        'name' => 'Mount Entoto',
        'category' => 'Nature & City Escape',
        'description' => 'Discover Mount Entoto, the historic highland overlooking Addis Ababa. Wander through fragrant eucalyptus forests, enjoy breathtaking panoramic views of the capital and explore Entoto Maryam Church and the former imperial palace associated with Emperor Menelik II. It is a beautiful escape into nature, history and fresh mountain air.',
        'image' => 'entoto1.jpg',
        'video' => 'entoto_ethiopia(720p).mp4',

        'gallery' => [
            'entoto2.jpg',
            'entoto3.jpg',
            'entoto_detail1.jpg',
            'entoto_detail2.jpg',
            'entoto_detail3.jpg',
            'entoto_detail4.jpg',
            'entoto_detail5.jpg',
            'entoto_detail6.jpg',
            'entoto_detail7.jpg',
            'entoto_detail8.jpg',
            'Addis-Mount-Entoto-2-1.avif',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Forests & Highland Landscapes',
                'description' => 'Enjoy the eucalyptus forests, highland scenery and panoramic views around Entoto.',
                'images' => [
                    'entoto2.jpg',
                    'entoto3.jpg',
                    'entoto_detail1.jpg',
                    'entoto_detail2.jpg',
                    'entoto_detail3.jpg',
                    'entoto_detail4.jpg',
                    'entoto_detail5.jpg',
                    'entoto_detail6.jpg',
                    'entoto_detail7.jpg',
                    'entoto_detail8.jpg',
                    'Addis-Mount-Entoto-2-1.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for visitors exploring Mount Entoto and Addis Ababa.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Entoto Maryam Church',
            'Former palace of Emperor Menelik II',
            'Entoto Natural Park',
            'Panoramic views over Addis Ababa',
            'Eucalyptus-covered highland landscapes',
        ],

        'experiences' => [
            'Walk through the highland forests',
            'Enjoy scenic viewpoints and photography',
            'Discover the historic church and imperial heritage',
            'Experience outdoor recreation and nature excursions',
        ],
    ],

    'lake-tana' => [
        'name' => 'Lake Tana',
        'category' => 'Nature & Heritage',
        'description' => 'Explore Lake Tana, Ethiopia’s largest lake and the source of the Blue Nile. Cruise across its tranquil waters, discover historic island monasteries with remarkable religious treasures and experience the rich birdlife, fishing traditions and natural beauty of the surrounding region.',
        'image' => 'laketana1.jpg',
        'video' => 'laketana_ethiopia(480p).mp4',

        'gallery' => [
            'laketana2.jpg',
            'laketana3.jpg',
            'lake-tana-bahir-dar-ethiopia.avif',
            'lake-tana-bahir-dar-ethiopia-2.avif',
            'monasteries-on-lake-tana-ethiopia-4.avif',
            'monasteries-on-lake-tana-ethiopia-6.avif',
            'monasteries-on-lake-tana-ethiopia-11.avif',
            'pelicans-on-lake-tana.avif',
            'pelicans-on-lake-tana-3-1.avif',
            'Hipp-Bahir-Dar-Gallery-1.avif',
            'Bahir-Dar-Gallery-2.avif',
            'Bahir-Dar-Gallery-3.avif',
            'Bahir-Dar-Gallery-5.avif',
            'Bahir-Dar-Gallery-6.avif',
            'blue-nile-falls-1.avif',
            'blue-nile-falls-3.avif',
            'blue-nile-falls-5.avif',
            'blue-nile-falls-9.avif',
            'blue-nile-falls-10.avif',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Lake Landscapes & Wildlife',
                'description' => 'Discover the lake, its birdlife and the natural beauty of the surrounding region.',
                'images' => [
                    'laketana2.jpg',
                    'laketana3.jpg',
                    'lake-tana-bahir-dar-ethiopia.avif',
                    'lake-tana-bahir-dar-ethiopia-2.avif',
                    'pelicans-on-lake-tana.avif',
                    'pelicans-on-lake-tana-3-1.avif',
                    'Hipp-Bahir-Dar-Gallery-1.avif',
                    'Bahir-Dar-Gallery-2.avif',
                    'Bahir-Dar-Gallery-3.avif',
                    'Bahir-Dar-Gallery-5.avif',
                    'Bahir-Dar-Gallery-6.avif',
                ],
            ],
            'attractions' => [
                'title' => 'Monasteries & Nearby Landmarks',
                'description' => 'Explore historic island monasteries and the wider Blue Nile region.',
                'images' => [
                    'monasteries-on-lake-tana-ethiopia-4.avif',
                    'monasteries-on-lake-tana-ethiopia-6.avif',
                    'monasteries-on-lake-tana-ethiopia-11.avif',
                    'blue-nile-falls-1.avif',
                    'blue-nile-falls-3.avif',
                    'blue-nile-falls-5.avif',
                    'blue-nile-falls-9.avif',
                    'blue-nile-falls-10.avif',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Lakeside Accommodation',
                'description' => 'Accommodation recommendations for exploring Lake Tana and the Bahir Dar area.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Lake Tana island monasteries',
            'Ura Kidane Mehret Monastery',
            'The Blue Nile outlet',
            'Historic lakeside settlements',
            'Lake Tana birdlife and wetlands',
        ],

        'experiences' => [
            'Take a guided boat excursion to selected islands',
            'Discover historic monasteries and religious art',
            'Enjoy birdwatching and nature photography',
            'Learn about local fishing and lakeside traditions',
        ],
    ],

    'bishoftu' => [
        'name' => 'Bishoftu',
        'category' => 'Nature & Relaxation',
        'description' => 'Escape to Bishoftu, a beautiful lakeside destination southeast of Addis Ababa, known for its chain of volcanic crater lakes. Enjoy peaceful waterfront scenery, lakeside resorts, birdwatching, boat excursions and relaxing views across the surrounding green landscapes.',
        'image' => 'bishoftu1.jpg',
        'video' => 'bishoftu_ethiopia(720p).mp4',

        'gallery' => [
            'bishoftu2.jpg',
            'bishoftu3.jpg',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Crater Lakes & Scenic Views',
                'description' => 'Discover Bishoftu’s volcanic lakes and peaceful natural surroundings.',
                'images' => [
                    'bishoftu2.jpg',
                    'bishoftu3.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Lakeside Resorts',
                'description' => 'Explore lakeside resorts and places to stay in Bishoftu.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Lake Hora',
            'Lake Babogaya',
            'Lake Kuriftu',
            'Lake Bishoftu',
            'Scenic volcanic crater lake viewpoints',
        ],

        'experiences' => [
            'Enjoy lakeside relaxation and resort experiences',
            'Take boat excursions where available',
            'Explore birdwatching locations',
            'Discover local restaurants and waterfront scenery',
        ],
    ],

    'sof-omar' => [
        'name' => 'Sof Omar Cave',
        'category' => 'Natural Wonders',
        'description' => 'Venture into the extraordinary underground world of Sof Omar, an extensive limestone cave system shaped by the Web River. Discover enormous chambers, dramatic natural pillars, winding passages and remarkable rock formations that make this one of Ethiopia’s most fascinating natural attractions.',
        'image' => 'sofumer_1.jpg',
        'video' => 'sofumar_ethiopia(480p).mp4',

        'gallery' => [
            'sofumer_1.jpg',
            'sofumer_2.jpg',
            'sofumer_3.jpg',
            'sofumer_4.jpg',
            'sofumer_6.jpg',
            'ofumer_5.jpg',
        ],

        'gallery_categories' => [
            'nature' => [
                'title' => 'Caves & Underground Landscapes',
                'description' => 'Explore the limestone chambers, rock formations and underground river scenery.',
                'images' => [
                    'sofumer_1.jpg',
                    'sofumer_2.jpg',
                    'sofumer_3.jpg',
                    'sofumer_4.jpg',
                    'sofumer_6.jpg',
                    'ofumer_5.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for visitors exploring Sof Omar.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Web River underground passages',
            'Large limestone chambers',
            'Natural rock pillars and formations',
            'The cave entrance landscape',
            'Historic and spiritual heritage of Sof Omar',
        ],

        'experiences' => [
            'Explore accessible cave sections with qualified local guides',
            'Discover the geology and underground river system',
            'Enjoy nature photography in suitable locations',
            'Learn about local traditions and the cave’s cultural importance',
        ],
    ],

    'abuna-yemata' => [
        'name' => 'Abuna Yemata Guh',
        'category' => 'Historic Heritage',
        'description' => 'Discover Abuna Yemata Guh, an extraordinary ancient rock-hewn church perched high within the dramatic cliffs of the Gheralta Mountains. Admire its remarkable location, centuries-old religious paintings and deep spiritual heritage. The challenging cliff approach makes this a destination for suitably prepared visitors with local guides.',
        'image' => 'abunayemata1.jpg',
        'video' => 'gheralta-ethiopia(1080p).mp4',

        'gallery' => [
            'abunayemata2.jpg',
            'abunayemata3.jpg',
            'Abuna-Yemata-2.avif',
            'Abuna-Yemata-9.avif',
            'Tigray-Gheralta-View.avif',
            'gheralta1.jpg',
            'gheralta2.jpg',
            'gheralta3.jpg',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'Rock-Hewn Churches & Heritage',
                'description' => 'Discover Abuna Yemata Guh and the historic church heritage of the Gheralta region.',
                'images' => [
                    'abunayemata2.jpg',
                    'abunayemata3.jpg',
                    'Abuna-Yemata-2.avif',
                    'Abuna-Yemata-9.avif',
                ],
            ],
            'nature' => [
                'title' => 'Gheralta Mountains & Landscapes',
                'description' => 'Explore the dramatic cliffs and mountain scenery surrounding the church.',
                'images' => [
                    'Tigray-Gheralta-View.avif',
                    'gheralta1.jpg',
                    'gheralta2.jpg',
                    'gheralta3.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Mountain Lodges',
                'description' => 'Explore lodge accommodation in the wider Gheralta area.',
                'images' => [
                    'Gheralta-Lodge-3.avif',
                    'Gheralta-Lodge-5-1.avif',
                    'Gheralta-Lodge-8.avif',
                    'Gheralta-Lodge-9.avif',
                    'Gheralta-Lodge-11-1.avif',
                    'Korkor-Lodge-2.avif',
                    'Korkor-Lodge-3.avif',
                    'Korkor-Lodge-5.avif',
                    'Korkor-Lodge.avif',
                    'Korkor-Lodge_tigray.avif',
                ],
            ],
        ],

        'highlights' => [
            'Abuna Yemata Guh rock-hewn church',
            'Gheralta Mountains cliffs',
            'Historic religious paintings',
            'Traditional Tigrayan church architecture',
            'Dramatic mountain viewpoints',
        ],

        'experiences' => [
            'Visit with an authorized local guide',
            'Discover the church’s religious history and paintings',
            'Enjoy the Gheralta mountain scenery',
            'Assess the demanding climbing route carefully before visiting',
        ],
    ],

    'debre-libanos' => [
        'name' => 'Debre Libanos',
        'category' => 'Spiritual Heritage',
        'description' => 'Visit Debre Libanos, one of Ethiopia’s most important historic Orthodox Christian monasteries, founded by the revered saint Tekle Haymanot. Explore its spiritual heritage and enjoy the dramatic surrounding highlands, nearby Jemma River Gorge and the famous Portuguese Bridge.',
        'image' => 'debrelib1.jpg',
        'video' => 'debrelibanos_ethiopia(720p).mp4',

        'gallery' => [
            'debrelib2.jpg',
            'debrelib3.jpg',
            'debrelibanos_detail1.jpg',
            'debrelibanos_detail2.jpg',
            'debrelibanos_detail3.jpg',
            'debrelibanos_detail4.jpg',
            'debrelibanos_detail5.jpg',
            'debrelibanos_detail6.jpg',
            'debrelibanos_detail7.jpg',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'Monastery & Historic Heritage',
                'description' => 'Discover the monastery and its religious and historical surroundings.',
                'images' => [
                    'debrelib2.jpg',
                    'debrelib3.jpg',
                    'debrelibanos_detail1.jpg',
                    'debrelibanos_detail2.jpg',
                    'debrelibanos_detail3.jpg',
                    'debrelibanos_detail4.jpg',
                    'debrelibanos_detail5.jpg',
                    'debrelibanos_detail6.jpg',
                    'debrelibanos_detail7.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for exploring Debre Libanos and the surrounding highlands.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Debre Libanos Monastery',
            'Church of Saint Tekle Haymanot',
            'Jemma River Gorge',
            'Portuguese Bridge',
            'Surrounding highland viewpoints',
        ],

        'experiences' => [
            'Discover the monastery’s spiritual and historical heritage',
            'Explore the surrounding highland scenery',
            'Visit the Portuguese Bridge with a local guide',
            'Enjoy nature walks and landscape photography',
        ],
    ],

    'tiya' => [
        'name' => 'Tiya',
        'category' => 'Archaeological Heritage',
        'description' => 'Journey into Ethiopia’s ancient archaeological heritage at Tiya, a UNESCO World Heritage Site known for its distinctive engraved standing stones. Discover the mysterious carved monuments, their cultural significance and the fascinating history of the communities that created this remarkable memorial landscape.',
        'image' => 'tiya_1.jpg',

        'gallery' => [
            'tiyaarcheological1.jpg',
            'tiyaarcheological2.jpg',
            'tiyaarcheological3.jpg',
            'tiyaarcheological3-2.jpg',
            'tiya_detail1.jpg',
            'tiya_detail2.jpg',
            'tiya_detail3.jpg',
            'tiya_detail4.jpg',
            'tiya_detail5.jpg',
            'tiya_detail6.jpg',
            'tiya_detail7.jpg',
        ],

        'gallery_categories' => [
            'attractions' => [
                'title' => 'Ancient Stones & Archaeological Heritage',
                'description' => 'Explore Tiya’s distinctive engraved monuments and archaeological landscape.',
                'images' => [
                    'tiyaarcheological1.jpg',
                    'tiyaarcheological2.jpg',
                    'tiyaarcheological3.jpg',
                    'tiyaarcheological3-2.jpg',
                    'tiya_detail1.jpg',
                    'tiya_detail2.jpg',
                    'tiya_detail3.jpg',
                    'tiya_detail4.jpg',
                    'tiya_detail5.jpg',
                    'tiya_detail6.jpg',
                    'tiya_detail7.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for visitors exploring Tiya and the surrounding area.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Tiya archaeological site',
            'Engraved standing stones',
            'Historic memorial monuments',
            'Distinctive carved stone symbols',
            'Surrounding cultural landscape',
        ],

        'experiences' => [
            'Explore the archaeological site respectfully',
            'Learn about the stone monuments with a local guide',
            'Discover Ethiopia’s ancient memorial traditions',
            'Enjoy cultural and historical photography',
        ],
    ],

    'konso' => [
        'name' => 'Konso',
        'category' => 'Cultural Landscape',
        'description' => 'Explore the remarkable cultural landscape of Konso, recognized for its terraced hillsides, fortified traditional settlements and generations of carefully maintained agricultural knowledge. Discover distinctive stone-walled villages, community traditions and the wooden waka sculptures that form part of the region’s cultural heritage.',
        'image' => 'konso1.jpg',
        'video' => 'konso_ethiopia(1080p).mp4',

        'gallery' => [
            'konso2.jpg',
            'konso3.jpg',
        ],

        'gallery_categories' => [
            'culture' => [
                'title' => 'Konso Culture & Traditional Villages',
                'description' => 'Discover the distinctive settlements, traditions and cultural landscape of Konso.',
                'images' => [
                    'konso2.jpg',
                    'konso3.jpg',
                ],
            ],
            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Accommodation recommendations for exploring the Konso Cultural Landscape.',
                'images' => [],
            ],
        ],

        'highlights' => [
            'Konso Cultural Landscape',
            'Traditional fortified settlements',
            'Terraced agricultural hillsides',
            'Stone-walled village architecture',
            'Wooden waka sculptures and cultural heritage',
        ],

        'experiences' => [
            'Explore traditional settlements with community guides',
            'Learn about the region’s terrace farming systems',
            'Discover local crafts and cultural traditions',
            'Experience community-led cultural visits respectfully',
        ],
    ],



    'gambella-national-park' => [
        'name' => 'Gambella National Park',
        'category' => 'Wildlife & Nature',

        'description' => 'Discover Gambella National Park in western Ethiopia, a remarkable wilderness of expansive grasslands, seasonal wetlands, rivers and rich wildlife. The park is especially known for the spectacular seasonal migration of white-eared kob and offers visitors an opportunity to experience one of Ethiopia’s most distinctive natural landscapes.',

        // Add the exact filename after uploading your main destination photograph.
        'image' => '',

        'gallery' => [],

        'gallery_categories' => [

            'wildlife' => [
                'title' => 'Wildlife & Animal Encounters',
                'description' => 'Discover the remarkable wildlife of Gambella, including white-eared kob and other species of the western Ethiopian wilderness.',
                'images' => [],
            ],

            'nature' => [
                'title' => 'Landscapes, Rivers & Wetlands',
                'description' => 'Explore the open grasslands, river systems, wetlands and natural scenery of Gambella National Park.',
                'images' => [],
            ],

            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Explore accommodation options for your visit to the Gambella region.',
                'images' => [],
            ],

        ],

        'highlights' => [
            'Seasonal migration of white-eared kob',
            'Rich wildlife and natural habitats',
            'Expansive grasslands and wetlands',
            'Rivers and distinctive western Ethiopian landscapes',
            'Birdwatching and nature exploration',
        ],

        'experiences' => [
            'Discover the wildlife of Gambella National Park',
            'Experience seasonal wildlife migration',
            'Explore the park’s rivers, grasslands and wetlands',
            'Enjoy birdwatching and nature photography',
            'Discover the natural heritage of western Ethiopia',
        ],
    ],


    'abijatta-shalla-national-park' => [
        'name' => 'Abijatta–Shalla Lakes National Park',
        'category' => 'Wildlife & Nature',

        'description' => 'Discover Abijatta–Shalla Lakes National Park in Ethiopia’s Great Rift Valley, within the Oromia Region. The park is known for its two contrasting lakes, remarkable birdlife, volcanic landscapes and open natural scenery. Experience the beauty of Lake Abijatta and the deep waters of Lake Shalla while exploring one of Ethiopia’s distinctive natural destinations.',

        'image' => 'Abijatta-Shalla-13.avif',

        'gallery' => [
            'Abijatta-Shalla-13.avif',
            'Abijatta-Shalla-8.avif',
        ],

        'gallery_categories' => [

            'nature' => [
                'title' => 'Lakes & Natural Landscapes',
                'description' => 'Discover the contrasting scenery, shores and landscapes of Lakes Abijatta and Shalla.',
                'images' => [
                    'Abijatta-Shalla-13.avif',
                    'Abijatta-Shalla-8.avif',
                ],
            ],

            'wildlife' => [
                'title' => 'Birdlife & Wildlife',
                'description' => 'Explore the park’s important bird habitats and natural ecosystems.',
                'images' => [],
            ],

            'accommodation' => [
                'title' => 'Hotels & Accommodation',
                'description' => 'Explore accommodation options around the Rift Valley lakes.',
                'images' => [],
            ],

        ],

        'highlights' => [
            'Lake Abijatta',
            'Lake Shalla',
            'Rift Valley volcanic landscapes',
            'Birdwatching and waterbird habitats',
            'Scenic natural viewpoints',
        ],

        'experiences' => [
            'Explore the landscapes around Lake Abijatta',
            'Discover the remarkable scenery of Lake Shalla',
            'Enjoy birdwatching and nature photography',
            'Experience the natural beauty of the Ethiopian Rift Valley',
        ],
    ],




];
