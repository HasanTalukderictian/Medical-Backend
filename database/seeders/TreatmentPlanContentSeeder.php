<?php

namespace Database\Seeders;

use App\Models\TpCountry;
use App\Models\TpDepartment;
use App\Models\TpDoctor;
use App\Models\TpHospital;
use App\Models\TpSetting;
use Illuminate\Database\Seeder;

/**
 * PlanTreatment page er shob content (treatmentPlanData.js theke).
 * slug diye updateOrCreate — tai bar bar run korleo duplicate hobe na.
 */
class TreatmentPlanContentSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------------- SETTINGS (page text) ---------------- */
        TpSetting::updateOrCreate(['id' => 1], [
            'hero_eyebrow'       => 'Free treatment planning',
            'hero_title'         => 'Plan your treatment',
            'hero_highlight'     => 'in 4 easy steps',
            'hero_text'          => 'Choose your treatment, country, hospital and doctor. See an estimated cost instantly, then send us a query and our medical team will prepare a free, personalised plan for you.',
            'hero_points'        => ['No fees for planning', 'Reply within 24 hours', '12+ partner hospitals'],
            'contact_phone'      => '+8801XXX-XXXXXX',
            'contact_phone_link' => 'tel:+8801XXXXXXXXX',
            'contact_whatsapp'   => 'https://wa.me/8801XXXXXXXXX',
            'notice_title'       => 'This is an estimated cost only',
            'notice_text'        => "The final cost can go up or down depending on the patient's condition, the treatment needed, and the hospital. The hospital confirms the exact cost after reviewing the reports.",
            'trust'              => [
                ['icon' => 'shield', 'title' => 'Trusted hospitals', 'text' => 'Only verified partner hospitals'],
                ['icon' => 'clock',  'title' => 'Fast reply',        'text' => 'Free plan within 24 hours'],
                ['icon' => 'users',  'title' => 'Personal support',  'text' => 'One coordinator from start to end'],
                ['icon' => 'plane',  'title' => 'Travel handled',    'text' => 'Visa, tickets, hotel & pickup'],
            ],
        ]);

        /* ---------------- DEPARTMENTS ---------------- */
        $departments = [
            ['cardiology', 'Cardiology', 'Heart care', 'heart', ['Angioplasty', 'Bypass surgery', 'Valve replacement', 'Pacemaker'], 400000, 1500000],
            ['orthopedics', 'Orthopedics', 'Bone & joint', 'bone', ['Knee replacement', 'Hip replacement', 'Spine surgery'], 350000, 1100000],
            ['neurosciences', 'Neurosciences', 'Brain & spine', 'brain', ['Brain tumor surgery', 'Spine surgery', 'Stroke care'], 450000, 1800000],
            ['oncology', 'Oncology', 'Cancer care', 'ribbon', ['Chemotherapy', 'Surgical oncology', 'Radiation therapy'], 500000, 2000000],
            ['liver-transplant', 'Liver & Transplant', 'Liver & GI', 'stomach', ['Liver transplant', 'Robotic GI surgery', 'HPB surgery'], 1800000, 4000000],
            ['nephrology', 'Nephrology & Urology', 'Kidney care', 'kidney', ['Dialysis', 'Kidney transplant', 'Kidney stone surgery'], 300000, 2500000],
            ['gastroenterology', 'Gastroenterology', 'Stomach & digestion', 'stomach', ['Endoscopy', 'Gallbladder surgery', 'GI cancer care'], 250000, 1200000],
            ['fertility', 'Fertility & IVF', 'IVF & reproduction', 'baby', ['IVF', 'IUI', 'ICSI', 'Fertility assessment'], 250000, 900000],
            ['eye-care', 'Eye Care', 'Ophthalmology', 'eye', ['Cataract surgery', 'LASIK', 'Retina surgery'], 80000, 500000],
            ['ent', 'ENT', 'Ear, nose & throat', 'ear', ['Cochlear implant', 'Sinus surgery', 'Tonsillectomy'], 120000, 900000],
        ];
        foreach ($departments as $i => $d) {
            TpDepartment::updateOrCreate(['slug' => $d[0]], [
                'name' => $d[1], 'sub' => $d[2], 'icon' => $d[3], 'examples' => $d[4],
                'cost_min' => $d[5], 'cost_max' => $d[6], 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        /* ---------------- COUNTRIES ---------------- */
        $countries = [
            ['india', 'India', 'in', '🇮🇳', 'Most popular for Bangladeshi patients', '1–3 hrs flight', 'in 3–7 days', 1],
            ['thailand', 'Thailand', 'th', '🇹🇭', 'Advanced hospitals, easy visa', '2–3 hrs flight', 'on arrival', 1.7],
            ['malaysia', 'Malaysia', 'my', '🇲🇾', 'Modern care, English speaking', '3–4 hrs flight', 'in 3–5 days', 1.6],
            ['singapore', 'Singapore', 'sg', '🇸🇬', 'World-class, premium care', '3–4 hrs flight', 'in 3–5 days', 2.6],
        ];
        foreach ($countries as $i => $c) {
            TpCountry::updateOrCreate(['slug' => $c[0]], [
                'name' => $c[1], 'code' => $c[2], 'flag' => $c[3], 'note' => $c[4],
                'flight' => $c[5], 'visa' => $c[6], 'factor' => $c[7], 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        /* ---------------- HOSPITALS ---------------- */
        $hospitals = [
            ['max-delhi', 'Max Healthcare', 'New Delhi', 'india', ['cardiology', 'oncology', 'nephrology'], 4.8, 500, 1.1],
            ['medanta-gurgaon', 'Medanta – The Medicity', 'Gurugram', 'india', ['cardiology', 'neurosciences', 'liver-transplant', 'nephrology', 'oncology'], 4.8, 1250, 1.15],
            ['fortis-gurgaon', 'Fortis Memorial Research Institute', 'Gurugram', 'india', ['cardiology', 'neurosciences', 'orthopedics', 'oncology'], 4.7, 1000, 1.08],
            ['apollo-chennai', 'Apollo Hospitals', 'Chennai', 'india', ['cardiology', 'oncology', 'liver-transplant', 'nephrology', 'gastroenterology'], 4.8, 1000, 1.1],
            ['sims-chennai', 'SIMS Hospital Chennai', 'Chennai', 'india', ['cardiology', 'orthopedics', 'oncology'], 4.7, 300, 1.0],
            ['kauvery-chennai', 'Kauvery Hospital', 'Chennai', 'india', ['cardiology', 'orthopedics', 'neurosciences', 'liver-transplant', 'gastroenterology'], 4.6, 400, 0.95],
            ['aravind-madurai', 'Aravind Eye Hospital', 'Madurai', 'india', ['eye-care'], 4.9, 600, 0.9],
            ['manipal-bangalore', 'Manipal Hospital', 'Bengaluru', 'india', ['cardiology', 'orthopedics', 'nephrology', 'fertility', 'ent'], 4.7, 650, 1.02],
            ['bumrungrad-bangkok', 'Bumrungrad International Hospital', 'Bangkok', 'thailand', ['cardiology', 'oncology', 'orthopedics', 'fertility', 'gastroenterology'], 4.8, 580, 1.05],
            ['bangkok-hospital', 'Bangkok Hospital', 'Bangkok', 'thailand', ['cardiology', 'neurosciences', 'oncology', 'orthopedics'], 4.7, 650, 1.0],
            ['prince-court-kl', 'Prince Court Medical Centre', 'Kuala Lumpur', 'malaysia', ['cardiology', 'orthopedics', 'fertility', 'nephrology'], 4.7, 300, 1.05],
            ['gleneagles-kl', 'Gleneagles Kuala Lumpur', 'Kuala Lumpur', 'malaysia', ['cardiology', 'oncology', 'neurosciences', 'gastroenterology'], 4.6, 330, 1.0],
            ['mount-elizabeth-sg', 'Mount Elizabeth Hospital', 'Singapore', 'singapore', ['cardiology', 'oncology', 'neurosciences', 'orthopedics', 'liver-transplant'], 4.9, 345, 1.1],
        ];
        foreach ($hospitals as $i => $h) {
            TpHospital::updateOrCreate(['slug' => $h[0]], [
                'name' => $h[1], 'city' => $h[2], 'country_slug' => $h[3], 'depts' => $h[4],
                'rating' => $h[5], 'beds' => $h[6], 'factor' => $h[7], 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        /* ---------------- DOCTORS ---------------- */
        // [slug, name, title, hospital_slug, dept_slug, experience, languages, fee]
        $doctors = [
            ['max-balbir-singh', 'Dr. Balbir Singh', 'Group Chairman – Cardiac Sciences & Chief of Interventional Cardiology', 'max-delhi', 'cardiology', 35, ['English', 'Hindi'], 3500],
            ['max-viveka-kumar', 'Dr. Viveka Kumar', 'Chairman – Cardiology (Interventional, Electrophysiology, Pacemaker)', 'max-delhi', 'cardiology', 30, ['English', 'Hindi'], 3200],
            ['max-sameer-shrivastava', 'Dr. Sameer Shrivastava', 'Chairman – Non Invasive Cardiology', 'max-delhi', 'cardiology', 32, ['English', 'Hindi'], 3000],
            ['max-rajeev-rathi', 'Dr. Rajeev Rathi', 'Principal Director & Head – Transradial Interventional Programme', 'max-delhi', 'cardiology', 28, ['English', 'Hindi'], 3000],
            ['max-roopa-salwan', 'Dr. Roopa Salwan', 'Principal Director – Myocardial Infarction Program & Sr. Consultant', 'max-delhi', 'cardiology', 29, ['English', 'Hindi'], 3000],
            ['max-sunil-kumar-agarwal', 'Dr. Sunil Kumar Agarwal', 'Senior Director – Interventional Cardiology', 'max-delhi', 'cardiology', 26, ['English', 'Hindi'], 2800],
            ['max-vijay-kumar-chopra', 'Dr. Vijay Kumar Chopra', 'Senior Director – Cardiac Sciences, Interventional Cardiology', 'max-delhi', 'cardiology', 34, ['English', 'Hindi'], 3000],
            ['max-ganesh-kumar-mani', 'Dr. Ganesh Kumar Mani', 'Chairman – Cardiac Surgery (CTVS)', 'max-delhi', 'cardiology', 36, ['English', 'Hindi'], 3500],
            ['max-onco-1', 'Dr. Harit Chaturvedi', 'Chairman – Max Institute of Cancer Care (Surgical Oncology)', 'max-delhi', 'oncology', 33, ['English', 'Hindi'], 3200],
            ['max-neph-1', 'Dr. Anant Kumar', 'Chairman – Urology, Renal Transplant & Robotics', 'max-delhi', 'nephrology', 34, ['English', 'Hindi'], 3000],

            ['medanta-naresh-trehan', 'Dr. Naresh Trehan', 'Chairman & Managing Director – Cardiac Surgery (CTVS)', 'medanta-gurgaon', 'cardiology', 45, ['English', 'Hindi'], 4000],
            ['medanta-as-soin', 'Dr. A. S. Soin', 'Chairman – Institute of Liver Transplantation & Regenerative Medicine', 'medanta-gurgaon', 'liver-transplant', 38, ['English', 'Hindi'], 4000],
            ['medanta-neuro-1', 'Dr. V. S. Mehta', 'Chairman – Neurosciences (Neurosurgery)', 'medanta-gurgaon', 'neurosciences', 40, ['English', 'Hindi'], 3500],
            ['medanta-neph-1', 'Dr. Dinesh Khullar', 'Chairman – Nephrology & Kidney Transplant Medicine', 'medanta-gurgaon', 'nephrology', 32, ['English', 'Hindi'], 3000],
            ['medanta-onco-1', 'Dr. Tejinder Kataria', 'Chairperson – Radiation Oncology', 'medanta-gurgaon', 'oncology', 35, ['English', 'Hindi'], 3200],

            ['fortis-cardio-1', 'Dr. Sanjay Mittal', 'Director – Clinical & Preventive Cardiology', 'fortis-gurgaon', 'cardiology', 30, ['English', 'Hindi'], 3000],
            ['fortis-neuro-1', 'Dr. Sandeep Vaishya', 'Executive Director – Neurosurgery (Brain & Spine)', 'fortis-gurgaon', 'neurosciences', 32, ['English', 'Hindi'], 3200],
            ['fortis-ortho-1', 'Dr. Raju Vaishya', 'Senior Consultant – Orthopedics & Joint Replacement', 'fortis-gurgaon', 'orthopedics', 34, ['English', 'Hindi'], 3000],
            ['fortis-onco-1', 'Dr. Niranjan Naik', 'Director – Surgical Oncology', 'fortis-gurgaon', 'oncology', 30, ['English', 'Hindi'], 3000],

            ['apollo-cardio-1', 'Dr. Sai Satish', 'Senior Interventional Cardiologist', 'apollo-chennai', 'cardiology', 25, ['English', 'Tamil', 'Hindi'], 2800],
            ['apollo-onco-1', 'Dr. P. Guhan', 'Senior Consultant – Surgical Oncology', 'apollo-chennai', 'oncology', 24, ['English', 'Tamil'], 2800],
            ['apollo-liver-1', 'Dr. Anand Ramamurthy', 'Lead Consultant – Liver Transplant & HPB Surgery', 'apollo-chennai', 'liver-transplant', 22, ['English', 'Tamil'], 3200],
            ['apollo-neph-1', 'Dr. Georgi Abraham', 'Senior Consultant – Nephrology', 'apollo-chennai', 'nephrology', 36, ['English', 'Tamil'], 2800],
            ['apollo-gastro-1', 'Dr. Jayanthi Venkataraman', 'Senior Consultant – Gastroenterology & Hepatology', 'apollo-chennai', 'gastroenterology', 34, ['English', 'Tamil'], 2600],

            ['sims-k-jai-shankar', 'Dr. K. Jai Shankar', 'Senior Director & Senior Consultant Cardiologist', 'sims-chennai', 'cardiology', 30, ['English', 'Tamil', 'Hindi'], 2500],
            ['sims-ts-srinath', 'Dr. T S Srinath', 'Director & Senior Consultant – Cardiology (DNB Cardiology)', 'sims-chennai', 'cardiology', 24, ['English', 'Tamil'], 2200],
            ['sims-pramod-kumar-jaiswal', 'Dr. Pramod Kumar Jaiswal', 'Senior Consultant – Cardiology (D.M. Cardiology)', 'sims-chennai', 'cardiology', 32, ['English', 'Hindi', 'Tamil'], 2400],
            ['sims-k-jayanthi', 'Dr. K Jayanthi', 'Senior Consultant – Cardiology (DNB Cardiology)', 'sims-chennai', 'cardiology', 22, ['English', 'Tamil'], 2200],
            ['sims-anne-joji-antony', 'Dr. Anne Joji Antony', 'Consultant – Cardiology (DNB Cardiology, Fellowship 2D Echo)', 'sims-chennai', 'cardiology', 14, ['English', 'Tamil'], 2000],
            ['sims-kalaivanan-kanniyan', 'Dr. Kalaivanan Kanniyan', 'Senior Consultant – Orthopedics (M.S. Ortho, FIAA Germany)', 'sims-chennai', 'orthopedics', 20, ['English', 'Tamil'], 2200],
            ['sims-p-suryanarayan', 'Dr. P Suryanarayan', 'Joint Director & Senior Consultant – Orthopedics (MS Ortho)', 'sims-chennai', 'orthopedics', 26, ['English', 'Tamil'], 2400],
            ['sims-saravanan-periasamy', 'Dr. Saravanan Periasamy', 'Director & Senior Consultant – Surgical Oncology (MCh)', 'sims-chennai', 'oncology', 22, ['English', 'Tamil'], 2500],

            ['kauvery-aravindan-selvaraj', 'Dr. Aravindan Selvaraj', 'Chief Orthopaedic Surgeon (M.S. Ortho, FRCS Ortho UK & Ireland)', 'kauvery-chennai', 'orthopedics', 24, ['English', 'Tamil'], 2300],
            ['kauvery-ranganathan-jothi', 'Prof. Ranganathan Jothi', 'Chief Brain & Spine Surgeon; Director of Neurosciences (MCh Neuro)', 'kauvery-chennai', 'neurosciences', 30, ['English', 'Tamil'], 2800],
            ['kauvery-suresh-kumar', 'Dr. K. P. Suresh Kumar', 'Chief Cardiologist (D.M. Cardiology, FACC, FESC, FSCAI)', 'kauvery-chennai', 'cardiology', 28, ['English', 'Tamil'], 2500],
            ['kauvery-swaminathan-sambandam', 'Dr. Swaminathan Sambandam', 'Director – Liver & Multi-organ Transplant, Robotic GI HPB Surgery', 'kauvery-chennai', 'liver-transplant', 26, ['English', 'Tamil'], 3000],
            ['kauvery-gastro-1', 'Dr. R. Ravi', 'Senior Consultant – Medical Gastroenterology', 'kauvery-chennai', 'gastroenterology', 23, ['English', 'Tamil'], 2200],

            ['aravind-eye-1', 'Dr. R. Kim', 'Chief Medical Officer – Retina & Vitreous Services', 'aravind-madurai', 'eye-care', 30, ['English', 'Tamil'], 1500],
            ['aravind-eye-2', 'Dr. Haripriya Aravind', 'Senior Consultant – Cataract & IOL Services', 'aravind-madurai', 'eye-care', 22, ['English', 'Tamil'], 1500],

            ['manipal-cardio-1', 'Dr. Ranjan Shetty', 'HOD & Consultant – Interventional Cardiology', 'manipal-bangalore', 'cardiology', 26, ['English', 'Hindi', 'Kannada'], 2600],
            ['manipal-ortho-1', 'Dr. Sharan S. Patil', 'Senior Consultant – Orthopedics & Spine Surgery', 'manipal-bangalore', 'orthopedics', 28, ['English', 'Hindi', 'Kannada'], 2600],
            ['manipal-neph-1', 'Dr. Ravishankar', 'Consultant – Nephrology & Kidney Transplant', 'manipal-bangalore', 'nephrology', 22, ['English', 'Kannada'], 2400],
            ['manipal-fertility-1', 'Dr. Sulochana Gunasheela', 'Senior Consultant – Fertility & IVF', 'manipal-bangalore', 'fertility', 25, ['English', 'Kannada'], 2400],
            ['manipal-ent-1', 'Dr. Satish Nair', 'HOD & Consultant – ENT, Head & Neck Surgery', 'manipal-bangalore', 'ent', 24, ['English', 'Kannada'], 2200],

            ['bumrungrad-cardio-1', 'Dr. Somchai (Senior Cardiologist)', 'Senior Consultant – Interventional Cardiology', 'bumrungrad-bangkok', 'cardiology', 25, ['English', 'Thai'], 4500],
            ['bumrungrad-onco-1', 'Dr. Pichai (Senior Oncologist)', 'Senior Consultant – Medical Oncology', 'bumrungrad-bangkok', 'oncology', 23, ['English', 'Thai'], 4500],
            ['bumrungrad-ortho-1', 'Dr. Anan (Senior Orthopedic Surgeon)', 'Senior Consultant – Joint Replacement & Sports Injury', 'bumrungrad-bangkok', 'orthopedics', 22, ['English', 'Thai'], 4200],
            ['bumrungrad-fertility-1', 'Dr. Nualphan (Fertility Specialist)', 'Senior Consultant – Fertility & IVF', 'bumrungrad-bangkok', 'fertility', 20, ['English', 'Thai'], 4000],

            ['bangkok-cardio-1', 'Dr. Chatree (Senior Cardiologist)', 'Senior Consultant – Cardiology', 'bangkok-hospital', 'cardiology', 24, ['English', 'Thai'], 4300],
            ['bangkok-neuro-1', 'Dr. Kamol (Neurosurgeon)', 'Senior Consultant – Neurosurgery (Brain & Spine)', 'bangkok-hospital', 'neurosciences', 26, ['English', 'Thai'], 4500],

            ['prince-cardio-1', 'Dr. Azman (Consultant Cardiologist)', 'Consultant – Interventional Cardiology', 'prince-court-kl', 'cardiology', 23, ['English', 'Malay'], 4000],
            ['prince-ortho-1', 'Dr. Faizal (Orthopedic Surgeon)', 'Consultant – Orthopedics & Joint Replacement', 'prince-court-kl', 'orthopedics', 21, ['English', 'Malay'], 3800],

            ['gleneagles-onco-1', 'Dr. Lim (Consultant Oncologist)', 'Consultant – Clinical Oncology', 'gleneagles-kl', 'oncology', 24, ['English', 'Malay', 'Mandarin'], 4000],
            ['gleneagles-neuro-1', 'Dr. Tan (Neurosurgeon)', 'Consultant – Neurosurgery', 'gleneagles-kl', 'neurosciences', 22, ['English', 'Malay', 'Mandarin'], 4200],

            ['mtelizabeth-cardio-1', 'Dr. Lee (Senior Cardiologist)', 'Senior Consultant – Interventional Cardiology', 'mount-elizabeth-sg', 'cardiology', 28, ['English', 'Mandarin'], 7000],
            ['mtelizabeth-onco-1', 'Dr. Wong (Senior Oncologist)', 'Senior Consultant – Medical Oncology', 'mount-elizabeth-sg', 'oncology', 26, ['English', 'Mandarin'], 7000],
        ];
        foreach ($doctors as $i => $x) {
            TpDoctor::updateOrCreate(['slug' => $x[0]], [
                'name' => $x[1], 'title' => $x[2], 'hospital_slug' => $x[3], 'dept_slug' => $x[4],
                'experience' => $x[5], 'languages' => $x[6], 'fee' => $x[7], 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        $this->command->info('Treatment Plan content seed kora holo (settings + ' . count($departments) . ' dept, ' . count($countries) . ' country, ' . count($hospitals) . ' hospital, ' . count($doctors) . ' doctor).');
    }
}
