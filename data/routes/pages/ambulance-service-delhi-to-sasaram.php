<?php
/**
 * Level 2 district page: /ambulance-service-delhi-to-sasaram/  (Rohtas district, HQ Sasaram)
 * Named Sasaram, as on the existing /ambulance/bihar/sasaram-to-delhi-ambulance/ page; "rohtas" redirects here.
 * Facts: distances from bihar.php / bihar-measured.php (OSRM, Dec 2026). Narayan Medical College (Jamuhar) is
 * private. Varanasi–Kolkata expressway under construction, not open.
 */
return [
    'slug'      => 'ambulance-service-delhi-to-sasaram',
    'type'      => 'district',
    'state'     => 'bihar',
    'place'     => 'rohtas',
    'parents'   => ['ambulance-service-delhi-to-bihar'],
    'aliases'   => ['ambulance-service-delhi-to-rohtas'],
    'status'    => 'published',
    'published_on' => '2026-12-27',  // set by tools/routes/publish-due.php
    'index'     => true,
    'updated'   => '2026-12-21',

    'keyword'   => 'ambulance service from Delhi to Sasaram',
    'secondary' => ['Delhi to Sasaram ambulance', 'Delhi to Dehri on Sone ambulance', 'Delhi to Rohtas ambulance', 'dead body ambulance Delhi to Sasaram'],
    'title'     => 'Ambulance Service Delhi to Sasaram | Call ' . PHONE_NUMBER,
    'meta'      => 'Delhi to Sasaram ambulance for Rohtas district on NH-19, also Dehri-on-Sone and Bikramganj: patient transfer, ICU and dead body ambulances. Call ' . PHONE_NUMBER . '.',
    'h1'        => 'Ambulance Service from Delhi to Sasaram (Rohtas)',
    'crumb'     => 'Delhi to Sasaram',
    'dest_name' => 'Sasaram',

    'hero' => [
        'eyebrow' => 'Delhi NCR to Sasaram, Dehri and Rohtas district',
        'lead'    => 'Sasaram stands on NH-19, the Grand Trunk Road, about {km:rohtas} from AIIMS New Delhi. Plan for {hrs:rohtas} with a patient on board. We arrange ambulances from any Delhi NCR hospital or home to Sasaram, Dehri-on-Sone, Bikramganj and the villages of Rohtas.',
        'body'    => 'Send the hospital name, the address in Rohtas and a line on how the patient is to {phone}, by call or WhatsApp. Partner operators run the ambulances, and nothing leaves until you have agreed the vehicle, crew and fare.',
        'img'     => '/assets/img/routes/delhi-to-sasaram-route-map.webp',
        'img_w'   => 1000, 'img_h' => 825, 'map' => true,
        'alt'     => 'Route map of the road from Delhi to Sasaram in Rohtas district through Prayagraj and Varanasi',
        'chips'   => ['{km:rohtas} from AIIMS Delhi', 'Plan for {hrs:rohtas}', 'Sasaram, Dehri, Bikramganj', 'ICU and ventilator', 'Dead body ambulance'],
        'wa'      => 'Hi, I need an ambulance from Delhi to Sasaram (Rohtas)',
    ],
    'map' => ['road' => 'NH-19', 'via' => 'via Prayagraj, Varanasi, Mohania'],

    'schema' => [
        'area'   => [['City', 'Delhi'], ['City', 'Sasaram'], ['AdministrativeArea', 'Rohtas district']],
        'offers' => ['Patient transfer ambulance from Delhi to Sasaram', 'ICU ambulance from Delhi to Sasaram', 'Ventilator ambulance from Delhi to Sasaram', 'Dead body ambulance from Delhi to Sasaram'],
    ],

    'blocks' => [
        [
            'type' => 'route', 'id' => 'route', 'place' => 'rohtas',
            'eyebrow' => 'Route and distance',
            'h2' => 'Delhi to Sasaram by road',
            'facts_title' => 'Delhi to Sasaram at a glance',
            'facts' => [
                ['Distance', '{km:rohtas} from AIIMS New Delhi to Sasaram'],
                ['Plan for', '{hrs:rohtas} with a patient on board (estimate)'],
                ['Route', 'Delhi–Meerut and Ganga Expressways to Prayagraj, then NH-19 (Grand Trunk Road)'],
                ['Enters Bihar', 'At Karmnasa, then through Kaimur past Mohania'],
                ['Next on NH-19', 'Dehri-on-Sone and the Sone bridge, towards Aurangabad and Gaya'],
            ],
            'paras' => [
                'Sasaram is a straight run on the Grand Trunk Road. The ambulance takes the Ganga Expressway from Meerut to Prayagraj, joins NH-19 past Varanasi, crosses into Bihar at Karmnasa and passes Mohania before reaching Sasaram. Dehri-on-Sone, the district\'s other large town, is a little further along the same highway, just before NH-19 crosses the Sone.',
                'Bikramganj, the third subdivision, lies north of Sasaram towards Ara, so the ambulance leaves the highway at Sasaram for it.',
            ],
        ],
        [
            'type' => 'towns', 'id' => 'towns', 'place' => 'rohtas',
            'eyebrow' => 'Within Rohtas district',
            'h2' => 'Sasaram, Dehri-on-Sone, Bikramganj and the plateau',
            'intro' => 'Rohtas has three subdivisions: Sasaram, Dehri and Bikramganj. For a village address the desk asks for the block and the nearest market or school, so the crew does not lose time on the last few kilometres.',
            'paras' => [
                'Dehri-on-Sone is about {townhq:rohtas:Dehri-on-Sone} from Sasaram along NH-19, and Bikramganj about {townhq:rohtas:Bikramganj} to the north.',
                'The south of the district climbs onto the Rohtas plateau, in blocks such as Rohtas and Nauhatta, where roads are narrow and services sparse. For these villages the desk asks the operator to confirm the last stretch before departure.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'hospitals',
            'eyebrow' => 'Drop-off in Rohtas',
            'h2' => 'Hospitals for patients going to Sasaram',
            'paras' => [
                'The district hospital is the Sadar Hospital in Sasaram, and Narayan Medical College & Hospital at Jamuhar is a private teaching hospital in the district. For other specialist care, families in Rohtas use Varanasi, Patna or Gaya, all reachable from Sasaram by road.',
            ],
            'list' => [
                'Sadar Hospital, Sasaram (district hospital)',
                'Narayan Medical College & Hospital, Jamuhar (private)',
                'IMS-BHU (Sir Sunderlal Hospital), Varanasi: about {care:rohtas:ims-bhu} from Sasaram',
                'ANMMCH, Gaya: about {care:rohtas:anmmch} from Sasaram',
                'AIIMS Patna: about {care:rohtas:aiims-patna} from Sasaram',
            ],
            'note' => 'Named for orientation; none of these hospitals is our partner. Please arrange the admission directly before the transfer.',
        ],
        [
            'type' => 'prose', 'id' => 'plan',
            'eyebrow' => 'Before you travel',
            'h2' => 'Planning the journey to Sasaram',
            'subs' => [
                ['h3' => 'Timing', 'paras' => [
                    'At {hrs:rohtas}, an ambulance that leaves Delhi in the evening usually reaches Sasaram late the next morning. For a plateau village, the desk may suggest leaving earlier so the last stretch is driven in daylight.',
                ]],
                ['h3' => 'On the Grand Trunk Road', 'paras' => [
                    'NH-19 carries heavy truck traffic, and the stretch around Varanasi and the Karmnasa border can be slow at night. Work on the Varanasi–Kolkata expressway, which is being built through Rohtas, sometimes brings diversions near the highway. The driver keeps you updated on the phone.',
                ]],
                ['h3' => 'By air', 'paras' => [
                    'There is no airport in Rohtas. Varanasi airport is about {air:rohtas:vns} from Sasaram and Gaya airport about {air:rohtas:gay}; for a critical patient, an air ambulance to either with a road ambulance for the last stretch is the alternative.',
                ]],
            ],
        ],
        [
            'type' => 'types-compact', 'id' => 'types',
            'eyebrow' => 'Ambulance options',
            'h2' => 'Which ambulance suits the trip to Sasaram',
            'paras' => [
                'The Sasaram run is mostly highway, so the ride is steadier than on village roads, but it is still a full night and morning on the road. A patient who needed oxygen in the ward will need it for the whole trip, so the desk plans cylinders for {hrs:rohtas}, not just for the distance. A ventilator ambulance is arranged only once the treating doctor has cleared the patient for road travel.',
            ],
        ],
        [
            'type' => 'prose', 'id' => 'mortuary',
            'eyebrow' => 'Dead body ambulance',
            'h2' => 'Bringing a body home to Rohtas',
            'paras' => [
                'Allow about {hrs:rohtas} for the body to reach Sasaram in a freezer-box ambulance. Tell the desk whether the family wants to go to the house or straight to the cremation ground, and whether anyone else will join the journey on the way.',
                'For the documents to keep with the body, see the [[ambulance-service-delhi-to-bihar#mortuary|checklist on the Delhi to Bihar page]].',
            ],
        ],
        [
            'type' => 'enquiry', 'id' => 'enquiry',
            'eyebrow' => 'Enquiry',
            'h2' => 'Send a Delhi to Sasaram ambulance enquiry',
            'dest_default' => 'Sasaram (Rohtas)',
        ],
        [
            'type' => 'faq', 'id' => 'faq',
            'eyebrow' => 'Questions',
            'h2' => 'Delhi to Sasaram ambulance: questions families ask',
            'items' => [
                ['How far is Sasaram from Delhi by road?',
                 'About {km:rohtas} from AIIMS New Delhi on the Ganga Expressway and NH-19. From Medanta in Gurugram it is about {pick:rohtas:medanta}, and from Anand Vihar about {pick:rohtas:anand-vihar}.'],
                ['What travel time should we expect?',
                 'Roughly {hrs:rohtas} with a patient on board and short stops. Expect more in the fog season, or if the patient needs to rest on the way.'],
                ['Can the ambulance go to Dehri-on-Sone?',
                 'Yes. Dehri-on-Sone is about {town:rohtas:Dehri-on-Sone} from AIIMS New Delhi, a little beyond Sasaram on the same highway.'],
                ['Which is closer for treatment from Sasaram, Varanasi or Patna?',
                 'By road, IMS-BHU in Varanasi is about {care:rohtas:ims-bhu} from Sasaram and AIIMS Patna about {care:rohtas:aiims-patna}. The choice usually depends on where the patient is already being treated.'],
                ['Do you arrange ambulances from Sasaram to Delhi as well?',
                 'Yes; see the [[/ambulance/bihar/sasaram-to-delhi-ambulance/|Sasaram to Delhi ambulance]] page.'],
            ],
        ],
        [
            'type' => 'links', 'id' => 'related',
            'eyebrow' => 'Related pages',
            'h2' => 'More ambulance routes and services',
            'items' => [
                ['ambulance-service-delhi-to-bihar', 'Delhi to Bihar ambulance: all 38 districts'],
                ['/ambulance/bihar/rohtas/', 'Ambulance service in Rohtas district'],
                ['/ambulance/bihar/sasaram-to-delhi-ambulance/', 'Sasaram to Delhi ambulance'],
                ['ambulance-service-delhi-to-kaimur', 'Delhi to Kaimur (Bhabua) ambulance'],
                ['ambulance-service-delhi-to-aurangabad-bihar', 'Delhi to Aurangabad (Bihar) ambulance'],
                ['ambulance-service-delhi-to-ara', 'Delhi to Ara (Bhojpur) ambulance'],
            ],
        ],
    ],

    'cta' => [
        'h2'   => 'Bringing a patient home to Rohtas?',
        'text' => 'Call when the discharge date is set; the desk plans the ambulance, the crew and a departure time that suits the last stretch.',
    ],
];
