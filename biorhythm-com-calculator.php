<?php
/**
 * Plugin Name:       Biorhythm.com Calculator
 * Plugin URI:        https://biorhythm.com/en/widget/
 * Description:       Adds a free biorhythm calculator (physical, emotional and intellectual cycles with chart) to posts, pages and widget areas. No cookies, no tracking. English, German, Italian and Spanish.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            biorhythm.com
 * Author URI:        https://biorhythm.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       biorhythm-com-calculator
 *
 * @package BiorhythmComCalculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BIORHYTHM_COM_VERSION', '1.0.0' );
define( 'BIORHYTHM_COM_OPTION', 'biorhythm_com_calculator' );

/**
 * Languages offered by the calculator.
 *
 * @return string[]
 */
function biorhythm_com_languages() {
	return array( 'en', 'de', 'it', 'es' );
}

/**
 * Plugin settings with defaults. The credit link is off until the site owner opts in.
 *
 * @return array{lang:string,height:int,credit:bool}
 */
function biorhythm_com_settings() {
	$saved = get_option( BIORHYTHM_COM_OPTION, array() );
	$saved = is_array( $saved ) ? $saved : array();
	return array(
		'lang'   => isset( $saved['lang'] ) ? (string) $saved['lang'] : 'auto',
		'height' => isset( $saved['height'] ) ? (int) $saved['height'] : 560,
		'credit' => ! empty( $saved['credit'] ),
	);
}

/**
 * Resolve a language setting ("auto" or a code) to one the calculator supports.
 *
 * @param string $lang Requested language.
 * @return string
 */
function biorhythm_com_resolve_lang( $lang ) {
	$lang = strtolower( (string) $lang );
	if ( '' === $lang || 'auto' === $lang ) {
		$lang = substr( strtolower( determine_locale() ), 0, 2 );
	}
	return in_array( $lang, biorhythm_com_languages(), true ) ? $lang : 'en';
}

/**
 * Translated strings for the frontend, keyed by calculator language (independent of the site locale,
 * so a German calculator on an English site still gets a German title and link text).
 *
 * @param string $lang Calculator language.
 * @return array{title:string,credit:string}
 */
function biorhythm_com_frontend_strings( $lang ) {
	$strings = array(
		'en' => array( 'Biorhythm calculator', 'Biorhythm calculator by biorhythm.com' ),
		'de' => array( 'Biorhythmus-Rechner', 'Biorhythmus-Rechner von biorhythm.com' ),
		'it' => array( 'Calcolatore del bioritmo', 'Calcolatore del bioritmo di biorhythm.com' ),
		'es' => array( 'Calculadora de biorritmo', 'Calculadora de biorritmo de biorhythm.com' ),
	);
	$s = isset( $strings[ $lang ] ) ? $strings[ $lang ] : $strings['en'];
	return array(
		'title'  => $s[0],
		'credit' => $s[1],
	);
}

/**
 * HTML for the calculator.
 *
 * @param array $args { lang, height, credit } – missing values come from the settings.
 * @return string
 */
function biorhythm_com_render( $args = array() ) {
	$settings = biorhythm_com_settings();
	$lang     = biorhythm_com_resolve_lang( isset( $args['lang'] ) && '' !== $args['lang'] ? $args['lang'] : $settings['lang'] );
	$height   = isset( $args['height'] ) && (int) $args['height'] > 0 ? (int) $args['height'] : $settings['height'];
	$height   = max( 320, min( 900, $height ) );
	$credit   = isset( $args['credit'] ) ? (bool) $args['credit'] : $settings['credit'];
	$text     = biorhythm_com_frontend_strings( $lang );

	$html  = '<div class="biorhythm-com-calculator">';
	$html .= sprintf(
		'<iframe src="%1$s" title="%2$s" width="100%%" height="%3$d" style="border:0;max-width:480px;display:block" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>',
		esc_url( 'https://biorhythm.com/' . $lang . '/embed/?credit=0' ), // No link inside the frame; the opt-in link is added below.
		esc_attr( $text['title'] ),
		$height
	);
	if ( $credit ) {
		$html .= sprintf(
			'<p class="biorhythm-com-credit" style="font-size:13px;margin:4px 0"><a href="%1$s">%2$s</a></p>',
			esc_url( 'https://biorhythm.com/' . $lang . '/' ),
			esc_html( $text['credit'] )
		);
	}
	$html .= '</div>';
	return $html;
}

