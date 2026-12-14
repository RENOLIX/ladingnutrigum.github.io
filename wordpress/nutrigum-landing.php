<?php
/**
 * Plugin Name: NutriGum Landing – Nos offres
 * Description: Page « Nos offres » (cure 3 mois, 2 flacons achetés = 1 offert) affichée seule, sans le menu du site. Chaque commande du formulaire devient une commande WooCommerce (paiement à la livraison), avec la livraison calculée par WooCommerce.
 * Version: 1.0.0
 * Author: NutriGum
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Text Domain: nutrigum-landing
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NGL_SLUG', 'nos-offres' );          // adresse de la page : /nos-offres/
define( 'NGL_PRODUCT_ID', 2797 );            // NUTRIGUM Gummies cheveux & ongles
define( 'NGL_CURE_PRICE', 3100 );            // prix d'une cure (3 flacons, dont 1 offert)
define( 'NGL_BOTTLES_PER_CURE', 3 );
define( 'NGL_MAX_CURES', 5 );

/* ------------------------------------------------------------------ *
 * Page « Nos offres »
 * ------------------------------------------------------------------ */

register_activation_hook( __FILE__, 'ngl_activate' );
function ngl_activate() {
	if ( ! get_page_by_path( NGL_SLUG ) ) {
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Nos offres',
				'post_name'    => NGL_SLUG,
				'post_content' => '',
			)
		);
	}
}

/* La page est servie seule : pas d'en-tête, de menu ni de pied de page du thème. */
add_action( 'template_redirect', 'ngl_render_landing', 0 );
function ngl_render_landing() {
	if ( ! is_page( NGL_SLUG ) ) {
		return;
	}
	$file = plugin_dir_path( __FILE__ ) . 'landing/index.html';
	if ( ! is_readable( $file ) ) {
		return;
	}
	$html   = file_get_contents( $file );
	$assets = plugin_dir_url( __FILE__ ) . 'landing/assets/';
	$html   = str_replace( array( '"assets/', "'assets/", '(assets/' ), array( '"' . $assets, "'" . $assets, '(' . $assets ), $html );
	$html   = str_replace( '__NGL_API__', esc_url_raw( rest_url( 'nutrigum/v1/' ) ), $html );

	status_header( 200 );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- page statique de l'extension
	exit;
}

/* ------------------------------------------------------------------ *
 * API : tarifs de livraison et commandes
 * ------------------------------------------------------------------ */

add_action( 'rest_api_init', 'ngl_routes' );
function ngl_routes() {
	register_rest_route(
		'nutrigum/v1',
		'/rates',
		array(
			'methods'             => 'GET',
			'callback'            => 'ngl_rest_rates',
			'permission_callback' => '__return_true',
		)
	);
	register_rest_route(
		'nutrigum/v1',
		'/order',
		array(
			'methods'             => 'POST',
			'callback'            => 'ngl_rest_order',
			'permission_callback' => '__return_true',
		)
	);
}

function ngl_valid_state( $state ) {
	return is_string( $state ) && preg_match( '/^DZ-(0[1-9]|[1-4][0-9]|5[0-8])$/', $state );
}

function ngl_cures( $value ) {
	return max( 1, min( NGL_MAX_CURES, absint( $value ) ) );
}

