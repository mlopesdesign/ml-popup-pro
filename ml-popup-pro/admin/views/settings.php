<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings @var array $toast */
if ( ! function_exists( 'mlpp_sval' ) ) {
	function mlpp_sval( array $settings, string $key, string $default = '' ): string {
		return esc_attr( $settings[ $key ] ?? $default );
	}
}
if ( ! function_exists( 'mlpp_ssel' ) ) {
	function mlpp_ssel( array $settings, string $key, string $value ): string {
		return ( $settings[ $key ] ?? '' ) === $value ? 'selected' : '';
	}
}
if ( ! function_exists( 'mlpp_schk' ) ) {
	function mlpp_schk( array $settings, string $key ): string {
		return ! empty( $settings[ $key ] ) && $settings[ $key ] === '1' ? 'checked' : '';
	}
}
// Aba aberta ao carregar (?tab=cfg-activation etc.) — os links para a aba Licença dependem disso.
$mlpp_tabs       = [ 'cfg-global', 'cfg-brand', 'cfg-io', 'cfg-updater', 'cfg-activation' ];
$mlpp_active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( (string) $_GET['tab'] ) ) : 'cfg-global'; // phpcs:ignore WordPress.Security.NonceVerification
if ( ! in_array( $mlpp_active_tab, $mlpp_tabs, true ) ) {
	$mlpp_active_tab = 'cfg-global';
}
$mlpp_btn   = static function ( string $tab ) use ( $mlpp_active_tab ): string {
	return $tab === $mlpp_active_tab ? 'mlpp-tab-btn is-active' : 'mlpp-tab-btn';
};
$mlpp_panel = static function ( string $tab ) use ( $mlpp_active_tab ): string {
	return $tab === $mlpp_active_tab ? 'class="mlpp-tab-panel is-active"' : 'class="mlpp-tab-panel" hidden';
};
/** @var array $license Resumo vindo de MLPP_License::summary(). */
$mlpp_lic_chip = [
	'full'  => 'background:#1F1F1F;color:#E8711A',
	'trial' => 'background:#1F1F1F;color:#E8711A',
	'free'  => 'background:#2D2D2D;color:#E8711A',
];
$mlpp_lic_style = $mlpp_lic_chip[ $license['tone'] ] ?? $mlpp_lic_chip['free'];
?>
<div class="mlpp-wrap mlpp-admin-wrap" data-toast-message="<?php echo esc_attr( $toast['message'] ); ?>" data-toast-type="<?php echo esc_attr( $toast['type'] ); ?>">
	<div id="mlpp-toast-area" aria-live="polite" aria-atomic="true"></div>
	<?php $this->render_admin_nav(); ?>

	<section class="mlpp-hero">
		<div class="mlpp-hero-brand">
			<div class="ml-marca"><img src="<?php echo esc_url( MLPP_PLUGIN_URL . 'assets/images/logo-ml.svg' ); ?>" alt="ML Lopes Design" width="56" height="56"><div class="ml-marca-texto"><div class="ml-marca-nome">ML Popup Pro</div><span class="ml-marca-sub">Gerenciador de Pop-ups</span></div></div>
			<div class="mlpp-hero-copy">
				<h1><?php echo esc_html__( 'Configurações', 'ml-popup-pro' ); ?></h1>
				<p class="mlpp-hero-intro"><?php echo esc_html__( 'Configurações globais do plugin, armazenamento, consentimento, import e export.', 'ml-popup-pro' ); ?></p>
			</div>
		</div>
	</section>

	<nav class="mlpp-tabs">
		<button type="button" class="<?php echo esc_attr( $mlpp_btn( 'cfg-global' ) ); ?>" data-tab="mlpp-tab-cfg-global"><?php echo esc_html__( 'Global', 'ml-popup-pro' ); ?></button>
		<button type="button" class="<?php echo esc_attr( $mlpp_btn( 'cfg-brand' ) ); ?>" data-tab="mlpp-tab-cfg-brand"><?php echo esc_html__( '🎨 Identidade', 'ml-popup-pro' ); ?></button>
		<button type="button" class="<?php echo esc_attr( $mlpp_btn( 'cfg-io' ) ); ?>" data-tab="mlpp-tab-cfg-io"><?php echo esc_html__( 'Import / Export', 'ml-popup-pro' ); ?></button>
		<button type="button" class="<?php echo esc_attr( $mlpp_btn( 'cfg-updater' ) ); ?>" data-tab="mlpp-tab-cfg-updater"><?php echo esc_html__( '🔄 Atualizações', 'ml-popup-pro' ); ?></button>
		<button type="button" class="<?php echo esc_attr( $mlpp_btn( 'cfg-activation' ) ); ?>" data-tab="mlpp-tab-cfg-activation"><?php echo esc_html__( '🔑 Licença', 'ml-popup-pro' ); ?> <span class="mlpp-chip" style="<?php echo esc_attr( $mlpp_lic_style ); ?>;font-size:10px;margin-left:4px"><?php echo esc_html( $license['label'] ); ?></span></button>
	</nav>

	<style>
	:root{
		--ml-brand: <?php echo esc_html( $brand['ml_brand'] ?? '#E8711A' ); ?>;
		--ml-brand-dark: <?php echo esc_html( $brand['ml_brand_dark'] ?? '#E8711A' ); ?>;
		--ml-ink: <?php echo esc_html( $brand['ml_ink'] ?? '#FFFFFF' ); ?>;
	}
	</style>

	<!-- TAB GLOBAL -->
	<section id="mlpp-tab-cfg-global" <?php echo $mlpp_panel( 'cfg-global' ); // phpcs:ignore ?>>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'mlpp_save_settings' ); ?>
			<input type="hidden" name="action" value="mlpp_save_settings">
			<article class="mlpp-card">
				<div class="mlpp-card-header"><div><h2>Armazenamento &amp; Consentimento</h2></div></div>
				<div class="mlpp-grid-2">
					<div class="mlpp-field"><label>Método de armazenamento padrão</label>
						<select name="mlpp_settings[storage_method]">
							<option value="cookie" <?php echo mlpp_ssel( $settings, 'storage_method', 'cookie' ); ?>>Cookie</option>
							<option value="localStorage" <?php echo mlpp_ssel( $settings, 'storage_method', 'localStorage' ); ?>>localStorage</option>
							<option value="sessionStorage" <?php echo mlpp_ssel( $settings, 'storage_method', 'sessionStorage' ); ?>>sessionStorage</option>
							<option value="none" <?php echo mlpp_ssel( $settings, 'storage_method', 'none' ); ?>>Sem persistência</option>
						</select>
					</div>
					<div class="mlpp-field"><label>Expiração padrão (dias)</label><input type="number" name="mlpp_settings[default_expiration_days]" value="<?php echo mlpp_sval( $settings, 'default_expiration_days', '30' ); ?>" min="0"></div>
					<div class="mlpp-field"><label>Modo de consentimento</label>
						<select name="mlpp_settings[consent_mode]">
							<option value="off" <?php echo mlpp_ssel( $settings, 'consent_mode', 'off' ); ?>>Desativado</option>
							<option value="wait" <?php echo mlpp_ssel( $settings, 'consent_mode', 'wait' ); ?>>Aguardar consentimento</option>
							<option value="functional" <?php echo mlpp_ssel( $settings, 'consent_mode', 'functional' ); ?>>Apenas funcional</option>
						</select>
					</div>
