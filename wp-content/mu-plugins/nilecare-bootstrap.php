<?php
/**
 * Bootstrap for the Nile Care demo: loads Contact Form 7 and seeds the
 * appointment booking form on first run.
 *
 * @package NileCare
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WPCF7' ) && file_exists( WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php' ) ) {
			require_once WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php';
		}
	},
	1
);

add_action(
	'init',
	function () {
		if ( ! class_exists( 'WPCF7_ContactForm' ) || get_option( 'nilecare_reservation_form' ) ) {
			return;
		}

		$form_markup = implode(
			"\n",
			array(
				'<div class="nc-form">',
				'  <div class="nc-form__row">',
				'    [text* your-name placeholder "الاسم بالكامل"]',
				'    [tel* your-phone placeholder "رقم الموبايل"]',
				'  </div>',
				'  <div class="nc-form__row">',
				'    [select* specialty "الباطنة والقلب" "الأسنان" "الأطفال وحديثي الولادة" "الجلدية والتجميل" "العظام والمفاصل"]',
				'    [select doctor "د. منى الشريف" "د. حسن عبد الله" "د. كريم فتحي" "أقرب دكتور متاح"]',
				'  </div>',
				'  <div class="nc-form__row">',
				'    [date* visit-date]',
				'    [time* visit-time]',
				'  </div>',
				'  [textarea notes x2 placeholder "عندك تأمين؟ اكتب اسم الشركة هنا"]',
				'  [submit class:nc-btn class:nc-btn--accent "أكد الحجز"]',
				'</div>',
			)
		);

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'wpcf7_contact_form',
				'post_title'   => 'حجز موعد',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return;
		}

		update_post_meta( $post_id, '_form', $form_markup );
		update_post_meta(
			$post_id,
			'_mail',
			array(
				'active'    => true,
				'subject'   => 'حجز كشف جديد: [your-name]',
				'sender'    => '[your-name] <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
				'recipient' => get_option( 'admin_email' ),
				'body'      => "الاسم: [your-name]\nالموبايل: [your-phone]\nالتخصص: [specialty]\nالدكتور: [doctor]\nالتاريخ: [visit-date]\nالوقت: [visit-time]\nملاحظات: [notes]",
			)
		);

		update_option( 'nilecare_reservation_form', $post_id );
	},
	20
);
