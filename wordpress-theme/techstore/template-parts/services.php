<?php
/**
 * Bandeau « services » (au-dessus du pied de page).
 *
 * @package TechStore
 */

defined( 'ABSPATH' ) || exit;

$items = array(
	array( 'truck', __( 'Livraison partout', 'techstore' ), __( 'Rapide, partout au Maroc', 'techstore' ) ),
	array( 'shield', __( 'Garantie & SAV', 'techstore' ), __( 'Produits vérifiés avant envoi', 'techstore' ) ),
	array( 'whatsapp', __( 'Support WhatsApp', 'techstore' ), __( 'Conseil avant et après achat', 'techstore' ) ),
	array( 'gift', __( 'Promos régulières', 'techstore' ), __( 'Des offres toute l\'année', 'techstore' ) ),
	array( 'wallet', __( 'Paiement à la livraison', 'techstore' ), __( 'Vous payez à la réception', 'techstore' ) ),
);
?>
<section class="services-band" aria-label="<?php esc_attr_e( 'Nos services', 'techstore' ); ?>">
	<?php foreach ( $items as $it ) : ?>
		<div class="sv"><span class="ic"><?php echo techstore_icon( $it[0] ); // phpcs:ignore ?></span><div><b><?php echo esc_html( $it[1] ); ?></b><small><?php echo esc_html( $it[2] ); ?></small></div></div>
	<?php endforeach; ?>
</section>