/* ---------- Shortcode: [biorhythm lang="de" height="560"] ---------- */

/**
 * Shortcode handler.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function biorhythm_com_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'lang'   => '',
			'height' => 0,
		),
		$atts,
		'biorhythm'
	);
	return biorhythm_com_render( $atts );
}
add_shortcode( 'biorhythm', 'biorhythm_com_shortcode' );

/* ---------- Block ---------- */

/**
 * Register the block (server-side rendered, editor script without build step).
 */
function biorhythm_com_register_block() {
	wp_register_script(
		'biorhythm-com-block',
		plugins_url( 'block.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		BIORHYTHM_COM_VERSION,
		true
	);
	wp_set_script_translations( 'biorhythm-com-block', 'biorhythm-com-calculator' );
	register_block_type(
		__DIR__,
		array(
			'editor_script'   => 'biorhythm-com-block',
			'render_callback' => function ( $attributes ) {
				return biorhythm_com_render(
					array(
						'lang'   => isset( $attributes['lang'] ) ? $attributes['lang'] : '',
						'height' => isset( $attributes['height'] ) ? $attributes['height'] : 0,
					)
				);
			},
		)
	);
}
add_action( 'init', 'biorhythm_com_register_block' );

/* ---------- Classic widget (for themes without block widgets) ---------- */

/**
 * Classic widget.
 */
class Biorhythm_Com_Widget extends WP_Widget {

	/** Constructor. */
	public function __construct() {
		parent::__construct(
			'biorhythm_com_widget',
			__( 'Biorhythm calculator', 'biorhythm-com-calculator' ),
			array( 'description' => __( 'Biorhythm calculator by biorhythm.com', 'biorhythm-com-calculator' ) )
		);
	}

	/**
	 * Output.
	 *
	 * @param array $args     Sidebar args.
	 * @param array $instance Settings.
	 */
	public function widget( $args, $instance ) {
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme markup.
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $instance['title'] ) ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo biorhythm_com_render( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in render.
			array(
				'lang'   => isset( $instance['lang'] ) ? $instance['lang'] : '',
				'height' => isset( $instance['height'] ) ? $instance['height'] : 0,
			)
		);
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Settings form.
	 *
	 * @param array $instance Settings.
	 */
	public function form( $instance ) {
		$title  = isset( $instance['title'] ) ? $instance['title'] : '';
		$lang   = isset( $instance['lang'] ) ? $instance['lang'] : '';
		$height = isset( $instance['height'] ) ? (int) $instance['height'] : 0;
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'biorhythm-com-calculator' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'lang' ) ); ?>"><?php esc_html_e( 'Language', 'biorhythm-com-calculator' ); ?></label>
			<?php biorhythm_com_language_select( $this->get_field_id( 'lang' ), $this->get_field_name( 'lang' ), $lang, true ); ?>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>"><?php esc_html_e( 'Height in pixels (0 = default)', 'biorhythm-com-calculator' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'height' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'height' ) ); ?>" type="number" min="0" max="900" step="10" value="<?php echo esc_attr( $height ); ?>">
		</p>
		<?php
	}

	/**
	 * Save.
	 *
	 * @param array $new_instance New.
	 * @param array $old_instance Old.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$lang = isset( $new_instance['lang'] ) ? sanitize_key( $new_instance['lang'] ) : '';
		return array(
			'title'  => isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '',
			'lang'   => in_array( $lang, array_merge( array( '', 'auto' ), biorhythm_com_languages() ), true ) ? $lang : '',
			'height' => isset( $new_instance['height'] ) ? max( 0, min( 900, (int) $new_instance['height'] ) ) : 0,
		);
	}
}

add_action(
	'widgets_init',
	function () {
		register_widget( 'Biorhythm_Com_Widget' );
	}
);

/* ---------- Settings page ---------- */

