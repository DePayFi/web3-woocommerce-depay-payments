<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DePay_WC_Payments_Celo_Gateway extends DePay_WC_Payments_Gateway {

	const GATEWAY_ID = 'depay_wc_payments_celo';

	public function __construct() {
		$this->id                 = static::GATEWAY_ID;
		$this->method_title       = 'Celo';
		$this->method_description = 'Payments on Celo.';
		$this->supports           = [ 'products' ];
		$this->init_form_fields();
		$this->init_settings();
		$title                    = 'Celo';
		$this->title              = $title;
		$description              = get_option( 'depay_wc_checkout_description_celo' );
		$this->description        = empty($description) ? null : $description;
		$this->blockchain         = 'celo';
	}
}
