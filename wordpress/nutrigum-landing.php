<?php
/**
 * Plugin Name: NutriGum Landing – Nos offres
 * Description: Page « Nos offres » (cure 3 mois, 2 flacons achetés = 1 offert) affichée seule, sans le menu du site. Chaque commande du formulaire devient une commande WooCommerce (paiement à la livraison), avec la livraison calculée par WooCommerce.
 * Version: 1.2.0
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
define( 'NGL_THANKS_SLUG', 'merci-commande' ); // page de remerciement : /merci-commande/

/* ------------------------------------------------------------------ *
 * Page « Nos offres »
 * ------------------------------------------------------------------ */

register_activation_hook( __FILE__, 'ngl_ensure_pages' );
add_action( 'admin_init', 'ngl_ensure_pages' );
/** Crée les pages « Nos offres » et « Merci » si elles n'existent pas (aussi après une mise à jour de l'extension). */
function ngl_ensure_pages() {
	if ( get_option( 'ngl_pages_version' ) === '1.1' && get_page_by_path( NGL_SLUG ) && get_page_by_path( NGL_THANKS_SLUG ) ) {
		return;
	}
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
	if ( ! get_page_by_path( NGL_THANKS_SLUG ) ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Merci pour votre commande',
				'post_name'    => NGL_THANKS_SLUG,
				'post_content' => '<!-- wp:shortcode -->[nutrigum_merci]<!-- /wp:shortcode -->',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'rank_math_robots', array( 'noindex', 'nofollow' ) );
		}
	}
	update_option( 'ngl_pages_version', '1.1', false );
}

/** Adresse de la page de remerciement pour une commande. */
function ngl_thanks_url( $order ) {
	$page = get_page_by_path( NGL_THANKS_SLUG );
	$base = $page ? get_permalink( $page ) : home_url( '/' );
	return add_query_arg(
		array(
			'commande' => $order->get_id(),
			'cle'      => $order->get_order_key(),
		),
		$base
	);
}

/* ------------------------------------------------------------------ *
 * Page « Merci » : page normale du site (en-tête, menu et pied de page du thème)
 * ------------------------------------------------------------------ */

