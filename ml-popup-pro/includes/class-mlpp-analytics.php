<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class MLPP_Analytics {

	private function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'mlpp_events';
	}

	public function record( int $popup_id, string $event_type, string $page_url = '', string $device_type = '', string $variant_label = '' ): void {
		$settings = get_option( 'mlpp_settings', [] );
		if ( ! empty( $settings['disable_analytics'] ) && $settings['disable_analytics'] === '1' ) return;
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->insert( $this->table(), [
			'popup_id'      => $popup_id,
			'variant_label' => sanitize_text_field( $variant_label ),
			'event_type'    => sanitize_key( $event_type ),
			'page_url'      => esc_url_raw( $page_url ),
			'device_type'   => sanitize_key( $device_type ),
			'created_at'    => current_time( 'mysql' ),
		] );
	}

	public function get_totals( array $filters = [] ): array {
		global $wpdb;
		$t = $this->table();
		[ $where, $params ] = $this->build_where( $filters );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$sql = "SELECT event_type, COUNT(*) as cnt FROM {$t} {$where} GROUP BY event_type";
		$rows = $params
			? $wpdb->get_results( $wpdb->prepare( $sql, $params ), ARRAY_A )
			: $wpdb->get_results( $sql, ARRAY_A );
		$out  = [];
		foreach ( (array) $rows as $row ) $out[ $row['event_type'] ] = (int) $row['cnt'];
		return $out;
	}

	public function get_popup_stats( int $popup_id, array $filters = [] ): array {
		global $wpdb;
		$t = $this->table();
		$filters['popup_id'] = $popup_id;
		[ $where, $params ] = $this->build_where( $filters );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$sql = "SELECT event_type, COUNT(*) as cnt FROM {$t} {$where} GROUP BY event_type";
		$rows = $params
			? $wpdb->get_results( $wpdb->prepare( $sql, $params ), ARRAY_A )
			: $wpdb->get_results( $sql, ARRAY_A );
		$out  = [];
		foreach ( (array) $rows as $row ) $out[ $row['event_type'] ] = (int) $row['cnt'];
		return $out;
	}

	public function get_best_popup( array $filters = [] ): ?array {
		global $wpdb;
		$t = $this->table();
		$filters['event_in'] = [ 'primary_click','secondary_click','image_click','conversion' ];
		[ $where, $params ] = $this->build_where( $filters );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$sql = "SELECT popup_id, COUNT(*) as clicks FROM {$t} {$where} GROUP BY popup_id ORDER BY clicks DESC LIMIT 1";
		$row = $params
			? $wpdb->get_row( $wpdb->prepare( $sql, $params ), ARRAY_A )
			: $wpdb->get_row( $sql, ARRAY_A );
		return is_array( $row ) ? $row : null;
	}

	public function get_recent_events( int $limit = 20, array $filters = [] ): array {
		global $wpdb;
		$t = $this->table();
		[ $where, $params ] = $this->build_where( $filters );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$sql = "SELECT * FROM {$t} {$where} ORDER BY created_at DESC LIMIT %d";
		$params[] = $limit;
		$rows = $wpdb->get_results( $wpdb->prepare( $sql, $params ), ARRAY_A );
		return is_array( $rows ) ? $rows : [];
	}

	public function get_popup_impressions_by_id( array $filters = [] ): array {
		global $wpdb;
		$t = $this->table();
		$filters['event_in'] = [ 'impression' ];
		[ $where, $params ] = $this->build_where( $filters );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$sql = "SELECT popup_id, COUNT(*) as cnt FROM {$t} {$where} GROUP BY popup_id";
		$rows = $params
			? $wpdb->get_results( $wpdb->prepare( $sql, $params ), ARRAY_A )
			: $wpdb->get_results( $sql, ARRAY_A );
		$out  = [];
		foreach ( (array) $rows as $row ) $out[ (int) $row['popup_id'] ] = (int) $row['cnt'];
		return $out;
	}

	public function get_device_breakdown( array $filters = [] ): array {
		global $wpdb;
		$t = $this->table();
		[ $where, $params ] = $this->build_where( $filters );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$sql = "SELECT device_type, COUNT(*) as cnt FROM {$t} {$where} GROUP BY device_type";
		$rows = $params
			? $wpdb->get_results( $wpdb->prepare( $sql, $params ), ARRAY_A )
			: $wpdb->get_results( $sql, ARRAY_A );
		$out  = [ 'desktop' => 0, 'tablet' => 0, 'mobile' => 0 ];
		foreach ( (array) $rows as $row ) {
			$out[ (string) $row['device_type'] ] = (int) $row['cnt'];
		}
		return $out;
	}

	/**
	 * Build a parameterized WHERE clause for analytics queries.
	 *
	 * Supported filters:
	 *   - period: 'all' | '7d' | '30d' | '90d'
	 *   - popup_id: int
	 *   - device: '' | 'desktop' | 'tablet' | 'mobile'
	 *   - event_in: array of event_type strings
	 *
	 * Returns [ 'WHERE ...' (or ''), array of $wpdb->prepare args ].
	 */
	private function build_where( array $filters ): array {
		global $wpdb;
		$clauses = [];
		$params  = [];

		if ( ! empty( $filters['period'] ) && 'all' !== $filters['period'] ) {
			$days = (int) $filters['period'];
			if ( in_array( $days, [ 7, 30, 90 ], true ) ) {
				$since = gmdate( 'Y-m-d H:i:s', time() - ( $days * DAY_IN_SECONDS ) );
				$clauses[] = 'created_at >= %s';
				$params[]  = $since;
			}
		}

		if ( ! empty( $filters['popup_id'] ) ) {
			$clauses[] = 'popup_id = %d';
			$params[]  = (int) $filters['popup_id'];
		}

		if ( ! empty( $filters['device'] ) ) {
			$clauses[] = 'device_type = %s';
			$params[]  = (string) $filters['device'];
		}

		if ( ! empty( $filters['event_in'] ) && is_array( $filters['event_in'] ) ) {
			$placeholders = implode( ',', array_fill( 0, count( $filters['event_in'] ), '%s' ) );
			$clauses[] = "event_type IN ({$placeholders})";
			foreach ( (array) $filters['event_in'] as $ev ) {
				$params[] = (string) $ev;
			}
		}

		$where = $clauses ? 'WHERE ' . implode( ' AND ', $clauses ) : '';
		return [ $where, $params ];
	}

	/**
	 * Parse filters from $_GET/$_POST and return a normalized array safe for queries.
	 *
	 * @return array{period:string,popup_id:int,device:string}
	 */
	public function parse_filters( array $source ): array {
		$period  = isset( $source['period'] ) ? sanitize_key( (string) $source['period'] ) : 'all';
		if ( ! in_array( $period, [ 'all', '7d', '30d', '90d' ], true ) ) {
			$period = 'all';
		}
		$popup_id = isset( $source['popup_id'] ) ? absint( $source['popup_id'] ) : 0;
		$device   = isset( $source['device'] ) ? sanitize_key( (string) $source['device'] ) : '';
		if ( ! in_array( $device, [ '', 'desktop', 'tablet', 'mobile' ], true ) ) {
			$device = '';
		}
		return [
			'period'   => $period,
			'popup_id' => $popup_id,
			'device'   => $device,
		];
	}

	public function clear_popup_events( int $popup_id ): void {
		global $wpdb;
		$t = $this->table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( $t, [ 'popup_id' => $popup_id ] );
	}

	public function handle_ajax_event(): void {
		// Buffer every byte that may leak before wp_send_json_* — any
		// stray PHP Warning/Notice from a host with `WP_DEBUG=1` or a
		// strict error handler would otherwise prepend non-JSON output
		// and corrupt the response (frontend then sees HTML/text where
		// it expected JSON, silently dropping events).
		$buf = ob_start();
		try {
			// Sem nonce de visitante: em página guardada em cache o código vencia e a contagem
			// parava em silêncio. A proteção é o limite por visitante e a conferência do popup.
			$popup_id   = absint( $_POST['popup_id'] ?? 0 );
			$event_type = sanitize_key( $_POST['event_type'] ?? '' );
			$page_url   = esc_url_raw( wp_unslash( $_POST['page_url'] ?? '' ) );
			$device     = sanitize_key( $_POST['device_type'] ?? '' );
			$valid      = [ 'impression','open','close','primary_click','secondary_click','image_click','conversion' ];

			if ( ! $popup_id || ! in_array( $event_type, $valid, true ) ) {
				$this->flush_and_die( false, 'invalid' );
			}

			// Rate limit: 1 evento do mesmo tipo por popup por IP por janela
			// (default 5s). Impede que visitantes (ou bots) inflem a tabela
			// de eventos em loop.
			$window = (int) apply_filters( 'mlpp_event_rate_limit_window', 5 );
			if ( $window > 0 && $this->is_rate_limited( $popup_id, $event_type, $window ) ) {
				$this->flush_and_die( false, 'rate_limited' );
			}

			if ( $this->ip_over_cap() || ! $this->popup_exists( $popup_id ) ) {
				$this->flush_and_die( false, 'rejected' );
			}

			$this->record( $popup_id, $event_type, $page_url, $device, (string) ( $_POST['variant_label'] ?? '' ) );
			$this->flush_and_die( true );
		} catch ( \Throwable $e ) {
			// Never let a foreground exception break the AJAX contract.
			error_log( '[ml-popup-pro] handle_ajax_event failed: ' . $e->getMessage() );
			$this->flush_and_die( false, 'server_error' );
		}
	}

	/**
	 * Drop any buffered output before delegating to WP's
	 * wp_send_json_*() so the response is always a single, clean JSON
	 * document. Keeps the handler safe against hosts where
	 * `WP_DEBUG=1` + strict error handler emit extra bytes.
	 */
	private function flush_and_die( bool $ok, string $message = '' ): void {
		if ( ob_get_level() > 0 ) {
			ob_clean();
		}
		if ( $ok ) {
			wp_send_json_success();
		}
		wp_send_json_error( $message );
	}

	/**
	 * Returns true when the same IP+popup+event has fired within the
	 * rate-limit window. Allows real visitors through (one event per N
	 * seconds) while blocking scripted floods.
	 */
	private function is_rate_limited( int $popup_id, string $event_type, int $window ): bool {
		$ip = $this->client_ip();
		if ( '' === $ip ) {
			return false;
		}
		$key  = 'mlpp_rl_' . md5( $ip . '|' . $popup_id . '|' . $event_type );
		$seen = get_site_transient( $key );
		if ( $seen ) {
			return true;
		}
		set_site_transient( $key, 1, $window );
		return false;
	}

	/** Teto por endereço (todos os popups somados), por minuto. */
	private function ip_over_cap(): bool {
		$ip  = $this->client_ip();
		$cap = (int) apply_filters( 'mlpp_event_ip_cap_per_minute', 120 );
		if ( '' === $ip || $cap < 1 ) {
			return false;
		}
		$key = 'mlpp_ip_' . md5( $ip . '|' . (int) floor( time() / MINUTE_IN_SECONDS ) );
		$n   = (int) get_site_transient( $key );
		if ( $n >= $cap ) {
			return true;
		}
		set_site_transient( $key, $n + 1, 2 * MINUTE_IN_SECONDS );
		return false;
	}

	private function popup_exists( int $popup_id ): bool {
		global $wpdb;
		$t = $wpdb->prefix . 'mlpp_popups';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t} WHERE id = %d", $popup_id ) );
	}

	/** Apaga eventos mais antigos que o prazo escolhido nas configurações (0 = nunca). */
	public function cleanup_old_events(): void {
		global $wpdb;
		$settings = get_option( 'mlpp_settings', [] );
		$months   = (int) ( $settings['retention_months'] ?? 24 );
		if ( $months < 1 ) {
			return;
		}
		$before = gmdate( 'Y-m-d H:i:s', current_time( 'timestamp' ) - $months * 30 * DAY_IN_SECONDS );
		$t      = $this->table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$t} WHERE created_at < %s LIMIT 20000", $before ) );
	}

	/**
	 * Best-effort client IP. Trusts REMOTE_ADDR by default; theme/addon
	 * can override via the `mlpp_client_ip` filter (e.g. behind a CDN).
	 */
	private function client_ip(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
		$ip = sanitize_text_field( $ip );
		/**
		 * Filters the client IP used for analytics rate limiting.
		 *
		 * @param string $ip Remote address from $_SERVER['REMOTE_ADDR'].
		 */
		$ip = (string) apply_filters( 'mlpp_client_ip', $ip );
		return $ip;
	}
}
