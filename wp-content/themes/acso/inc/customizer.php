<?php
/**
 * Footer and header texts editable in «Вигляд → Налаштувати». Defaults are placeholders.
 *
 * @package acso
 */

declare(strict_types=1);

function acso_settings(): array {
	return array(
		'facebook'   => array( __( 'Facebook (URL)', 'acso' ), 'https://www.facebook.com/samoorg' ),
		'about'      => array( __( 'Про організацію (футер)', 'acso' ), 'ВГО «Асоціація сприяння самоорганізації населення» — громадська організація, що об\'єднує експертів заради розбудови сильного самоврядування в Україні.' ),
		'address'    => array( __( 'Адреса', 'acso' ), 'м. Київ, Україна' ),
		'email'      => array( __( 'Email', 'acso' ), 'info@samoorg.com.ua' ),
		'phone'      => array( __( 'Телефон', 'acso' ), '' ),
		'disclaimer' => array( __( 'Донорський дисклеймер', 'acso' ), '' ),
	);
}

function acso_option( string $key ): string {
	return (string) get_theme_mod( "acso_$key", acso_settings()[ $key ][1] );
}

function acso_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section( 'acso_contacts', array( 'title' => __( 'Контакти та футер', 'acso' ) ) );
	foreach ( acso_settings() as $key => $setting ) {
		$type = 'facebook' === $key ? 'url' : ( in_array( $key, array( 'about', 'disclaimer', 'address' ), true ) ? 'textarea' : 'text' );
		$wp_customize->add_setting(
			"acso_$key",
			array(
				'default'           => $setting[1],
				'sanitize_callback' => 'facebook' === $key ? 'esc_url_raw' : 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control( "acso_$key", array( 'label' => $setting[0], 'section' => 'acso_contacts', 'type' => $type ) );
	}
}
add_action( 'customize_register', 'acso_customize_register' );