/**
 * Language <select>.
 *
 * @param string $id          Field id.
 * @param string $name        Field name.
 * @param string $value       Current value.
 * @param bool   $use_default Offer "use plugin setting".
 */
function biorhythm_com_language_select( $id, $name, $value, $use_default = false ) {
	$options = array();
	if ( $use_default ) {
		$options[''] = __( 'Plugin setting', 'biorhythm-com-calculator' );
	}
	$options['auto'] = __( 'Site language (automatic)', 'biorhythm-com-calculator' );
	$options['en']   = 'English';
	$options['de']   = 'Deutsch';
	$options['it']   = 'Italiano';
	$options['es']   = 'Español';
	printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
	foreach ( $options as $code => $label ) {
		printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $code ), selected( $value, $code, false ), esc_html( $label ) );
	}
	echo '</select>';
}

/**
 * Sanitize settings.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function biorhythm_com_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$lang  = isset( $input['lang'] ) ? sanitize_key( $input['lang'] ) : 'auto';
	return array(
		'lang'   => in_array( $lang, array_merge( array( 'auto' ), biorhythm_com_languages() ), true ) ? $lang : 'auto',
		'height' => isset( $input['height'] ) ? max( 320, min( 900, (int) $input['height'] ) ) : 560,
		'credit' => ! empty( $input['credit'] ),
	);
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'biorhythm_com',
			BIORHYTHM_COM_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'biorhythm_com_sanitize',
				'default'           => array(
					'lang'   => 'auto',
					'height' => 560,
					'credit' => false,
				),
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Biorhythm calculator', 'biorhythm-com-calculator' ),
			__( 'Biorhythm', 'biorhythm-com-calculator' ),
			'manage_options',
			'biorhythm-com',
			'biorhythm_com_settings_page'
		);
	}
);

/** Settings page. */
function biorhythm_com_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s = biorhythm_com_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Biorhythm calculator', 'biorhythm-com-calculator' ); ?></h1>
		<p><?php esc_html_e( 'Add the calculator with the “Biorhythm calculator” block, the widget of the same name, or the shortcode [biorhythm]. Optional attributes: lang="en|de|it|es" and height="560".', 'biorhythm-com-calculator' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'biorhythm_com' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="biorhythm-com-lang"><?php esc_html_e( 'Language', 'biorhythm-com-calculator' ); ?></label></th>
					<td><?php biorhythm_com_language_select( 'biorhythm-com-lang', BIORHYTHM_COM_OPTION . '[lang]', $s['lang'] ); ?></td>
				</tr>
				<tr>
					<th scope="row"><label for="biorhythm-com-height"><?php esc_html_e( 'Height in pixels', 'biorhythm-com-calculator' ); ?></label></th>
					<td><input id="biorhythm-com-height" name="<?php echo esc_attr( BIORHYTHM_COM_OPTION ); ?>[height]" type="number" min="320" max="900" step="10" value="<?php echo esc_attr( $s['height'] ); ?>" class="small-text"></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Credit link', 'biorhythm-com-calculator' ); ?></th>
					<td>
						<label><input name="<?php echo esc_attr( BIORHYTHM_COM_OPTION ); ?>[credit]" type="checkbox" value="1" <?php checked( $s['credit'] ); ?>>
						<?php esc_html_e( 'Show a small link to biorhythm.com below the calculator', 'biorhythm-com-calculator' ); ?></label>
						<p class="description"><?php esc_html_e( 'Optional and off by default. If you like the calculator, the link is a simple way to support the free project.', 'biorhythm-com-calculator' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Privacy', 'biorhythm-com-calculator' ); ?></h2>
		<p><?php esc_html_e( 'The calculator is loaded from biorhythm.com in an iframe. As with any embedded content, the visitor’s browser connects to biorhythm.com (hosted by Netlify), which processes technically necessary data such as the IP address. The calculator sets no cookies, stores nothing and contains no analytics; the birth date entered never leaves the browser.', 'biorhythm-com-calculator' ); ?>
		<a href="<?php echo esc_url( __( 'https://biorhythm.com/en/privacy/', 'biorhythm-com-calculator' ) ); ?>"><?php esc_html_e( 'Privacy policy of biorhythm.com', 'biorhythm-com-calculator' ); ?></a></p>
	</div>
	<?php
}

/* ---------- One-time question after activation: show the credit link? ---------- */

define( 'BIORHYTHM_COM_ASK_OPTION', 'biorhythm_com_ask_credit' );

register_activation_hook(
	__FILE__,
	function () {
		if ( ! biorhythm_com_settings()['credit'] ) {
			update_option( BIORHYTHM_COM_ASK_OPTION, 1, false );
		}
	}
);

/**
 * Ask once, on the dashboard and the plugins screen only, until the admin answers.
 * WordPress.org guideline 10: a link on the public site needs the owner's explicit permission.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! get_option( BIORHYTHM_COM_ASK_OPTION ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins', 'settings_page_biorhythm-com' ), true ) ) {
			return;
		}
		$url = function ( $choice ) {
			return wp_nonce_url( admin_url( 'admin-post.php?action=biorhythm_com_credit&choice=' . $choice ), 'biorhythm_com_credit' );
		};
		?>
		<div class="notice notice-info">
			<p><strong><?php esc_html_e( 'Thank you for using the biorhythm calculator!', 'biorhythm-com-calculator' ); ?></strong>
			<?php esc_html_e( 'It is free and has no ads. Would you like to support the project with a small text link to biorhythm.com below the calculator? You can change this at any time under Settings → Biorhythm.', 'biorhythm-com-calculator' ); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( $url( 'yes' ) ); ?>"><?php esc_html_e( 'Yes, show the link', 'biorhythm-com-calculator' ); ?></a>
				<a class="button" href="<?php echo esc_url( $url( 'no' ) ); ?>"><?php esc_html_e( 'No, thanks', 'biorhythm-com-calculator' ); ?></a>
			</p>
		</div>
		<?php
	}
);

add_action(
	'admin_post_biorhythm_com_credit',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'biorhythm-com-calculator' ) );
		}
		check_admin_referer( 'biorhythm_com_credit' );
		$yes = isset( $_GET['choice'] ) && 'yes' === sanitize_key( wp_unslash( $_GET['choice'] ) );
		if ( $yes ) {
			$settings           = biorhythm_com_settings();
			$settings['credit'] = true;
			update_option( BIORHYTHM_COM_OPTION, $settings );
		}
		delete_option( BIORHYTHM_COM_ASK_OPTION );
		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : admin_url() );
		exit;
	}
);

/* Answering in the settings form also counts as an answer. */
add_action(
	'update_option_' . BIORHYTHM_COM_OPTION,
	function () {
		delete_option( BIORHYTHM_COM_ASK_OPTION );
	}
);

/** Settings link on the plugins screen. */
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=biorhythm-com' ) ) . '">' . esc_html__( 'Settings', 'biorhythm-com-calculator' ) . '</a>' );
		return $links;
	}
);

/** Suggested text for the site's privacy policy (Settings → Privacy). */
add_action(
	'admin_init',
	function () {
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content(
				__( 'Biorhythm calculator', 'biorhythm-com-calculator' ),
				wp_kses_post(
					'<p>' . __( 'This site embeds a biorhythm calculator from biorhythm.com (operator: see the legal notice on biorhythm.com). When a page with the calculator is opened, your browser connects to biorhythm.com, which is hosted by Netlify, Inc.; technically necessary data such as your IP address is processed to deliver the calculator. The calculator sets no cookies and contains no analytics. The birth date you enter is processed only in your browser and is not transmitted.', 'biorhythm-com-calculator' ) . '</p>'
				)
			);
		}
	}
);
