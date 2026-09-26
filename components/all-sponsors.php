<?php

// Lists every sponsor from the Westbury Digital API. The API authorises by Referer and
// occasionally returns an empty 500, so a failed request gets one retry (unless it timed out).
$sponsors = null;

for ($attempt = 0; $attempt < 2 && $sponsors === null; $attempt++) {
    $ch = curl_init("https://westburydigital.com.au/api/all/");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER  => true,
        CURLOPT_TIMEOUT         => 4,
        CURLOPT_CONNECTTIMEOUT  => 2,
        CURLOPT_FOLLOWLOCATION  => true,
        CURLOPT_HTTPHEADER      => ['Referer: https://yorkes.live/'],
    ]);
    $apiResponse = curl_exec($ch);

    $sponsorData = $apiResponse ? json_decode($apiResponse, true) : null;

    if (($sponsorData['status'] ?? '') === 'success' && is_array($sponsorData['data'] ?? null)) {
        $sponsors = $sponsorData['data'];
    } elseif (curl_errno($ch) === CURLE_OPERATION_TIMEDOUT) {
        break; // a hanging API won't answer a retry either, so don't double the wait
    }
}

if (!$sponsors) {
    echo "
    <div class='col-12'>
        <div class='card border-3 border-rich p-4 text-center'>
            <p class='mb-0'>Our sponsors can't be shown right now, please check back soon.</p>
        </div>
    </div>";
    return;
}

foreach ($sponsors as $sponsor) {
    // Names and write-ups arrive entity-encoded (e.g. Karen&#039;s), so escape without double encoding
    $sponsorSpeltName = htmlspecialchars($sponsor['sponsorSpeltName'] ?? '', ENT_QUOTES, 'UTF-8', false);
    $sponsorWriteUp   = htmlspecialchars($sponsor['sponsorWriteUp'] ?? '', ENT_QUOTES, 'UTF-8', false);
    $sponsorImg       = rawurlencode($sponsor['sponsorImg'] ?? '');
    $sponsorURL       = html_entity_decode($sponsor['sponsorURL'] ?? '', ENT_QUOTES, 'UTF-8');
    $sponsorDomain    = htmlspecialchars(preg_replace('/^www\./', '', (string) parse_url($sponsorURL, PHP_URL_HOST)), ENT_QUOTES, 'UTF-8');

    // Clicks go through the Westbury Digital tracker, same as the sponsor widget on beach pages
    $clickURL = htmlspecialchars("https://westburydigital.com.au/api/click/index.php?" . http_build_query([
        'url'     => $sponsorURL,
        'referer' => 'yorkes.live',
    ]), ENT_QUOTES, 'UTF-8');

    echo "
    <div class='col-md-6 col-lg-4 mb-4'>
        <div class='card h-100 border-3 border-rich p-4'>
            <div class='d-flex justify-content-center mb-3'>
                <img class='img-fluid' style='width: 60%;' width='300' height='300' loading='lazy' src='https://westburydigital.com.au/api/sponsors/{$sponsorImg}.webp' alt='{$sponsorSpeltName} logo'>
            </div>
            <h2 class='h3 text-center text-uppercase'><a class='stretched-link text-reset text-decoration-none' href='{$clickURL}' rel='sponsored'>{$sponsorSpeltName}</a><span class='text-orange'>.</span></h2>
            <p>{$sponsorWriteUp}</p>
            <p class='mt-auto mb-0 text-center small text-muted'>{$sponsorDomain}</p>
        </div>
    </div>";
}