<div class="mlpp-field"><label><input type="checkbox" name="mlpp_settings[allow_multiple_popups]" value="1" <?php echo mlpp_schk( $settings, 'allow_multiple_popups' ); ?>> Permitir múltiplos popups por página</label></div>
				<div class="mlpp-field"><label><input type="checkbox" name="mlpp_settings[disable_analytics]" value="1" <?php echo mlpp_schk( $settings, 'disable_analytics' ); ?>> Desativar analytics local</label></div>
				<div class="mlpp-field"><label for="mlpp-retention">Guardar estatísticas por</label><select id="mlpp-retention" name="mlpp_settings[retention_months]">
					<?php foreach ( [ 6 => '6 meses', 12 => '12 meses', 24 => '24 meses', 60 => '5 anos', 0 => 'Sempre (nunca apagar)' ] as $meses => $rotulo ) : ?>
						<option value="<?php echo (int) $meses; ?>" <?php selected( (int) ( $settings['retention_months'] ?? 24 ), $meses ); ?>><?php echo esc_html( $rotulo ); ?></option>
					<?php endforeach; ?>
				</select></div>
				<div class="mlpp-field"><label><input type="checkbox" name="mlpp_settings[delete_data_on_uninstall]" value="1" <?php echo mlpp_schk( $settings, 'delete_data_on_uninstall' ); ?>> Apagar dados ao desinstalar</label></div>
			</div>

			<div class="mlpp-divider"></div>
			<p class="mlpp-section-title">🪝 Webhook de conversão</p>
			<div class="mlpp-grid-2">
				<div class="mlpp-field" style="grid-column:1/-1">
					<label>URL do webhook (POST em JSON quando o evento <code>conversion</code> dispara)</label>
					<input type="url" name="mlpp_settings[webhook_url]" value="<?php echo esc_attr( $settings['webhook_url'] ?? '' ); ?>" placeholder="https://seudominio.com/webhooks/ml-popup-pro">
					<p class="description">Recebe um JSON com <code>event</code>, <code>popup_id</code>, <code>variant_label</code>, <code>page_url</code>, <code>device</code> e <code>ts</code>. Use para integrar com RD Station, Mailchimp, HubSpot, etc.</p>
				</div>
				<div class="mlpp-field"><label><input type="checkbox" name="mlpp_settings[webhook_enabled]" value="1" <?php echo mlpp_schk( $settings, 'webhook_enabled' ); ?>> Ativar webhook de conversão</label></div>
			</div>
				<div class="mlpp-actions" style="margin-top:18px;">
					<button type="submit" class="button button-primary mlpp-btn">Salvar configurações</button>
				</div>
			</article>
		</form>
	</section>

	<!-- TAB IMPORT/EXPORT -->
	<section id="mlpp-tab-cfg-io" <?php echo $mlpp_panel( 'cfg-io' ); // phpcs:ignore ?>>
		<div class="mlpp-grid-2">
			<article class="mlpp-card">
				<div class="mlpp-card-header"><div><h2>Exportar Popups</h2><p class="mlpp-hero-intro">Baixe todos os popups em JSON.</p></div></div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'mlpp_export_popups' ); ?>
					<input type="hidden" name="action" value="mlpp_export_popups">
					<div class="mlpp-actions">
						<button type="submit" class="button button-primary mlpp-btn">⬇ Exportar JSON</button>
					</div>
				</form>
			</article>
			<article class="mlpp-card">
				<div class="mlpp-card-header"><div><h2>Importar Popups</h2><p class="mlpp-hero-intro">Importe popups de um arquivo JSON exportado.</p></div></div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
					<?php wp_nonce_field( 'mlpp_import_popups' ); ?>
					<input type="hidden" name="action" value="mlpp_import_popups">
					<div class="mlpp-grid-2">
						<div class="mlpp-field" style="grid-column:1/-1;"><label>Arquivo JSON</label><input type="file" name="mlpp_import_file" accept=".json" required></div>
						<div class="mlpp-field" style="grid-column:1/-1;"><label><input type="checkbox" name="mlpp_overwrite" value="1"> Sobrescrever IDs existentes</label></div>
					</div>
					<div class="mlpp-actions" style="margin-top:14px;">
						<button type="submit" class="button button-primary mlpp-btn">⬆ Importar JSON</button>
					</div>
				</form>
			</article>
		</div>
	</section>

	<!-- TAB UPDATER -->
	<section id="mlpp-tab-cfg-updater" <?php echo $mlpp_panel( 'cfg-updater' ); // phpcs:ignore ?>>
		<?php
		$st       = $updater_status ?? [];
		$installed    = esc_html( $st['installed']      ?? MLPP_VERSION );
		$remote       = esc_html( $st['remote_version'] ?? '' );
		$status_key   = $st['status'] ?? 'error_api';
		$release_url  = esc_url( $st['release_url']    ?? '' );
		$status_map   = [
			'up_to_date'       => [ '✅', 'Plugin atualizado.',                    'mlpp-alert-success' ],
			'update_available' => [ '🆕', 'Nova versão disponível: ' . $remote,    'mlpp-alert-warning' ],
			'no_asset'         => [ '⚠️', 'Release encontrado mas ZIP não localizado.', 'mlpp-alert-warning' ],
			'error_api'        => [ '❌', 'Erro ao consultar a API do GitHub.', 'mlpp-alert-warning' ],
		];
		$s = $status_map[ $status_key ] ?? [ '❓', 'Status desconhecido.', 'mlpp-alert-warning' ];
		?>
		<div class="mlpp-grid-2">
			<article class="mlpp-card">
				<div class="mlpp-card-head"><div><h2>Status do Updater</h2><p>Verificação via GitHub Release API.</p></div></div>

				<div class="mlpp-grid-2" style="margin-bottom:16px">
					<div class="mlpp-field">
						<label>Versão instalada</label>
						<div style="padding:10px 12px;border:1px solid var(--ml-line);border-radius:10px;font-size:14px;font-weight:700;color:var(--ml-ink);background:#2D2D2D"><?php echo $installed; ?></div>
					</div>
					<div class="mlpp-field">
						<label>Última versão GitHub</label>
						<div style="padding:10px 12px;border:1px solid var(--ml-line);border-radius:10px;font-size:14px;font-weight:700;color:var(--ml-ink);background:#2D2D2D">
							<?php echo $remote ?: '—'; ?>
							<?php if ( $release_url ) : ?><a href="<?php echo $release_url; ?>" target="_blank" rel="noopener" style="margin-left:8px;font-size:12px">Ver release →</a><?php endif; ?>
						</div>
					</div>
				</div>

				<div class="mlpp-alert <?php echo esc_attr( $s[2] ); ?>" style="margin-bottom:16px">
					<?php echo esc_html( $s[0] . ' ' . $s[1] ); ?>
				</div>

				<div class="mlpp-note" style="margin-bottom:16px">
					Repositório: <a href="https://github.com/mlopesdesign/ml-popup-pro-releases/releases" target="_blank" rel="noopener">github.com/mlopesdesign/ml-popup-pro-releases/releases</a><br>
					Cache: 6 horas — transient <code>mlpp_github_update_cache</code>
				</div>

				<div class="mlpp-actions">
					<button type="button" class="mlpp-btn" id="mlpp-check-update-btn">🔄 Verificar atualização agora</button>
					<button type="button" class="mlpp-btn-secondary" id="mlpp-clear-cache-btn">🗑 Limpar cache</button>
				</div>
				<div id="mlpp-update-result" style="margin-top:14px;font-size:13px"></div>
			</article>

			<article class="mlpp-card">
				<div class="mlpp-card-head"><div><h2>Manutenção do banco</h2><p>Recria colunas ausentes da tabela de popups. Use se um popup não salvar.</p></div></div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px">
					<?php wp_nonce_field( 'mlpp_repair_db' ); ?>
					<input type="hidden" name="action" value="mlpp_repair_db">
					<button type="submit" class="mlpp-btn-secondary">🛠 Reparar banco de dados</button>
				</form>
			</article>

			<article class="mlpp-card">
				<div class="mlpp-card-head"><div><h2>Como funciona</h2></div></div>
				<ul style="margin:0;padding-left:18px;font-size:13px;line-height:1.8;color:var(--ml-ink)">
					<li>Consulta <code>api.github.com/repos/mlopesdesign/ml-popup-pro-releases/releases/latest</code></li>
					<li>Compara a tag do release com a versão instalada</li>
					<li>Se houver versão nova, injeta no transient <code>update_plugins</code> do WordPress</li>
					<li>O WordPress exibe a atualização em Painel → Atualizações</li>
					<li>O botão "Atualizar agora" baixa o asset ZIP do release</li>
					<li>Instalação automática sem criar plugin paralelo</li>
					<li>Funciona com repositório público, sem token</li>
				</ul>
			</article>
		</div>

		<script>
		document.addEventListener('DOMContentLoaded', function(){
			function runUpdate(force) {
				var resultEl = document.getElementById('mlpp-update-result');
				resultEl.textContent = 'Consultando GitHub...';
				var fd = new FormData();
				fd.append('action', 'mlpp_clear_update_cache');
				fd.append('nonce', mlppAdmin.nonce);
				fetch(mlppAdmin.ajaxUrl, {method:'POST',body:fd})
					.then(function(r){return r.json();})
					.then(function(d){
						if (!d.success) { resultEl.textContent = 'Erro na consulta.'; return; }
						var s = d.data;
						var labels = {up_to_date:'✅ Atualizado ('+s.remote_version+')', update_available:'🆕 Atualização disponível: '+s.remote_version, no_asset:'⚠️ ZIP não encontrado no release.', error_api:'❌ Erro ao consultar GitHub.'};
						resultEl.textContent = (labels[s.status] || s.status) + ' — instalado: ' + s.installed;
						window.mlppToast && window.mlppToast('Cache limpo e verificação concluída.', 'success');
					}).catch(function(){ resultEl.textContent = 'Erro de rede.'; });
			}
			var checkBtn = document.getElementById('mlpp-check-update-btn');
			var clearBtn = document.getElementById('mlpp-clear-cache-btn');
			if (checkBtn) checkBtn.addEventListener('click', function(){ runUpdate(true); });
			if (clearBtn) clearBtn.addEventListener('click', function(){ runUpdate(false); });
		});
		</script>
	</section>

	<!-- TAB IDENTIDADE VISUAL -->
	<section id="mlpp-tab-cfg-brand" <?php echo $mlpp_panel( 'cfg-brand' ); // phpcs:ignore ?>>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'mlpp_save_brand' ); ?>
			<input type="hidden" name="action" value="mlpp_save_brand">
			<article class="mlpp-card">
				<div class="mlpp-card-header"><div><h2>🎨 Identidade visual</h2><p class="mlpp-hero-intro">Cores que aparecem em todas as telas administrativas do plugin. <strong>Funcionalidade Pro</strong>.</p></div></div>
				<div class="mlpp-grid-3">
					<div class="mlpp-field">
						<label>Cor primária (brand)</label>
						<input type="text" class="mlpp-color-picker" name="mlpp_brand[ml_brand]" value="<?php echo esc_attr( $brand['ml_brand'] ?? '#E8711A' ); ?>">
					</div>
					<div class="mlpp-field">
						<label>Cor primária (escura)</label>
						<input type="text" class="mlpp-color-picker" name="mlpp_brand[ml_brand_dark]" value="<?php echo esc_attr( $brand['ml_brand_dark'] ?? '#E8711A' ); ?>">
					</div>
					<div class="mlpp-field">
						<label>Cor de texto (ink)</label>
						<input type="text" class="mlpp-color-picker" name="mlpp_brand[ml_ink]" value="<?php echo esc_attr( $brand['ml_ink'] ?? '#FFFFFF' ); ?>">
					</div>
				</div>
				<p class="description">Esses valores viram CSS variables (<code>:root { --ml-brand: … }</code>) no cabeçalho das telas do plugin e persistem até você trocar novamente.</p>
				<div class="mlpp-actions" style="margin-top:14px">
					<button type="submit" class="button button-primary mlpp-btn">Salvar cores</button>
				</div>
			</article>
		</form>
	</section>

	<!-- TAB LICENÇA (1.6.0: ML License Hub — tools.mlopesdesign.com.br) -->
	<section id="mlpp-tab-cfg-activation" <?php echo $mlpp_panel( 'cfg-activation' ); // phpcs:ignore ?>>
		<?php $mlpp_post = esc_url( admin_url( 'admin-post.php' ) ); ?>
		<div class="mlpp-stat-grid" style="margin-bottom:18px">
			<article class="mlpp-stat-card"><span class="mlpp-stat-label">Situação</span><strong><?php echo esc_html( $license['label'] ); ?></strong></article>
			<article class="mlpp-stat-card"><span class="mlpp-stat-label">Plano</span><strong><?php echo esc_html( $license['plan_label'] ); ?></strong></article>
			<article class="mlpp-stat-card"><span class="mlpp-stat-label">Válida até</span><strong><?php echo esc_html( $license['valid_until'] ); ?></strong></article>
			<article class="mlpp-stat-card"><span class="mlpp-stat-label">Dias restantes</span><strong><?php echo esc_html( $license['days_left'] ); ?></strong></article>
		</div>

		<div class="mlpp-grid-2" style="align-items:start">
			<article class="mlpp-card">
				<div class="mlpp-card-header">
					<div>
						<h2>🔑 Licença</h2>
						<p class="mlpp-hero-intro"><?php echo esc_html( $license['message'] ); ?></p>
					</div>
					<div>
						<span class="mlpp-chip" style="<?php echo esc_attr( $mlpp_lic_style ); ?>;font-size:12px;font-weight:700"><?php echo esc_html( $license['domain'] ); ?></span>
					</div>
				</div>

				<?php if ( 'license' === $license['mode'] && '' !== $license['key_masked'] ) : ?>
					<div class="mlpp-note" style="margin-bottom:16px">
						<strong>Chave neste site:</strong> <code><?php echo esc_html( $license['key_masked'] ); ?></code>
					</div>
					<div class="mlpp-actions" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
						<form method="post" action="<?php echo $mlpp_post; // phpcs:ignore ?>" style="display:inline">
							<?php wp_nonce_field( 'mlpp_sync_license' ); ?>
							<input type="hidden" name="action" value="mlpp_sync_license">
							<input type="hidden" name="mlpp_op" value="check">
							<button type="submit" class="button button-primary mlpp-btn">🔄 Conferir agora</button>
						</form>
						<form method="post" action="<?php echo $mlpp_post; // phpcs:ignore ?>" style="display:inline" onsubmit="return confirm('Remover a licença deste site? A chave poderá ser usada em outro site.');">
							<?php wp_nonce_field( 'mlpp_remove_license' ); ?>
							<input type="hidden" name="action" value="mlpp_remove_license">
							<button type="submit" class="mlpp-btn-secondary">Remover deste site</button>
						</form>
						<a class="mlpp-btn-secondary" href="<?php echo esc_url( MLPP_License::ACCOUNT_URL ); ?>" target="_blank" rel="noopener">Minha conta</a>
					</div>
				<?php else : ?>
					<form method="post" action="<?php echo $mlpp_post; // phpcs:ignore ?>">
						<?php wp_nonce_field( 'mlpp_activate_license' ); ?>
						<input type="hidden" name="action" value="mlpp_activate_license">
						<div class="mlpp-field">
							<label for="mlpp_license_key">Chave da licença</label>
							<input type="text" id="mlpp_license_key" name="license_key" value="" placeholder="Cole aqui a sua chave" autocomplete="off" spellcheck="false" style="font-family:monospace;letter-spacing:1px">
							<p class="description">Você recebe a chave por e-mail depois da compra e também a encontra em Minha conta.</p>
						</div>
						<div class="mlpp-actions" style="margin-top:14px">
							<button type="submit" class="button button-primary mlpp-btn">Ativar licença</button>
						</div>
					</form>
					<div class="mlpp-actions" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:14px">
						<?php if ( $license['can_start_trial'] ) : ?>
							<form method="post" action="<?php echo $mlpp_post; // phpcs:ignore ?>" style="display:inline">
								<?php wp_nonce_field( 'mlpp_sync_license' ); ?>
								<input type="hidden" name="action" value="mlpp_sync_license">
								<input type="hidden" name="mlpp_op" value="trial">
								<button type="submit" class="mlpp-btn-secondary">Começar teste grátis de 30 dias</button>
							</form>
						<?php elseif ( $license['is_trial'] ) : ?>
							<form method="post" action="<?php echo $mlpp_post; // phpcs:ignore ?>" style="display:inline">
								<?php wp_nonce_field( 'mlpp_sync_license' ); ?>
								<input type="hidden" name="action" value="mlpp_sync_license">
								<input type="hidden" name="mlpp_op" value="check">
								<button type="submit" class="mlpp-btn-secondary">🔄 Conferir agora</button>
							</form>
						<?php endif; ?>
						<a class="mlpp-btn-secondary" href="<?php echo esc_url( MLPP_License::BUY_URL ); ?>" target="_blank" rel="noopener">Comprar licença</a>
						<a class="mlpp-btn-secondary" href="<?php echo esc_url( MLPP_License::ACCOUNT_URL ); ?>" target="_blank" rel="noopener">Minha conta</a>
					</div>
				<?php endif; ?>
			</article>

			<article class="mlpp-card">
				<div class="mlpp-card-header"><div><h2>Como funciona</h2><p class="mlpp-hero-intro">Licenças pelo site tools.mlopesdesign.com.br</p></div></div>
				<table class="mlpp-table" style="border-radius:14px;overflow:hidden;">
					<tbody>
						<tr><td style="width:150px"><strong>Teste grátis</strong></td><td>30 dias com tudo liberado, uma vez por site. Reinstalar não reinicia.</td></tr>
						<tr><td><strong>Licença anual</strong></td><td>Vale em 1 site. Para usar em outro, remova deste site.</td></tr>
						<tr><td><strong>Pacote Agência</strong></td><td>Uma chave para todos os plugins ML em 5, 10 ou 50 sites.</td></tr>
						<tr><td><strong>Sem licença</strong></td><td>Os popups publicados continuam aparecendo no site e as estatísticas continuam sendo contadas. Só o painel fica bloqueado para criar, editar, apagar, importar e salvar configurações. Nada é apagado.</td></tr>
					</tbody>
				</table>
				<p class="description" style="margin-top:12px">A licença é conferida uma vez por dia. Sem internet, o site continua liberado por até 7 dias.</p>
			</article>
		</div>
	</section>
</div>
