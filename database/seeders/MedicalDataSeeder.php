<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Condition;
use App\Models\Procedure;
use Illuminate\Database\Seeder;

class MedicalDataSeeder extends Seeder
{
    public function run(): void
    {
        Condition::truncate();
        Procedure::truncate();
        Article::truncate();

        $conditions = [
            [
                'id' => 'varicose-veins',
                'title' => 'Varicose Veins',
                'description' => 'Understanding when visible veins are cosmetic — and when they require treatment.',
                'image' => '/assets/images/varicose_veins_1789708103749.jpg',
                'icon_type' => 'veins',
                'overview' => 'Varicose veins occur when one-way valves in leg veins weaken or fail, causing blood to pool and veins to enlarge, twist, and become symptomatic.',
                'symptoms' => [
                    'Heavy, aching, or tired legs especially after prolonged standing',
                    'Visible twisted or bulging cords along the thigh or calf',
                    'Swelling around ankles and lower leg skin discoloration',
                    'Restless legs, burning, or muscle cramping at night',
                ],
                'treatments' => [
                    'Endovenous Laser Ablation (EVLA/EVLT)',
                    'Radiofrequency Ablation (RFA)',
                    'Ultrasound-guided Foam Sclerotherapy',
                    'Medical compression stockings & conservative management',
                ],
            ],
            [
                'id' => 'peripheral-arterial-disease',
                'title' => 'Peripheral Arterial Disease',
                'description' => 'Diagnosis and treatment of reduced blood flow to the limbs.',
                'image' => '/assets/images/arterial_disease_1789708126190.jpg',
                'icon_type' => 'pad',
                'overview' => 'PAD is a common circulatory condition where narrowed arteries reduce blood flow to your extremities, most notably your legs and feet.',
                'symptoms' => [
                    'Painful cramping in hips, thighs, or calves when walking or climbing stairs (claudication)',
                    'Leg numbness, coldness in lower leg or foot compared to the other side',
                    'Sores or ulcers on toes, feet, or legs that heal slowly or not at all',
                    'Change in color of legs and diminished pulse in feet',
                ],
                'treatments' => [
                    'Catheter-based Angioplasty & Drug-Eluting Stents',
                    'Atherectomy (plaque debulking)',
                    'Peripheral Arterial Bypass Grafting',
                    'Supervised exercise therapy & medical optimization',
                ],
            ],
            [
                'id' => 'aneurysms',
                'title' => 'Aneurysms',
                'description' => 'Assessment and management of potentially serious arterial abnormalities.',
                'image' => '/assets/images/aneurysm_artery_1789708142240.jpg',
                'icon_type' => 'aneurysm',
                'overview' => 'An aneurysm is an abnormal localized ballooning or bulging in the wall of a blood vessel, commonly the abdominal aorta (AAA) or peripheral arteries.',
                'symptoms' => [
                    'Often asymptomatic until enlarged ("silent killer")',
                    'Deep, constant pain in the abdomen or lower back',
                    'A pulsating sensation near the navel',
                    'Sudden severe pain requiring urgent emergency evaluation if rupturing',
                ],
                'treatments' => [
                    'Endovascular Aneurysm Repair (EVAR/TEVAR)',
                    'Complex Fenestrated & Branched Stent Grafts',
                    'Open Surgical Aneurysm Repair with synthetic graft',
                    'Close duplex ultrasound surveillance protocols',
                ],
            ],
            [
                'id' => 'venous-lymphatic-disorders',
                'title' => 'Venous & Lymphatic Disorders',
                'description' => 'Care for a wide range of venous and lymphatic conditions.',
                'image' => '/assets/images/lymphatic_disorder_1789708157989.jpg',
                'icon_type' => 'lymphatic',
                'overview' => 'Chronic venous insufficiency, Deep Vein Thrombosis (DVT), and Lymphedema impede fluid drainage, causing progressive swelling, skin changes, and ulceration.',
                'symptoms' => [
                    'Persistent swelling of one or both legs (lymphedema)',
                    'Stasis dermatitis, brown pigmentation, or eczema around ankles',
                    'Venous stasis leg ulcers that resist standard wound care',
                    'Sudden painful leg swelling and warmth (indicative of acute DVT)',
                ],
                'treatments' => [
                    'Deep Vein Thrombosis Catheter-Directed Thrombolysis',
                    'Venous Stenting for May-Thurner Syndrome & Iliac Compression',
                    'Complex Wound Care & Unna Boot Therapy',
                    'Complex Decongestive Therapy (CDT) & Lymphatic drainage',
                ],
            ],
        ];

        foreach ($conditions as $c) {
            Condition::create($c);
        }

        $procedures = [
            [
                'id' => 'evlt',
                'title' => 'Endovenous Laser Treatment (EVLT)',
                'category' => 'Venous Intervention',
                'description' => 'Minimally invasive thermal ablation that seals diseased vein branches using targeted laser fiber energy under ultrasound guidance.',
                'icon_type' => 'evlt',
                'recovery_time' => 'Immediate walking; return to desk work next day',
                'procedure_time' => '45 - 60 minutes',
                'anesthesia' => 'Local tumescent anesthesia (no general anesthesia required)',
                'benefits' => [
                    'No surgical cuts, stitches, or noticeable scarring',
                    'Over 98% initial success rate with long-term occlusion',
                    'Walk out of clinic on the same day within 2 hours',
                    'Relief from leg heaviness, fatigue, and cosmetic distress',
                ],
            ],
            [
                'id' => 'vein-surgery',
                'title' => 'Varicose Vein Surgery',
                'category' => 'Surgical & Micro-Techniques',
                'description' => 'Ambulatory phlebectomy and selective ligation for tortuous superficial clusters that cannot be navigated by laser fibers.',
                'icon_type' => 'vein-surgery',
                'recovery_time' => '1 - 3 days',
                'procedure_time' => '60 - 90 minutes',
                'anesthesia' => 'Local or regional twilight sedation',
                'benefits' => [
                    'Direct physical removal of bulbous surface veins',
                    'Micro-punctures of 1-2mm requiring zero stitches',
                    'Excellent aesthetic and functional results',
                    'Permanently eliminates symptomatic surface tributaries',
                ],
            ],
            [
                'id' => 'angioplasty-stenting',
                'title' => 'Angioplasty & Stenting',
                'category' => 'Arterial Endovascular',
                'description' => 'Restoration of arterial lumen diameter using balloon dilation and flexible scaffold stents via pinhole groin puncture.',
                'icon_type' => 'angioplasty',
                'recovery_time' => '24 - 48 hours hospital observation',
                'procedure_time' => '60 - 120 minutes',
                'anesthesia' => 'Local anesthesia with mild intravenous sedation',
                'benefits' => [
                    'Promptly restores vital pulsatile blood flow to ischemic foot/toes',
                    'Resolves severe walking pain and promotes wound healing',
                    'Avoids major open surgical incisions and prolonged downtime',
                    'Crucial limb-salvage intervention for diabetic vascular complications',
                ],
            ],
            [
                'id' => 'aneurysm-treatment',
                'title' => 'Aneurysm Treatment',
                'category' => 'Aortic & Peripheral',
                'description' => 'Endovascular Aneurysm Repair (EVAR) re-lines the weakened aorta from the inside with an impermeable bifurcated stent-graft.',
                'icon_type' => 'aneurysm',
                'recovery_time' => '2 - 3 days hospital stay',
                'procedure_time' => '90 - 150 minutes',
                'anesthesia' => 'General or regional spinal anesthesia',
                'benefits' => [
                    'Dramatically lower perioperative mortality compared to open surgery',
                    'No extensive abdominal or chest incisions',
                    'Prevents catastrophic aneurysm expansion and rupture',
                    'Short intensive care duration and rapid convalescence',
                ],
            ],
            [
                'id' => 'embolisation',
                'title' => 'Embolisation Procedures',
                'category' => 'Interventional Vascular',
                'description' => 'Targeted super-selective occlusion of abnormal vascular malformations, uterine fibroid vessels, pelvic congestion, or active bleeds using microcoils and particles.',
                'icon_type' => 'embolisation',
                'recovery_time' => 'Same-day or overnight stay',
                'procedure_time' => '45 - 90 minutes',
                'anesthesia' => 'Local anesthesia with conscious sedation',
                'benefits' => [
                    'Targeted micro-catheter navigation under high-definition fluoroscopy',
                    'Treats pelvic venous insufficiency and chronic pelvic pain',
                    'Zero loss of healthy tissue structure',
                    'Non-surgical alternative to organ resection',
                ],
            ],
            [
                'id' => 'bypass-surgery',
                'title' => 'Peripheral Bypass Surgery',
                'category' => 'Reconstructive Surgery',
                'description' => 'Surgical rerouting of blood flow around extensive, calcified, or long-segment arterial blockages using the patient\'s own vein or prosthetic conduit.',
                'icon_type' => 'bypass',
                'recovery_time' => '5 - 7 days hospital stay; 4 - 6 weeks full recovery',
                'procedure_time' => '2 - 4 hours',
                'anesthesia' => 'General or regional anesthesia',
                'benefits' => [
                    'Provides high-volume durable flow for multi-level severe occlusions',
                    'Gold standard limb salvage option when endovascular stenting is not feasible',
                    'Protects against amputation in severe critical limb-threatening ischemia',
                    'High long-term patency when utilizing autologous saphenous vein',
                ],
            ],
        ];

        foreach ($procedures as $p) {
            Procedure::create($p);
        }

        $articles = [
            [
                'id' => 'article-1',
                'title' => 'Do all varicose veins need treatment?',
                'date' => 'Aug 12, 2025',
                'category' => 'For Patients',
                'read_time' => '4 min read',
                'thumbnail' => '/assets/images/varicose_veins_1789708103749.jpg',
                'summary' => 'A clear guide on distinguishing purely aesthetic spider veins from chronic venous hypertension that warrants medical attention.',
                'content' => [
                    'Many patients wonder if visible spider veins or early varicose veins require medical intervention. While mild spider veins are often cosmetic, bulging veins accompanied by achiness, swelling, or skin discoloration represent venous insufficiency.',
                    'When left untreated over years, chronic venous reflux can lead to stasis dermatitis, hyperpigmentation around the gaiter area of the ankle, and non-healing venous ulcers.',
                    'A simple, painless venous Doppler ultrasound in our clinic provides an exact map of valve competence, allowing us to recommend whether conservative compression therapy or modern walk-in, walk-out laser treatment is best for you.',
                ],
            ],
            [
                'id' => 'article-2',
                'title' => 'Understanding Aneurysms: Risks, Screening & EVAR',
                'date' => 'Jul 28, 2025',
                'category' => 'For Patients',
                'read_time' => '6 min read',
                'thumbnail' => '/assets/images/aneurysm_artery_1789708142240.jpg',
                'summary' => 'Why aortic aneurysms are known as silent risks, who should get screened, and how minimally invasive stent-grafts protect life.',
                'content' => [
                    'An abdominal aortic aneurysm (AAA) is a localized enlargement of the lower portion of the aorta. Because it often causes no noticeable symptoms until rupture, screening is essential for individuals over 60 with a history of smoking or family history of aneurysms.',
                    'Early detection through ultrasound enables planned, elective endovascular repair (EVAR) with excellent outcomes, avoiding emergency complications entirely.',
                    'During EVAR, a fabric-covered stent graft is deployed through a tiny femoral puncture, effectively shielding the fragile aortic wall from blood pressure.',
                ],
            ],
            [
                'id' => 'article-3',
                'title' => 'Advances in Endovascular Therapy for Diabetic Feet',
                'date' => 'Jul 10, 2025',
                'category' => 'For Patients',
                'read_time' => '5 min read',
                'thumbnail' => '/assets/images/arterial_disease_1789708126190.jpg',
                'summary' => 'How modern catheter techniques and drug-coated balloons prevent amputations and restore walking freedom.',
                'content' => [
                    'Diabetic patients are particularly vulnerable to peripheral arterial disease, frequently affecting the small arteries below the knee. When blood flow is restricted, minor blisters can rapidly turn into non-healing diabetic ulcers.',
                    'Through ultra-low profile micro-catheters and retrograde pedal access, we can now open intricate tibial and pedal vessels that were previously considered untreatable.',
                    'Restoring pulsatile flow to the angiosome of the ulcer accelerates tissue granulation, eradicates infection, and achieves high rates of limb preservation.',
                ],
            ],
            [
                'id' => 'article-4',
                'title' => 'Deep Vein Thrombosis: When is Catheter Thrombolysis Indicated?',
                'date' => 'Jun 22, 2025',
                'category' => 'For Medical Professionals',
                'read_time' => '7 min read',
                'thumbnail' => '/assets/images/lymphatic_disorder_1789708157989.jpg',
                'summary' => 'Clinical indications, imaging criteria, and timing guidelines for pharmaco-mechanical catheter-directed thrombolysis in iliofemoral DVT.',
                'content' => [
                    'While standard anticoagulation prevents thrombus propagation, extensive iliofemoral DVT carries a high incidence of debilitating Post-Thrombotic Syndrome (PTS).',
                    'Early catheter-directed pharmacomechanical thrombolysis within the first 14 days actively clears clot burden, restores valve preservation, and addresses underlying anatomical compressions such as May-Thurner syndrome with dedicated venous stents.',
                ],
            ],
            [
                'id' => 'article-5',
                'title' => 'EVLT vs. Radiofrequency vs. Glue: Comparative Modalities',
                'date' => 'May 18, 2025',
                'category' => 'For Medical Professionals',
                'read_time' => '8 min read',
                'thumbnail' => '/assets/images/varicose_veins_1789708103749.jpg',
                'summary' => 'A deep dive into thermal vs. non-thermal non-tumescent (NTNT) technologies in the modern management of great saphenous incompetence.',
                'content' => [
                    'Modern venous guidelines now overwhelmingly favor endovenous thermal ablation over high ligation and stripping. With 1470nm radial laser fibers and controlled radiofrequency generators, patient comfort and long-term vein closure exceed 95% at 5-year follow-up.',
                ],
            ],
            [
                'id' => 'article-6',
                'title' => 'Video Guide: What to Expect During a Vascular Doppler Scan',
                'date' => 'Apr 04, 2025',
                'category' => 'Videos',
                'read_time' => '6 min watch',
                'thumbnail' => '/assets/images/surgeon_operating_1789708059508.jpg',
                'summary' => 'Dr. Arun Kumar walks patients through the painless ultrasound examination of leg arteries and veins.',
                'content' => [
                    'In this step-by-step video, Dr. Arun Kumar demonstrates how non-invasive duplex ultrasound assesses vessel diameter, valve reflux, and flow velocities, serving as the cornerstone for personalized treatment planning.',
                ],
            ],
        ];

        foreach ($articles as $a) {
            Article::create($a);
        }
    }
}
