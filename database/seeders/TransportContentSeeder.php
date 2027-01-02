<?php

namespace Database\Seeders;

use App\Models\TrSetting;
use App\Models\TrStat;
use App\Models\TrService;
use App\Models\TrJourney;
use App\Models\TrCity;
use App\Models\TrFleet;
use App\Models\TrMobility;
use App\Models\TrPerk;
use App\Models\TrRelated;
use App\Models\TrFaq;
use Illuminate\Database\Seeder;

class TransportContentSeeder extends Seeder
{
    public function run(): void
    {
        $u = fn ($id, $w = 1000) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$w}&q=80";

        /* ---------------- settings ---------------- */
        TrSetting::updateOrCreate(['id' => 1], [
            'hero_chip' => 'Medical Travel Transport',
            'hero_title' => 'Safe rides for patients,',
            'hero_highlight' => 'from airport to hospital and home.',
            'hero_text' => 'Going abroad for treatment? We take care of every ride during your medical trip in India, Thailand, and Malaysia: airport pickup, daily hospital visits, wheelchair and stretcher support, and a gentle ride home after discharge.',
            'hero_image' => $u('photo-1449965408869-eaa3f722e40d', 1600),
            'hotline' => '+8801XXX-XXXXXX',
            'hotline_link' => 'tel:+8801XXXXXXXXX',
            'route_head' => 'Patient ride plan · Day 1',
            'route_items' => [
                ['icon' => 'plane', 'title' => 'Airport arrival', 'sub' => 'Wheelchair ready at the gate', 'time' => '10:30'],
                ['icon' => 'hotel', 'title' => 'Hotel near hospital', 'sub' => 'Rest & freshen up', 'time' => '11:30'],
                ['icon' => 'stetho', 'title' => 'Doctor consultation', 'sub' => 'Coordinator joins you', 'time' => '14:00'],
            ],
            'services_label' => 'Patient Transport Services',
            'services_title' => 'The right ride for every stage of your treatment',
            'journey_label' => 'Your Treatment Journey',
            'journey_title' => 'We drive you through every step of your medical trip',
            'cities_label' => 'Where We Drive',
            'cities_title' => 'Transport in top medical cities',
            'cities_sub' => 'Our drivers know the airports and partner hospitals in each city.',
            'perks_label' => 'Why Patients Trust Us',
            'perks_title' => 'Transport made for patients, not just passengers',
            'book_label' => 'Book Patient Transport',
            'book_title' => 'Tell us about the patient and the ride',
            'book_text' => "Share the treatment city, hospital, and the patient's condition. Our coordinator will confirm the right vehicle and a fixed fare.",
            'book_points' => [
                'Rides matched to hospital appointments',
                'Wheelchair & stretcher on request',
                'Driver details sent by WhatsApp',
                'Free change if appointment moves',
            ],
            'faq_label' => 'FAQ',
            'faq_title' => 'Questions about patient transport?',
            'faq_text' => "Can't find your answer? Our team is happy to help any time.",
            'related_label' => 'Plan the Whole Trip',
            'related_title' => 'Transport is one part of your medical journey',
            'cta_title' => 'Flying abroad for treatment soon?',
            'cta_text' => 'Send us your flight and hospital details. Your driver will be waiting at the gate.',
        ]);

