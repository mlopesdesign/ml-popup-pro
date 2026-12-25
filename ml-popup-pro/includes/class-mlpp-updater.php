<?php
/**
 * ML Popup Pro – atualização pelo GitHub.
 *
 * 1.7.0: a busca e a instalação da versão nova passaram para o atualizador comum dos plugins ML
 * (includes/ml-comum). Esta classe só liga o atualizador e alimenta a aba "Atualizações".
 *
 * @package ML_Popup_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/ml-comum/carregar.php';

final class MLPP_Updater {

	const PLUGIN_SLUG = 'ml-popup-pro';

	/** @var ML_Comum_Atualizador|null */
	private static $atualizador = null;

	public static function atualizador(): ML_Comum_Atualizador {
		if ( null === self::$atualizador ) {
			self::$atualizador = new ML_Comum_Atualizador(
				MLPP_PLUGIN_DIR . 'ml-popup-pro.php',
				array(
					'testado'   => '7.0',
					'descricao' => 'Gerenciador de pop-ups com gatilhos, regras de exibição, modelos e estatísticas.',
				)
			);
		}
		return self::$atualizador;
	}

	public function init(): void {
		self::atualizador();
	}

	public function get_status(): array {
		$info   = self::atualizador()->detalhes( false, 'plugin_information', (object) array( 'slug' => self::PLUGIN_SLUG ) );
		$zip    = is_object( $info ) ? (string) $info->download_link : '';
		$remota = '' !== $zip ? (string) $info->version : '';
		$estado = 'error_api';
		if ( '' !== $remota ) {
			$estado = version_compare( $remota, MLPP_VERSION, '>' ) ? 'update_available' : 'up_to_date';
		}
		return array(
			'installed'      => MLPP_VERSION,
			'remote_version' => $remota,
			'status'         => $estado,
			'zip_url'        => $zip,
			'release_url'    => '' !== $remota ? 'https://github.com/mlopesdesign/ml-popup-pro-releases/releases/tag/v' . $remota : '',
			'error'          => '' === $remota ? 'Não foi possível consultar o GitHub agora. Tente de novo em alguns minutos.' : '',
		);
	}

	public function clear_cache(): void {
		$chaves = ML_Comum_Atualizador::chaves( self::PLUGIN_SLUG );
		delete_site_transient( $chaves['transient'] );
		delete_site_transient( $chaves['falha'] );
		delete_site_transient( 'ml_atu_sem_rede' );
		delete_site_transient( 'update_plugins' );
		if ( function_exists( 'wp_clean_plugins_cache' ) ) {
			wp_clean_plugins_cache( true );
		}
	}
}