add_shortcode( 'nutrigum_merci', 'ngl_thanks_shortcode' );
function ngl_thanks_shortcode() {
	$order = null;
	$id    = isset( $_GET['commande'] ) ? absint( $_GET['commande'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$key   = isset( $_GET['cle'] ) ? sanitize_text_field( wp_unslash( $_GET['cle'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $id && $key && function_exists( 'wc_get_order' ) ) {
		$o = wc_get_order( $id );
		if ( $o && hash_equals( $o->get_order_key(), $key ) ) {
			$order = $o;
		}
	}
	$shop = function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
	$font = plugin_dir_url( __FILE__ ) . 'landing/assets/fonts/cairo-arabic.woff2';

	ob_start();
	?>
	<style>
		@font-face{font-family:"NGL Cairo";font-style:normal;font-weight:400 800;font-display:swap;src:url("<?php echo esc_url( $font ); ?>") format("woff2");unicode-range:U+0600-06FF,U+0750-077F,U+08A0-08FF,U+FB50-FDFF,U+FE70-FEFC}
		.ngl-merci{max-width:640px;margin:clamp(128px,13vw,168px) auto 72px;padding:40px 24px 36px;text-align:center;background:#fff;border-radius:28px;box-shadow:0 30px 70px -40px rgba(92,7,29,.45);color:#24080F}
		.ngl-merci *{box-sizing:border-box}
		.ngl-merci .ngl-ico{width:76px;height:76px;margin:0 auto 18px;border-radius:50%;background:#E4F4EA;color:#0F7A43;display:grid;place-items:center}
		.ngl-merci .ngl-ico svg{width:38px;height:38px}
		.ngl-merci .ngl-ar{font-family:"NGL Cairo",inherit;direction:rtl}
		.ngl-merci h1{font-size:clamp(1.7rem,6vw,2.3rem);line-height:1.25;margin:0 0 6px;color:#5C071D;font-weight:800}
		.ngl-merci .ngl-fr-t{font-size:1.15rem;font-weight:700;margin:0 0 20px;color:#5C071D}
		.ngl-merci .ngl-no{display:inline-block;margin:0 0 18px;padding:8px 16px;border-radius:999px;background:#FBF1F3;font-weight:700}
		.ngl-merci p{margin:0 0 10px;line-height:1.7;color:#5E4148}
		.ngl-merci .ngl-sep{height:1px;background:#EBD9DE;margin:26px 0}
		.ngl-merci .ngl-next{font-weight:700;color:#24080F;margin-bottom:14px}
		.ngl-merci .ngl-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:56px;padding:0 30px;border-radius:999px;background:#C8103E;color:#fff!important;font-weight:800;font-size:1.05rem;text-decoration:none!important;box-shadow:0 14px 28px -14px rgba(200,16,62,.8);transition:background .15s ease,transform .15s ease}
		.ngl-merci .ngl-btn:hover{background:#DC1A4B}
		.ngl-merci .ngl-btn:active{transform:scale(.98)}
	</style>
	<div class="ngl-merci">
		<div class="ngl-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></div>
		<h1 class="ngl-ar" lang="ar">شكرًا، تم استلام طلبك!</h1>
		<p class="ngl-fr-t" lang="fr">Merci, votre commande est bien reçue.</p>
		<?php if ( $order ) : ?>
			<p class="ngl-no">Commande n° <?php echo esc_html( $order->get_order_number() ); ?> · <?php echo esc_html( html_entity_decode( wp_strip_all_tags( wc_price( $order->get_total() ) ), ENT_QUOTES, "UTF-8" ) ); ?></p>
		<?php endif; ?>
		<p class="ngl-ar" lang="ar">سيتصل بك فريقنا قريبًا لتأكيد الطلب والتوصيل. الدفع عند الاستلام.</p>
		<p lang="fr">Notre équipe vous appelle très bientôt pour confirmer la commande et la livraison. Paiement à la livraison.</p>
		<div class="ngl-sep" aria-hidden="true"></div>
		<p class="ngl-next ngl-ar" lang="ar">اكتشفي باقي منتجاتنا</p>
		<p class="ngl-next" lang="fr">Découvrez aussi nos autres gummies</p>
		<a class="ngl-btn" href="<?php echo esc_url( $shop ); ?>">Continuer mes achats <span class="ngl-ar" lang="ar">· مواصلة التسوق</span></a>
	</div>
	<?php
	if ( $order && ! $order->get_meta( '_ngl_pixel_done' ) ) :
		$order->update_meta_data( '_ngl_pixel_done', 1 );
		$order->save();
		?>
		<script>
		if (typeof fbq === "function") {
			fbq("track", "Purchase", { value: <?php echo (float) $order->get_total(); ?>, currency: "<?php echo esc_js( $order->get_currency() ); ?>", content_ids: ["<?php echo (int) NGL_PRODUCT_ID; ?>"], content_type: "product" }, { eventID: "ngl-<?php echo (int) $order->get_id(); ?>" });
		}
		</script>
		<?php
	endif;
	return ob_get_clean();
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
		return rest_ensure_response(
			array(
				'ok'       => true,
				'order'    => (string) get_transient( $lock ),
				'redirect' => (string) get_transient( $lock . '_url' ),
			)
		);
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

	set_transient( $lock . '_url', ngl_thanks_url( $order ), 2 * MINUTE_IN_SECONDS );

	return rest_ensure_response(
		array(
			'ok'       => true,
			'order'    => (string) $number,
			'redirect' => ngl_thanks_url( $order ),
		)
	);
}

/* ------------------------------------------------------------------ *
 * [nutrigum_commande] : numéro et montant de la commande, à placer dans
 * la page Merci construite avec Elementor (reprend le style du bloc).
 * ------------------------------------------------------------------ */

add_shortcode( 'nutrigum_commande', 'ngl_order_line_shortcode' );
function ngl_order_line_shortcode() {
	$id  = isset( $_GET['commande'] ) ? absint( $_GET['commande'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$key = isset( $_GET['cle'] ) ? sanitize_text_field( wp_unslash( $_GET['cle'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $id || ! $key || ! function_exists( 'wc_get_order' ) ) {
		return '';
	}
	$order = wc_get_order( $id );
	if ( ! $order || ! hash_equals( $order->get_order_key(), $key ) ) {
		return '';
	}
	$total = html_entity_decode( wp_strip_all_tags( wc_price( $order->get_total() ) ), ENT_QUOTES, 'UTF-8' );
	$html  = '<span class="ngl-cmd" style="display:inline-block;padding:10px 20px;border-radius:999px;background:rgba(255,255,255,.14);font-weight:700">'
		. esc_html( sprintf( 'Commande n° %s · %s', $order->get_order_number(), $total ) )
		. '</span>';

	if ( ! $order->get_meta( '_ngl_pixel_done' ) ) {
		$order->update_meta_data( '_ngl_pixel_done', 1 );
		$order->save();
		$html .= '<script>if(typeof fbq==="function"){fbq("track","Purchase",{value:' . (float) $order->get_total()
			. ',currency:"' . esc_js( $order->get_currency() ) . '",content_ids:["' . (int) NGL_PRODUCT_ID . '"],content_type:"product"},{eventID:"ngl-' . (int) $order->get_id() . '"});}</script>';
	}
	return $html;
}
