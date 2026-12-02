<?php
/* Rule-based FAQ assistant — ports /api/chat (no API key, no cost) */
require __DIR__ . '/_lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(405, ['error' => 'Method not allowed.']);
}

$FAQ_RULES = [
    [['hello','hi','hey','good morning','good afternoon'],
     "Hello — I'm the Sky Shield Defense assistant. Ask me about our protective coatings, counter-drone systems, or security governance services, or about where we operate."],
    [['protect','coating','paint','polyurea','polyurethane','epoxy'],
     "Sky Shield Protect delivers industrial protective coatings — polyurea, polyurethane and epoxy systems — for critical infrastructure. For a tailored assessment, please use our contact form."],
    [['drone','detect','intercept','counter-drone','counter drone','rf'],
     "Sky Shield Detect & Intercept provides AI-powered counter-drone systems with detection and RF defeat/interception capabilities. Specific technical details require a confidential consultation — please reach out via our contact form."],
    [['secure','security governance','governance','physical security','cyber'],
     "Sky Shield Secure delivers integrated security governance — combining physical, digital and personnel security — for governments and critical infrastructure operators."],
    [['price','cost','quote','pricing','how much','budget'],
     "Pricing depends on the scope of your project, so we don't quote figures here. Please fill out our contact form for a free, tailored assessment — our team will follow up directly."],
    [['contact','phone','email','reach','call','talk to someone'],
     "You can reach us at info@skyshielddefense.com or +1 (226) 289-9652, or fill out the contact form at /contact for a free assessment."],
    [['location','where','office','hq','headquarters','address','based'],
     "Our USA HQ is at 1309 Coffeen Avenue STE 1200, Sheridan, Wyoming 82801. We currently deliver services exclusively across the MENA region and Africa, with a Kuwait Regional Hub for the Middle East."],
    [['experience','years','how long','about you','who are you','history'],
     "Sky Shield Defense has 30+ years in the industry, with 2,000+ certified professionals operating across 6 continents and 80+ countries. Our tagline: \"Total Defense. Zero Compromise.\""],
    [['sector','industry','industries','who do you serve','clients'],
     "We serve Government, Military, Airports & Aviation, Energy & Utilities, Oil & Gas, Maritime, Corrections, Finance & Corporate, Diplomatic/Embassies, Luxury Estates & VIPs, Healthcare & Research, and Construction & Infrastructure."],
    [['thank','thanks','appreciate'],
     "You're welcome! Let me know if there's anything else you'd like to know, or visit /contact when you're ready for a free assessment."],
    [['bye','goodbye','see you'],
     "Thanks for stopping by — feel free to reach out any time at info@skyshielddefense.com."],
];
$FALLBACK = "I'm not sure I can answer that directly — I can help with questions about our Protect, Detect & Intercept, and Secure services, our sectors, or how to get in touch. For anything else, please use our contact form at /contact and a specialist will follow up.";

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
$messages = (is_array($data) && isset($data['messages']) && is_array($data['messages'])) ? $data['messages'] : null;
if (!$messages) {
    json_out(400, ['error' => 'No message provided.']);
}

$lastUser = '';
foreach (array_reverse($messages) as $m) {
    if (isset($m['role'], $m['content']) && $m['role'] === 'user' && is_string($m['content']) && trim($m['content']) !== '') {
        $lastUser = $m['content'];
        break;
    }
}
if ($lastUser === '') {
    json_out(400, ['error' => 'No valid message provided.']);
}

$lower = strtolower(substr($lastUser, 0, 1000));
$reply = $FALLBACK;
foreach ($FAQ_RULES as [$keywords, $response]) {
    foreach ($keywords as $kw) {
        if (strpos($lower, $kw) !== false) { $reply = $response; break 2; }
    }
}

json_out(200, ['reply' => $reply]);
