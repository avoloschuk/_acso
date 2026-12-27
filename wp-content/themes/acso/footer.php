<?php
/**
 * Site footer, markup of prototype .site-footer.
 *
 * @package acso
 */

$acso_img = get_template_directory_uri() . '/assets/img';
?>
</main>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-about">
				<div class="logo footer-logo">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( "$acso_img/logo_mark_white.png" ); ?>" alt="АСН" class="logo-full logo-full--footer" width="42" height="42"></a>
				</div>
				<p><?php echo esc_html( acso_option( 'about' ) ); ?></p>
				<?php if ( acso_option( 'facebook' ) ) : ?>
					<div class="footer-social">
						<a href="<?php echo esc_url( acso_option( 'facebook' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21h3z"/></svg></a>
					</div>
				<?php endif; ?>
			</div>
			<nav class="footer-links" aria-label="<?php esc_attr_e( 'Карта сайту', 'acso' ); ?>">
				<h4><?php esc_html_e( 'Карта сайту', 'acso' ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-sitemap',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
			<div class="footer-links">
				<h4><?php esc_html_e( 'Контакти', 'acso' ); ?></h4>
				<p><?php echo nl2br( esc_html( acso_option( 'address' ) ) ); ?></p>
				<?php if ( acso_option( 'email' ) ) : ?>
					<p><a href="<?php echo esc_url( 'mailto:' . acso_option( 'email' ) ); ?>"><?php echo esc_html( acso_option( 'email' ) ); ?></a></p>
				<?php endif; ?>
				<?php if ( acso_option( 'phone' ) ) : ?>
					<p><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', acso_option( 'phone' ) ) ); ?>"><?php echo esc_html( acso_option( 'phone' ) ); ?></a></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="footer-bottom">
			<?php if ( acso_option( 'disclaimer' ) ) : ?>
				<div class="disclaimer"><p><?php echo esc_html( acso_option( 'disclaimer' ) ); ?></p></div>
			<?php endif; ?>
			<div class="copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> ВГО «Асоціація сприяння самоорганізації населення». <?php esc_html_e( 'Всі права захищено.', 'acso' ); ?></div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
