<?php
/**
 * Wyjątek IOTDW_Credential_Cipher::encrypt() (C-02, SECURITY-FIX-1).
 *
 * @package IoT_Data_Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Błąd szyfrowania: encrypt() nie może zapisać wartości, więc wywołujący nie
 * zapisuje pola — nigdy jawnego tekstu.
 */
class IOTDW_Credential_Cipher_Exception extends RuntimeException {
}
