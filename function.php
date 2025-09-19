<?php
function formatPhoneNumber($phone, $format) {
    // Example usage
    // $phone = "+1 (800) 453-2725";
    // echo formatPhoneNumber($phone, 'pretty') . "\n"; // Outputs: +1 (800) 453-2725
    // echo formatPhoneNumber($phone, 'abbreviated') . "\n";    // Outputs: +18004532725

    // Remove all non-digit characters except the leading +
    $cleaned = preg_replace('/[^0-9+]/', '', $phone);
    
    // Extract country code and number
    preg_match('/^\+(\d{1,3})(\d{10})$/', $cleaned, $matches);
    
    if (empty($matches)) {
        return $phone; // Return original if format doesn't match expected pattern
    }
    
    $countryCode = $matches[1];
    $number = $matches[2];
    
    if ($format === 'pretty') {
        // Format as +1 (XXX) XXX-XXXX
        return sprintf('+%s (%s) %s-%s', 
            $countryCode, 
            substr($number, 0, 3), 
            substr($number, 3, 3), 
            substr($number, 6, 4)
        );
    } elseif ($format === 'abbreviated') {
        // Return as +XXXXXXXXXX
        return $cleaned;
    }
    
    return $phone; // Return original if format is invalid
}
?>