        /* ---------------- stats ---------------- */
        $stats = [
            ['24/7', 'Patient pickup'],
            ['5+', 'Treatment cities'],
            ['3', 'Mobility options'],
            ['বাংলা', 'Speaking support'],
        ];
        foreach ($stats as $i => [$value, $label]) {
            TrStat::updateOrCreate(['value' => $value, 'label' => $label], ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- services ---------------- */
        $services = [
            ['airport', 'plane', 'Airport Pickup', 'Patient pickup from the airport', 'Our driver meets the patient at the arrival gate with a name board. If needed, we arrange a wheelchair from the aircraft door with the airline, so the patient never has to walk long distances after a tiring flight.', $u('photo-1436491865332-7a61a109cc05'), ['Wheelchair from aircraft door (on request)', 'Flight tracking, no extra wait charge', 'Help with luggage, SIM card & currency']],
            ['hospital', 'hospital', 'Hospital Visits', 'Hotel ↔ hospital, matched to your appointments', 'We get your doctor appointment, test, and therapy times from the hospital and plan every ride around them. Ideal for patients going daily for dialysis, chemotherapy, physiotherapy, or follow-ups.', $u('photo-1519494026892-80bbd2d6fd0d'), ['Rides timed with appointments', 'Driver knows OPD & emergency entrances', 'Waits during short visits and tests']],
            ['wheelchair', 'wheelchair', 'Wheelchair Support', 'Wheelchair & mobility support', 'Vans with a ramp or lift for patients who cannot walk easily, elderly patients, and patients recovering from joint or spine surgery. The patient stays in the wheelchair for the whole ride.', $u('photo-1580281657527-47e2d4e3c5a5'), ['Ramp / lift van', 'Secure wheelchair belts', 'Driver helps from door to door']],
            ['stretcher', 'cross', 'Stretcher & Ambulance', 'Non-emergency stretcher transfer', 'For bed-bound or post-surgery patients who need to lie down, with oxygen and a trained attendant. Also used for hospital-to-hospital transfers. For critical patients we arrange an air ambulance.', $u('photo-1587745416684-47953f16f02f'), ['Stretcher & oxygen on board', 'Nurse or paramedic on request', 'Hospital-to-hospital transfer']],
            ['escort', 'chat', 'Escort & Interpreter', 'Coordinator rides with you', 'On the first hospital visit, our Bangla-speaking coordinator travels with the patient, helps with registration and payment desks, and translates during the doctor consultation.', $u('photo-1584515933487-779824d29309'), ['Bangla-speaking coordinator', 'Help with hospital registration', 'Interpreter during consultation']],
            ['discharge', 'home', 'Discharge & Fly Home', 'Gentle ride home after treatment', 'After discharge, we take the patient from the hospital to the hotel or straight to the airport, driving gently and carefully. We also help with the fit-to-fly letter and airline wheelchair booking.', $u('photo-1530521954074-e64f6810b32d'), ['Hospital to airport drop', 'Fit-to-fly paperwork help', 'Airline wheelchair arranged']],
        ];
        foreach ($services as $i => [$slug, $icon, $tab, $title, $text, $img, $points]) {
            TrService::updateOrCreate(['slug' => $slug], compact('icon', 'tab', 'title', 'text', 'points') + ['image' => $img, 'is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- journey ---------------- */
        $journey = [
            ['plane', 'Arrive', 'Pickup at the airport, with wheelchair if needed.'],
            ['hotel', 'Stay near hospital', 'Drop at a hotel or guest house close to your hospital.'],
            ['stetho', 'Consult & tests', 'Rides to the first doctor visit and all tests.'],
            ['hospital', 'Treatment', 'Admission day, surgery, or daily therapy sessions.'],
            ['calendar', 'Follow-ups', 'Rides for review visits, dressings, and reports.'],
            ['home', 'Fly home', 'Discharge, airport drop, and airline assistance.'],
        ];
        foreach ($journey as $i => [$icon, $title, $text]) {
            TrJourney::updateOrCreate(['title' => $title], compact('icon', 'text') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- cities ---------------- */
        $cities = [
            ['Chennai', 'India', '🇮🇳', 'in', 'Chennai Airport (MAA)', ['Apollo Hospitals'], '/hospitals/india'],
            ['Delhi NCR', 'India', '🇮🇳', 'in', 'Delhi Airport (DEL)', ['Fortis Healthcare', 'Max Healthcare'], '/hospitals/india'],
            ['Kolkata', 'India', '🇮🇳', 'in', 'Kolkata Airport (CCU)', ['Partner hospitals'], '/hospitals/india'],
            ['Bangkok', 'Thailand', '🇹🇭', 'th', 'Suvarnabhumi (BKK)', ['Bumrungrad Hospital', 'Bangkok Hospital'], '/hospitals/thailand'],
            ['Kuala Lumpur', 'Malaysia', '🇲🇾', 'my', 'KLIA (KUL)', ['Prince Court Medical Centre', 'Gleneagles Kuala Lumpur'], '/hospitals/malaysia'],
        ];
        foreach ($cities as $i => [$city, $country, $flag, $code, $airport, $hospitals, $link]) {
            TrCity::updateOrCreate(['city' => $city], compact('country', 'flag', 'code', 'airport', 'hospitals', 'link') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- fleet ---------------- */
        $fleet = [
            ['sedan', 'Comfort Sedan', $u('photo-1494976388531-d1058494cdd8', 900), 'Patient + 2', '2 bags', 'Most booked', 'For patients who can walk. Reclining seat, smooth ride.', 'car'],
            ['suv', 'Family SUV', $u('photo-1519641471654-76ce0107ad1b', 900), 'Patient + 4', '4 bags', 'For families', 'When the patient travels with family and more luggage.', 'car'],
            ['van', 'Wheelchair Van', $u('photo-1570125909232-eb263c188f7e', 900), 'Patient + 3', 'Ramp / lift', 'Wheelchair', 'Patient stays in the wheelchair. Ramp or lift access.', 'wheelchair'],
            ['ambulance', 'Patient Ambulance', $u('photo-1612538498456-e861df91d4d0', 900), 'Patient + 1', 'Stretcher', 'Non-emergency', 'Stretcher, oxygen, and trained attendant on board.', 'cross'],
        ];
        foreach ($fleet as $i => [$slug, $name, $img, $seats, $bags, $tag, $extra, $icon]) {
            TrFleet::updateOrCreate(['slug' => $slug], compact('name', 'seats', 'bags', 'tag', 'extra', 'icon') + ['image' => $img, 'is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- mobility ---------------- */
        $mobility = [
            ['walk', 'Can walk', 'Normal car', 'users', 'sedan'],
            ['wheelchair', 'Wheelchair', 'Ramp van', 'wheelchair', 'van'],
            ['stretcher', 'Needs stretcher', 'Ambulance', 'cross', 'ambulance'],
        ];
        foreach ($mobility as $i => [$slug, $label, $hint, $icon, $vehicle]) {
            TrMobility::updateOrCreate(['slug' => $slug], compact('label', 'hint', 'icon', 'vehicle') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- perks ---------------- */
        $perks = [
            ['shield', 'Patient-aware drivers', 'First-aid trained drivers who drive gently, especially after surgery.'],
            ['calendar', 'Synced with appointments', 'We plan rides around your doctor, test, and therapy times.'],
            ['chat', 'Bangla-speaking support', 'A coordinator who speaks your language, on the phone and on site.'],
            ['wheelchair', 'Wheelchair & stretcher ready', "The right vehicle for the patient's condition, every time."],
            ['wallet', 'Fixed prices', 'Know the fare before you travel. No meter, no surprises.'],
            ['phone', '24/7 emergency line', 'Call or WhatsApp us any time during your treatment stay.'],
        ];
        foreach ($perks as $i => [$icon, $title, $text]) {
            TrPerk::updateOrCreate(['title' => $title], compact('icon', 'text') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- related ---------------- */
        $related = [
            ['plane', 'Air Ticket', 'Patient-friendly flights', '/services/air-ticket'],
            ['shield', 'Medical Visa', 'Invitation letter & file', '/services/medical-visa-assistance'],
            ['hotel', 'Accommodation', 'Stay near the hospital', '/services/medical-accommodation'],
            ['cross', 'Air Ambulance', 'For critical patients', '/services/air-ambulance-service'],
        ];
        foreach ($related as $i => [$icon, $title, $text, $link]) {
            TrRelated::updateOrCreate(['title' => $title], compact('icon', 'text', 'link') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- faqs ---------------- */
        $faqs = [
            ['Can you pick up a patient who cannot walk?', 'Yes. Tell us the patient\'s condition when booking. We send a wheelchair van or a stretcher ambulance, and we can request a wheelchair from the airline at the aircraft door.'],
            ['Do your drivers know the hospitals?', 'Yes. Our drivers regularly take patients to our partner hospitals, so they know the OPD, emergency, and international patient entrances.'],
            ['What if my appointment time changes?', 'Just message our coordinator. We keep in touch with the hospital and change the pickup time for you. There is no charge for normal schedule changes.'],
            ['Can a nurse travel with the patient?', 'Yes. For patients who need care on the way, we can arrange a nurse or paramedic in the ambulance. Please mention it in your booking notes.'],
            ['How do I pay?', 'You get a fixed price before you confirm. You can pay in advance or pay locally. For a full treatment stay we can make one simple package price.'],
        ];
        foreach ($faqs as $i => [$question, $answer]) {
            TrFaq::updateOrCreate(['question' => $question], compact('answer') + ['is_active' => true, 'sort_order' => $i]);
        }
    }
}