/** Tarifs WooCommerce pour une wilaya, calculés comme au panier. */
function ngl_shipping_rates( $state, $cures ) {
	if ( ! function_exists( 'WC' ) || ! ngl_valid_state( $state ) ) {
		return array();
	}
	if ( function_exists( 'wc_load_cart' ) ) {
		wc_load_cart();
	}
	if ( function_exists( 'wc_shipping_enabled' ) && ! wc_shipping_enabled() ) {
		return array();
	}
	$product = wc_get_product( NGL_PRODUCT_ID );
	if ( ! $product ) {
		return array();
	}
	$qty   = $cures * NGL_BOTTLES_PER_CURE;
	$total = $cures * NGL_CURE_PRICE;
	$package = array(
		'contents'        => array(
			'ngl' => array(
				'key'               => 'ngl',
				'product_id'        => NGL_PRODUCT_ID,
				'variation_id'      => 0,
				'variation'         => array(),
				'quantity'          => $qty,
				'data'              => $product,
				'data_hash'         => '',
				'line_tax_data'     => array( 'subtotal' => array(), 'total' => array() ),
				'line_subtotal'     => $total,
				'line_subtotal_tax' => 0,
				'line_total'        => $total,
				'line_tax'          => 0,
			),
		),
		'contents_cost'   => $total,
		'applied_coupons' => array(),
		'user'            => array( 'ID' => 0 ),
		'destination'     => array(
			'country'   => 'DZ',
			'state'     => $state,
			'postcode'  => '',
			'city'      => '',
			'address'   => '',
			'address_1' => '',
			'address_2' => '',
		),
		'cart_subtotal'   => $total,
	);
	$result = WC()->shipping()->calculate_shipping_for_package( $package );
	return isset( $result['rates'] ) && is_array( $result['rates'] ) ? $result['rates'] : array();
}

function ngl_rest_rates( WP_REST_Request $request ) {
	$out = array();
	foreach ( ngl_shipping_rates( (string) $request->get_param( 'state' ), ngl_cures( $request->get_param( 'cures' ) ) ) as $id => $rate ) {
		$out[] = array(
			'id'    => (string) $id,
			'label' => wp_strip_all_tags( $rate->get_label() ),
			'cost'  => (float) $rate->get_cost(),
		);
	}
	return rest_ensure_response( array( 'rates' => $out ) );
}

function ngl_error( $message, $status = 400 ) {
	return new WP_REST_Response( array( 'ok' => false, 'message' => $message ), $status );
}

