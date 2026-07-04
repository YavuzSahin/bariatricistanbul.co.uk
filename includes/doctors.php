<?php
declare(strict_types=1);

/**
 * Doctor profiles — static data source.
 *
 * IMPORTANT — these are PRIVATE, link-less pages:
 *   • No navigation, footer, sitemap or in-page link should point here.
 *   • Each page renders with <meta name="robots" content="noindex, nofollow">.
 *   • Surnames are intentionally abbreviated ("Dr. Mehmet Y.") — never store or
 *     render a full surname here.
 *   • Slugs are also abbreviated so the URL does not leak a full name.
 *
 * Reached via:  /team/<slug>  →  pages/doctor.php?slug=<slug>
 *   e.g.  https://www.bariatricistanbul.co.uk/team/mehmet-y
 *
 * ───────────────────────────────────────────────────────────────────────────
 * HOW TO ADD A DOCTOR
 * Copy the template block below, paste it inside the return [...] array, and
 * fill in the real (abbreviated) details. The array key MUST equal the 'slug'.
 *
 *   'slug'        (string)   URL segment, lowercase a–z 0–9 and dashes only.
 *                            Keep it abbreviated, e.g. 'mehmet-y'.
 *   'name'        (string)   Display name, surname abbreviated: 'Dr. Mehmet Y.'
 *   'initials'    (string)   Avatar fallback when no photo, e.g. 'MY'.
 *   'title'       (string)   Role line, e.g. 'Consultant Bariatric Surgeon'.
 *   'experience'  (int)      Years of experience (0 hides the badge).
 *   'photo'       (?string)  CDN_URL.'/assets/img/team/<slug>.webp' or null.
 *   'specialties' (string[]) Chips, e.g. ['Gastric Sleeve','Gastric Bypass'].
 *   'languages'   (string[]) e.g. ['English','Turkish'].
 *   'credentials' (string[]) Bullet list of qualifications / memberships.
 *   'bio'         (string[]) One string per paragraph.
 *   'certificates'(array[])  Slider items, each ['title'=>'<text>','icon'=>'fa-...',
 *                            'accent'=>'red|green|amber|dark|gray']. icon & accent are
 *                            optional (auto-rotated by position). Empty [] hides the slider.
 *   'publications'(array[])  Optional. Each ['title'=>'','source'=>'','year'=>].
 *                            Empty/omitted hides the "Selected publications" block.
 *
 * Any list field may be [] and 'photo' may be null — the page degrades safely.
 * ───────────────────────────────────────────────────────────────────────────
 *
 * TEMPLATE (copy me):
 *
 *   'slug-here' => [
 *       'slug'        => 'slug-here',
 *       'name'        => 'Dr. Firstname X.',
 *       'initials'    => 'FX',
 *       'title'       => '',
 *       'experience'  => 0,
 *       'photo'       => null, // CDN_URL . '/assets/img/team/slug-here.webp'
 *       'specialties' => [],
 *       'languages'   => [],
 *       'credentials' => [],
 *       'bio'         => [
 *           '',
 *       ],
 *       'certificates' => [
 *           // ['title' => 'Board Certification', 'icon' => 'fa-award', 'accent' => 'red'],
 *       ],
 *   ],
 */

/**
 * @return array<string, array<string, mixed>> keyed by slug
 */
