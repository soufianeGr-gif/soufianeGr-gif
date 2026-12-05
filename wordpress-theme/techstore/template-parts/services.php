<?php
/**
 * Bloc « Nos services ».
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

$items = array(
	array( 'truck', __( 'Livraison partout au Maroc', 'techstore' ), __( 'Rapide et sécurisée', 'techstore' ) ),
	array( 'cash', __( 'Paiement à la livraison', 'techstore' ), __( 'Payez à la réception', 'techstore' ) ),
	array( 'shield', __( 'Produits vérifiés', 'techstore' ), __( 'Testés avant envoi', 'techstore' ) ),
	array( 'chat', __( 'Support WhatsApp', 'techstore' ), __( 'Réponse rapide', 'techstore' ) ),
);
?>
<div class="box services">
	<h3><?php esc_html_e( 'Nos services', 'techstore' ); ?></h3>
	<?php foreach ( $items as $it ) : ?>
		<div class="sv"><span class="ic"><?php echo techstore_icon( $it[0] ); // phpcs:ignore ?></span><div><b><?php echo esc_html( $it[1] ); ?></b><small><?php echo esc_html( $it[2] ); ?></small></div></div>
	<?php endforeach; ?>
</div>
