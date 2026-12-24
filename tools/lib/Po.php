<?php
/** Reads, writes and compiles gettext files for the release scripts. */
class Po {

	/** Function name => positions of msgid, plural and context. */
	const FUNCTIONS = array(
		'__' => array( 0 ), '_e' => array( 0 ), 'esc_html__' => array( 0 ), 'esc_html_e' => array( 0 ),
		'esc_attr__' => array( 0 ), 'esc_attr_e' => array( 0 ),
		'_x' => array( 0, null, 1 ), 'esc_html_x' => array( 0, null, 1 ), 'esc_attr_x' => array( 0, null, 1 ), '_ex' => array( 0, null, 1 ),
		'_n' => array( 0, 1 ), '_n_noop' => array( 0, 1 ), '_nx' => array( 0, 1, 3 ),
	);

	public static function scan( $root, $domain ) {
		$entries = array();
		$header  = file_get_contents( $root . '/style.css' );
		foreach ( array( 'Theme Name', 'Description' ) as $field ) {
			if ( preg_match( '/^' . $field . ':\s*(.+)$/m', $header, $m ) ) {
				self::add( $entries, trim( $m[1] ), null, null, 'style.css', $field . ' of the theme' );
			}
		}
		$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
		$paths = array();
		foreach ( $files as $file ) {
			$path = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) + 1 ) );
			if ( substr( $path, -4 ) === '.php' && ! preg_match( '#^(tools|docs|vendor|child-theme)/#', $path ) ) {
				$paths[] = $path;
			}
		}
		sort( $paths );
		foreach ( $paths as $path ) {
			self::scan_file( $root, $path, $domain, $entries );
		}
		return $entries;
	}

	private static function scan_file( $root, $path, $domain, &$entries ) {
		$tokens  = token_get_all( file_get_contents( $root . '/' . $path ) );
		$count   = count( $tokens );
		$comment = '';
		for ( $i = 0; $i < $count; $i++ ) {
			$token = $tokens[ $i ];
			if ( is_array( $token ) && $token[0] === T_COMMENT && stripos( $token[1], 'translators:' ) !== false ) {
				$comment = trim( $token[1], "/* \t\r\n" );
			}
			if ( $token === ';' ) {
				$comment = '';
			}
			if ( ! is_array( $token ) || $token[0] !== T_STRING || ! isset( self::FUNCTIONS[ $token[1] ] ) || ( $tokens[ $i + 1 ] ?? '' ) !== '(' ) {
				continue;
			}
			$args  = array( '' );
			$clean = array( true );
			$depth = 0;
			for ( $j = $i + 2; $j < $count; $j++ ) {
				$t = $tokens[ $j ];
				$n = count( $args ) - 1;
				if ( $t === ')' && $depth === 0 ) {
					break;
				}
				if ( $t === ',' && $depth === 0 ) {
					$args[]  = '';
					$clean[] = true;
				} elseif ( is_array( $t ) && $t[0] === T_CONSTANT_ENCAPSED_STRING ) {
					$body        = substr( $t[1], 1, -1 );
					$args[ $n ] .= $t[1][0] === "'" ? strtr( $body, array( "\\'" => "'", '\\\\' => '\\' ) ) : stripcslashes( $body );
				} elseif ( ! is_array( $t ) || $t[0] !== T_WHITESPACE ) {
					$depth      += $t === '(' ? 1 : ( $t === ')' ? -1 : 0 );
					$clean[ $n ] = false;
				}
			}
			$last = array_filter( $args, static function ( $a ) { return $a !== ''; } );
			$map  = self::FUNCTIONS[ $token[1] ];
			if ( end( $last ) !== $domain ) {
				continue;
			}
			if ( ! $clean[ $map[0] ] ) {
				fwrite( STDERR, "Not a plain string: $path:{$token[2]}\n" );
				continue;
			}
			self::add( $entries, $args[ $map[0] ], isset( $map[1] ) ? $args[ $map[1] ] : null, isset( $map[2] ) ? $args[ $map[2] ] : null, $path . ':' . $token[2], $comment );
			$comment = '';
		}
	}

	private static function add( &$entries, $id, $plural, $context, $ref, $comment ) {
		$key = ( $context === null ? '' : $context . "\4" ) . $id;
		if ( ! isset( $entries[ $key ] ) ) {
			$entries[ $key ] = array( 'id' => $id, 'plural' => null, 'context' => $context, 'str' => array(), 'refs' => array(), 'comment' => '' );
		}
		$entries[ $key ]['refs'][] = $ref;
		$entries[ $key ]['plural'] = $plural !== null ? $plural : $entries[ $key ]['plural'];
		$entries[ $key ]['comment'] = $entries[ $key ]['comment'] ?: $comment;
	}

	public static function read( $file ) {
		$entries = array();
		foreach ( preg_split( "/\n\s*\n/", str_replace( "\r", '', file_get_contents( $file ) ) ) as $block ) {
			$entry = array( 'id' => null, 'plural' => null, 'context' => null, 'str' => array(), 'refs' => array(), 'comment' => '' );
			$at    = null;
			foreach ( explode( "\n", $block ) as $line ) {
				if ( preg_match( '/^(msgctxt|msgid_plural|msgid|msgstr)(?:\[(\d+)\])?\s+"(.*)"$/', $line, $m ) ) {
					$at = array( $m[1], (int) $m[2] );
					$text = stripcslashes( $m[3] );
				} elseif ( preg_match( '/^"(.*)"$/', $line, $m ) ) {
					$text = stripcslashes( $m[1] );
				} else {
					continue;
				}
				$field = array( 'msgctxt' => 'context', 'msgid' => 'id', 'msgid_plural' => 'plural' )[ $at[0] ] ?? null;
				if ( $field ) {
					$entry[ $field ] .= $text;
				} else {
					$entry['str'][ $at[1] ] = ( $entry['str'][ $at[1] ] ?? '' ) . $text;
				}
			}
			if ( $entry['id'] !== null && $entry['id'] !== '' ) {
				$entries[ ( $entry['context'] === null ? '' : $entry['context'] . "\4" ) . $entry['id'] ] = $entry;
			}
		}
		return $entries;
	}

	private static function quote( $text ) {
		return '"' . strtr( $text, array( '\\' => '\\\\', '"' => '\\"', "\n" => '\\n', "\t" => '\\t' ) ) . '"';
	}

	public static function headers( $extra ) {
		return $extra + array(
			'MIME-Version'              => '1.0',
			'Content-Type'              => 'text/plain; charset=UTF-8',
			'Content-Transfer-Encoding' => '8bit',
			'X-Domain'                  => 'loyalaxis',
		);
	}

	public static function write( $file, $entries, $headers ) {
		$out = "msgid \"\"\nmsgstr \"\"\n";
		foreach ( self::headers( $headers ) as $name => $value ) {
			$out .= self::quote( "$name: $value\n" ) . "\n";
		}
		foreach ( $entries as $e ) {
			$out .= "\n" . ( $e['comment'] ? '#. ' . $e['comment'] . "\n" : '' );
			foreach ( $e['refs'] as $ref ) {
				$out .= "#: $ref\n";
			}
			$out .= $e['context'] !== null ? 'msgctxt ' . self::quote( $e['context'] ) . "\n" : '';
			$out .= 'msgid ' . self::quote( $e['id'] ) . "\n";
			if ( $e['plural'] !== null ) {
				$out .= 'msgid_plural ' . self::quote( $e['plural'] ) . "\n";
				$out .= 'msgstr[0] ' . self::quote( $e['str'][0] ?? '' ) . "\nmsgstr[1] " . self::quote( $e['str'][1] ?? '' ) . "\n";
			} else {
				$out .= 'msgstr ' . self::quote( $e['str'][0] ?? '' ) . "\n";
			}
		}
		file_put_contents( $file, $out );
	}

	/** Writes a .mo file. Strings without a translation are left out. */
	public static function compile( $file, $entries, $headers ) {
		$head = '';
		foreach ( self::headers( $headers ) as $name => $value ) {
			$head .= "$name: $value\n";
		}
		$pairs = array( '' => $head );
		foreach ( $entries as $key => $e ) {
			if ( ( $e['str'][0] ?? '' ) !== '' ) {
				$pairs[ $key . ( $e['plural'] !== null ? "\0" . $e['plural'] : '' ) ] = implode( "\0", $e['str'] );
			}
		}
		ksort( $pairs, SORT_STRING );
		$count = count( $pairs );
		$at    = 28 + 16 * $count;
		$index = array( '', '' );
		$data  = '';
		foreach ( array( array_map( 'strval', array_keys( $pairs ) ), array_values( $pairs ) ) as $n => $texts ) {
			foreach ( $texts as $text ) {
				$index[ $n ] .= pack( 'VV', strlen( $text ), $at + strlen( $data ) );
				$data        .= $text . "\0";
			}
		}
		file_put_contents( $file, pack( 'V7', 0x950412de, 0, $count, 28, 28 + 8 * $count, 0, $at ) . $index[0] . $index[1] . $data );
	}
}