function doctors(): array {
    return [

        // ── SAMPLE — replace with a real, abbreviated profile ──────────────
        'dr-atilla' => [
            'slug'        => 'dr-atilla',
            'name'        => 'Dr. Atilla',
            'initials'    => 'AA',
            'title'       => 'General Surgeon — Bariatric & Obesity Specialist',
            'experience'  => 30,
            'photo'       => CDN_URL . '/assets/img/team/dr-atilla.webp',
            'specialties' => ['Gastric Sleeve', 'Gastric Bypass', 'Metabolic Surgery', 'Obesity Surgery'],
            'languages'   => ['Turkish', 'English'],
            'credentials' => [
                'MD, Ankara University Faculty of Medicine (1987)',
                'Specialist in General Surgery — Ankara Numune Training & Research Hospital (1994)',
                '30+ years in general and bariatric surgery',
                '6 years with Bariatric Istanbul',
            ],
            'bio' => [
                'Dr. Atilla qualified in medicine at Ankara University Faculty of Medicine in 1987, then completed his surgical training at Ankara Numune Training and Research Hospital, becoming a Specialist in General Surgery in 1994.',
                'He has specialised in obesity (bariatric) surgery, with extensive experience in weight-loss procedures such as sleeve gastrectomy.',
                'After many years at Adana Numune Hospital, he now practises at his private clinic in Adana and has worked with Bariatric Istanbul for the past six years.',
            ],
            'certificates' => [
                ['title' => 'Board Certification — General Surgery', 'icon' => 'fa-award'],
                ['title' => 'IFSO Membership',                       'icon' => 'fa-id-badge'],
                ['title' => 'Bariatric Surgery Fellowship',          'icon' => 'fa-graduation-cap'],
                ['title' => 'Advanced Laparoscopy',                  'icon' => 'fa-microscope'],
                ['title' => 'JCI Accreditation',                     'icon' => 'fa-shield-check'],
            ],
        ],

        // ── Second doctor ─────────────────────────────────────────────────
        'dr-hakan' => [
            'slug'        => 'dr-hakan',
            'name'        => 'Dr. Hakan',
            'initials'    => 'HU',
            'title'       => 'Associate Professor — Gastroenterological Surgeon',
            'experience'  => 18,
            'photo'       => CDN_URL . '/assets/img/team/dr-hakan.webp',
            'specialties' => ['Gastroenterological Surgery', 'General Surgery', 'GI Cancer Surgery', 'Laparoscopic Surgery'],
            'languages'   => ['Turkish', 'English'],
            'credentials' => [
                'Associate Professor (Doçent), Interuniversity Council of Türkiye (2022)',
                'MD, Kocaeli University Faculty of Medicine (2006)',
                'Subspecialty in Gastroenterological Surgery — Ankara Yüksek İhtisas Training & Research Hospital (2013–2015)',
                'Member, Society of Gastroenterological Surgery (since 2014)',
                'Member, Istanbul Society of Gastroenterological Surgery (since 2016)',
                '2 years with Bariatric Istanbul',
            ],
            'bio' => [
                'Dr. Hakan is one of Türkiye\'s leading gastroenterological surgeons, practising in Kartal, Istanbul. In March 2022 he was awarded the title of Associate Professor by the Interuniversity Council of Türkiye, with deep expertise in gastroenterological surgery.',
                'He began his medical education at Kocaeli University Faculty of Medicine, graduating in 2006, and completed his residency in General Surgery. His 2012 thesis investigated the NBS1 (Nibrin) gene polymorphism in women with sporadic breast cancer in the Turkish population, supervised by Prof. Dr. Zafer Utkan.',
                'Dr. Hakan began his academic career as a Research Assistant at Kocaeli University Faculty of Medicine (2007–2012), then completed a subspecialty fellowship in Gastroenterological Surgery at Ankara Yüksek İhtisas Training and Research Hospital (2013–2015). He subsequently served at Istanbul Haydarpaşa Numune Training and Research Hospital (2015–2019) and Kartal Dr. Lütfi Kırdar City Hospital (2019) as a specialist in general and gastroenterological surgery.',
                'His scientific work has been published in numerous national and international journals. He also holds a strong command of English, scoring 78.75 in the 2017 YÖKDİL examination.',
            ],
            'publications' => [
                ['title' => 'A Case Report of Liver and Pancreatic Echinococcal Cysts', 'source' => 'Nigerian Journal of Clinical Practice', 'year' => 2022],
                ['title' => 'Gastrointestinal Stromal Tumours of the Small Intestine', 'source' => 'Journal of the College of Physicians and Surgeons Pakistan', 'year' => 2021],
                ['title' => 'Gastrointestinal Stromal Tumors of the Stomach: A 10-Year Experience of a Single Center', 'source' => 'Nigerian Journal of Clinical Practice', 'year' => 2021],
                ['title' => 'Primary Extra-GISTs of the Abdomen', 'source' => 'Northern Clinics of Istanbul', 'year' => 2021],
                ['title' => 'Analysis of Colonoscopic Diagnosis in Terms of Age, Gender and Symptoms', 'source' => 'Southern Clinics of Istanbul Eurasia', 'year' => 2021],
            ],
            'certificates' => [
                ['title' => 'Associate Professorship (Doçentlik)',      'icon' => 'fa-user-graduate'],
                ['title' => 'Gastroenterological Surgery Subspecialty', 'icon' => 'fa-stethoscope'],
                ['title' => 'Specialist in General Surgery',            'icon' => 'fa-certificate'],
                ['title' => 'Society of Gastroenterological Surgery',   'icon' => 'fa-users'],
                ['title' => 'YÖKDİL English Proficiency',               'icon' => 'fa-language'],
            ],
        ],

        // ── Third doctor ──────────────────────────────────────────────────
        'dr-ulvi' => [
            'slug'        => 'dr-ulvi',
            'name'        => 'Dr. Ulvi',
            'initials'    => 'Uİ',
            'title'       => 'General Surgeon — Obesity & Metabolic Surgery',
            'experience'  => 10, // General Surgery specialist since 2016
            'photo'       => CDN_URL . '/assets/img/team/dr-ulvi.webp',
            'specialties' => ['Obesity & Metabolic Surgery', 'Bariatric Surgery', 'General Surgery', 'Laparoscopic Surgery'],
            'languages'   => ['Turkish', 'English'],
            'credentials' => [
                'MD, Istanbul University, Istanbul Faculty of Medicine (2004–2010)',
                'Specialist in General Surgery — Ankara Dışkapı Yıldırım Beyazıt Training & Research Hospital (2011–2016)',
                'Member, Istanbul Medical Chamber',
                'Member, Turkish Surgical Association',
                'Member, Turkish Society of Colon and Rectal Surgery',
                'Member, Turkish Hepatobiliary Surgery Association',
                '1 year with Bariatric Istanbul',
            ],
            'bio' => [
                'Dr. Ulvi is a General Surgery specialist focusing on obesity and metabolic (bariatric) surgery. He graduated from Istanbul University, Istanbul Faculty of Medicine (2004–2010) and completed his General Surgery residency at Ankara Dışkapı Yıldırım Beyazıt Training and Research Hospital (2011–2016).',
                'He has practised at Ankara Dışkapı Yıldırım Beyazıt Training and Research Hospital and several private hospitals in Istanbul, where he continues to operate today. He holds advanced laparoscopic and bariatric surgery training and is a member of the Istanbul Medical Chamber and the Turkish Surgical, Colorectal Surgery and Hepatobiliary Surgery associations.',
            ],
            'certificates' => [
                ['title' => 'Advanced Laparoscopic Surgery Certificate', 'icon' => 'fa-microscope'],
                ['title' => 'Bariatric Surgery Training Programme',      'icon' => 'fa-graduation-cap'],
                ['title' => 'Advanced Life Support (ALS) Certificate',   'icon' => 'fa-heartbeat'],
            ],
        ],

        // ── Fourth doctor ─────────────────────────────────────────────────
        'dr-yunus' => [
            'slug'        => 'dr-yunus',
            'name'        => 'Dr. Yunus',
            'initials'    => 'YT',
            'title'       => 'General Surgeon',
            'experience'  => 19, // General Surgery specialist since 2007
            'photo'       => CDN_URL . '/assets/img/team/dr-yunus.webp',
            'specialties' => ['Bariatric Surgery', 'General Surgery', 'Laparoscopic Surgery'],
            'languages'   => ['Turkish', 'English'],
            'credentials' => [
                'MD, Istanbul University, Istanbul Faculty of Medicine (2002)',
                'Specialist in General Surgery — Istanbul Training & Research Hospital, Samatya (2007)',
                'Member, Turkish Surgical Association',
                'Member of national and international surgical societies',
                '1 year with Bariatric Istanbul',
            ],
            'bio' => [
                'Dr. Yunus is a General Surgery specialist. He earned his Doctor of Medicine at Istanbul University, Istanbul Faculty of Medicine (2002) and completed his General Surgery residency at Istanbul Training and Research Hospital, Samatya (2007).',
                'Across his career he has worked in state, regional and private hospitals in Istanbul and Batman — including GOP Taksim Training and Research Hospital — and currently practises at a private hospital in Istanbul. He holds laparoscopic surgery and advanced life support certification and is a member of the Turkish Surgical Association.',
            ],
            'certificates' => [
                ['title' => 'Laparoscopic Surgery Certificate',        'icon' => 'fa-microscope'],
                ['title' => 'Advanced Life Support (ALS) Certificate', 'icon' => 'fa-heartbeat'],
            ],
        ],

    ];
}

/**
 * Return a single doctor by slug, or null when not found.
 * Matches the inner 'slug' field, so the array key does not have to match.
 */
function doctor_get(string $slug): ?array {
    foreach (doctors() as $doctor) {
        if (($doctor['slug'] ?? '') === $slug) {
            return $doctor;
        }
    }
    return null;
}