function ngl_rest_order( WP_REST_Request $request ) {
	if ( ! function_exists( 'wc_create_order' ) ) {
		return ngl_error( 'تعذّر إرسال الطلب حاليًا. أعيدي المحاولة لاحقًا.', 503 );
	}
	$p = $request->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $request->get_params();
	}

	// Champ piège anti-robots : s'il est rempli, on répond « ok » sans créer de commande.
	if ( ! empty( $p['website'] ) ) {
		return rest_ensure_response( array( 'ok' => true, 'order' => '' ) );
	}

	$name    = sanitize_text_field( $p['name'] ?? '' );
	$phone   = preg_replace( '/[\s.\-]/', '', sanitize_text_field( $p['phone'] ?? '' ) );
	$phone   = preg_replace( '/^(\+|00)?213/', '0', $phone );
	$state   = sanitize_text_field( $p['state'] ?? '' );
	$commune = sanitize_text_field( $p['commune'] ?? '' );
	$address = sanitize_text_field( $p['address'] ?? '' );
	$cures   = ngl_cures( $p['cures'] ?? 1 );
	$rate_id = sanitize_text_field( $p['rate_id'] ?? '' );

	if ( mb_strlen( $name ) < 3 ) {
		return ngl_error( 'أدخلي الاسم واللقب.' );
	}
	if ( ! preg_match( '/^0[5-7]\d{8}$/', $phone ) ) {
		return ngl_error( 'رقم الهاتف غير صحيح.' );
	}
	if ( ! ngl_valid_state( $state ) ) {
		return ngl_error( 'اختاري الولاية.' );
	}
	if ( mb_strlen( $commune ) < 2 ) {
		return ngl_error( 'أدخلي البلدية.' );
	}

	// Anti-doublon : même numéro dans les 2 dernières minutes.
	$lock = 'ngl_' . md5( $phone );
	if ( get_transient( $lock ) ) {
		return rest_ensure_response( array( 'ok' => true, 'order' => (string) get_transient( $lock ) ) );
	}
	// Limite simple par adresse IP : 5 commandes par heure.
	$ip_key = 'ngl_ip_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$ip_n   = (int) get_transient( $ip_key );
	if ( $ip_n >= 5 ) {
		return ngl_error( 'تم إرسال عدة طلبات. سنتصل بك قريبًا.', 429 );
	}

	$product = wc_get_product( NGL_PRODUCT_ID );
	if ( ! $product ) {
		return ngl_error( 'المنتج غير متوفر حاليًا.', 503 );
	}

	$parts = preg_split( '/\s+/', trim( $name ), 2 );
	$addr  = array(
		'first_name' => $parts[0],
		'last_name'  => $parts[1] ?? '',
		'phone'      => $phone,
		'country'    => 'DZ',
		'state'      => $state,
		'city'       => $commune,
		'address_1'  => '' !== $address ? $address : $commune,
	);

	try {
		$order = wc_create_order( array( 'status' => 'pending', 'created_via' => 'nutrigum-landing' ) );
		if ( is_wp_error( $order ) ) {
			return ngl_error( 'تعذّر إرسال الطلب حاليًا. أعيدي المحاولة لاحقًا.', 500 );
		}

		$qty   = $cures * NGL_BOTTLES_PER_CURE;
		$order->add_product(
			$product,
			$qty,
			array(
				'subtotal' => (float) $product->get_price() * $qty,
				'total'    => NGL_CURE_PRICE * $cures,
			)
		);

		$order->set_address( $addr, 'billing' );
		$shipping_addr = $addr;
		unset( $shipping_addr['phone'] );
		$order->set_address( $shipping_addr, 'shipping' );
		if ( method_exists( $order, 'set_shipping_phone' ) ) {
			$order->set_shipping_phone( $phone );
		}

		// Livraison : le tarif choisi est recalculé côté serveur.
		$rates = ngl_shipping_rates( $state, $cures );
		$rate  = null;
		if ( $rates ) {
			$rate = isset( $rates[ $rate_id ] ) ? $rates[ $rate_id ] : reset( $rates );
		}
		if ( $rate ) {
			$item = new WC_Order_Item_Shipping();
			$item->set_props(
				array(
					'method_title' => $rate->get_label(),
					'method_id'    => $rate->get_method_id(),
					'instance_id'  => $rate->get_instance_id(),
					'total'        => wc_format_decimal( $rate->get_cost() ),
					'taxes'        => $rate->get_taxes(),
				)
			);
			foreach ( $rate->get_meta_data() as $key => $value ) {
				$item->add_meta_data( $key, $value, true );
			}
			$order->add_item( $item );
		}

		$gateways = WC()->payment_gateways() ? WC()->payment_gateways()->payment_gateways() : array();
		$order->set_payment_method( 'cod' );
		$order->set_payment_method_title( isset( $gateways['cod'] ) ? $gateways['cod']->get_title() : 'Paiement à la livraison' );
		$order->set_customer_ip_address( WC_Geolocation::get_ip_address() );
		$order->add_meta_data( '_ngl_cures', $cures, true );
		$order->calculate_totals( false );
		$order->save();

		if ( function_exists( 'wc_reduce_stock_levels' ) ) {
			wc_reduce_stock_levels( $order->get_id() );
		}
		$order->update_status(
			'processing',
			sprintf( 'Commande reçue depuis la page « Nos offres » : %d cure(s) de 3 flacons (2 achetés + 1 offert).', $cures )
		);
	} catch ( Exception $e ) {
		return ngl_error( 'تعذّر إرسال الطلب حاليًا. أعيدي المحاولة لاحقًا.', 500 );
	}

	$number = $order->get_order_number();
	set_transient( $lock, $number, 2 * MINUTE_IN_SECONDS );
	set_transient( $ip_key, $ip_n + 1, HOUR_IN_SECONDS );

	return rest_ensure_response( array( 'ok' => true, 'order' => (string) $number ) );
}
