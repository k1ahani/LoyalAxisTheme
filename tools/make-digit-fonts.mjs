/**
 * Builds the two small fonts that show the digits 0-9 in their Persian or Arabic shape.
 * The text of the page keeps ordinary digits, so forms, scripts and payments are not affected.
 *
 *   node tools/make-digit-fonts.mjs persian <vazir.ttf>
 *   node tools/make-digit-fonts.mjs arabic <NotoSansArabic-Regular.ttf>
 *
 * Sources: Vazir by Saber Rastikerdar (SIL Open Font License 1.1) and Noto Sans Arabic (SIL Open Font
 * License 1.1). Vazir draws the Arabic digits in their Persian shape, so it cannot be used for both.
 */
import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';
import { fileURLToPath } from 'node:url';

const KINDS = {
	persian: [ 0x06F0, 'LA Digits Persian', 'SIL Open Font License 1.1. Digits of Vazir by Saber Rastikerdar.' ],
	arabic: [ 0x0660, 'LA Digits Arabic', 'SIL Open Font License 1.1. Digits of Noto Sans Arabic, The Noto Project Authors.' ],
};
const [ , , kind, source ] = process.argv;
if ( ! KINDS[ kind ] || ! source ) {
	console.error( 'Usage: node tools/make-digit-fonts.mjs persian|arabic <font.ttf>' );
	process.exit( 1 );
}
const out = path.join( path.dirname( fileURLToPath( import.meta.url ) ), '../assets/fonts' );
const font = fs.readFileSync( source );

const tables = {};
for ( let i = 0; i < font.readUInt16BE( 4 ); i++ ) {
	const at = 12 + i * 16;
	tables[ font.toString( 'latin1', at, at + 4 ) ] = font.subarray( font.readUInt32BE( at + 8 ), font.readUInt32BE( at + 8 ) + font.readUInt32BE( at + 12 ) );
}

/** Glyph index of a character, from the format 4 subtable. */
const glyphOf = ( code ) => {
	const { cmap } = tables;
	for ( let i = 0; i < cmap.readUInt16BE( 2 ); i++ ) {
		const sub = cmap.subarray( cmap.readUInt32BE( 4 + i * 8 + 4 ) );
		if ( sub.readUInt16BE( 0 ) !== 4 ) {
			continue;
		}
		const size = sub.readUInt16BE( 6 );
		for ( let s = 0; s < size; s += 2 ) {
			const start = sub.readUInt16BE( 16 + size + s );
			if ( code <= sub.readUInt16BE( 14 + s ) && code >= start ) {
				const delta = sub.readUInt16BE( 16 + size * 2 + s );
				const at = 16 + size * 3 + s;
				const range = sub.readUInt16BE( at );
				const glyph = range ? sub.readUInt16BE( at + range + ( code - start ) * 2 ) : code;
				return ( glyph + delta ) & 0xffff;
			}
		}
	}
	throw new Error( `No glyph for U+${ code.toString( 16 ) }` );
};

const long = tables.head.readInt16BE( 50 ) === 1;
const outline = ( glyph ) => {
	const at = ( i ) => long ? tables.loca.readUInt32BE( i * 4 ) : tables.loca.readUInt16BE( i * 2 ) * 2;
	return Buffer.from( tables.glyf.subarray( at( glyph ), at( glyph + 1 ) ) );
};
/** Calls back with the position of every glyph number a composite glyph refers to. */
const components = ( data, callback ) => {
	if ( ! data.length || data.readInt16BE( 0 ) >= 0 ) {
		return;
	}
	for ( let at = 10, flags = 0x20; flags & 0x20; ) {
		flags = data.readUInt16BE( at );
		callback( at + 2 );
		at += 4 + ( flags & 1 ? 4 : 2 ) + ( flags & 8 ? 2 : flags & 0x40 ? 4 : flags & 0x80 ? 8 : 0 );
	}
};
const metrics = ( glyph ) => {
	const count = tables.hhea.readUInt16BE( 34 );
	return tables.hmtx.subarray( Math.min( glyph, count - 1 ) * 4, Math.min( glyph, count - 1 ) * 4 + 4 );
};
const pad = ( buffer ) => Buffer.concat( [ buffer, Buffer.alloc( ( 4 - buffer.length % 4 ) % 4 ) ] );
const words = ( ...list ) => {
	const buffer = Buffer.alloc( list.length * 2 );
	list.forEach( ( value, i ) => buffer.writeUInt16BE( value & 0xffff, i * 2 ) );
	return buffer;
};

const build = ( zero, name, license ) => {
	const glyphs = [ 0, ...Array.from( { length: 10 }, ( _, i ) => glyphOf( zero + i ) ) ];
	const shapes = [ Buffer.alloc( 0 ) ];
	// The list grows while it is read: parts of composite glyphs are added at the end.
	for ( let i = 1; i < glyphs.length; i++ ) {
		const data = outline( glyphs[ i ] );
		components( data, ( at ) => {
			const part = data.readUInt16BE( at );
			if ( ! glyphs.includes( part, 1 ) ) {
				glyphs.push( part );
			}
			data.writeUInt16BE( glyphs.indexOf( part, 1 ), at );
		} );
		shapes.push( pad( data ) );
	}
	const loca = Buffer.alloc( ( shapes.length + 1 ) * 4 );
	shapes.reduce( ( offset, shape, i ) => {
		loca.writeUInt32BE( offset + shape.length, ( i + 1 ) * 4 );
		return offset + shape.length;
	}, 0 );

	const head = Buffer.from( tables.head );
	head.writeInt16BE( 1, 50 );
	head.writeUInt32BE( 0, 8 );
	const hhea = Buffer.from( tables.hhea );
	hhea.writeUInt16BE( glyphs.length, 34 );
	const maxp = Buffer.from( tables.maxp );
	maxp.writeUInt16BE( glyphs.length, 4 );
	const os2 = Buffer.from( tables[ 'OS/2' ] );
	os2.writeUInt16BE( 0x30, 64 );
	os2.writeUInt16BE( 0x39, 66 );
	const cmap = Buffer.concat( [
		words( 0, 1, 3, 1, 0, 12 ),
		words( 4, 32, 0, 4, 4, 1, 0, 0x39, 0xffff, 0, 0x30, 0xffff, 1 - 0x30, 1, 0, 0 ),
	] );
	const texts = [ [ 1, name ], [ 2, 'Regular' ], [ 4, name ], [ 6, name.replace( / /g, '' ) ], [ 13, license ] ];
	const strings = texts.map( ( [ , text ] ) => Buffer.from( text, 'utf16le' ).swap16() );
	let offset = 0;
	const records = texts.map( ( [ id ], i ) => {
		const record = words( 3, 1, 0x409, id, strings[ i ].length, offset );
		offset += strings[ i ].length;
		return record;
	} );
	const post = Buffer.alloc( 32 );
	post.writeUInt32BE( 0x00030000, 0 );

	const parts = {
		'OS/2': os2, cmap, glyf: Buffer.concat( shapes ), head, hhea, hmtx: Buffer.concat( glyphs.map( metrics ) ), loca, maxp,
		name: Buffer.concat( [ words( 0, texts.length, 6 + texts.length * 12 ), ...records, ...strings ] ), post,
	};
	const names = Object.keys( parts );
	const sum = ( buffer ) => {
		const data = pad( buffer );
		let total = 0;
		for ( let i = 0; i < data.length; i += 4 ) {
			total = ( total + data.readUInt32BE( i ) ) >>> 0;
		}
		return total;
	};

	// WOFF: a table directory followed by zlib-compressed tables.
	const directory = Buffer.alloc( names.length * 20 );
	const body = [];
	let at = 44 + directory.length;
	let sfnt = 12 + names.length * 16;
	names.forEach( ( tag, i ) => {
		const raw = parts[ tag ];
		const packed = zlib.deflateSync( raw, { level: 9 } );
		const data = packed.length < raw.length ? packed : raw;
		directory.write( tag, i * 20, 'latin1' );
		directory.writeUInt32BE( at, i * 20 + 4 );
		directory.writeUInt32BE( data.length, i * 20 + 8 );
		directory.writeUInt32BE( raw.length, i * 20 + 12 );
		directory.writeUInt32BE( sum( raw ), i * 20 + 16 );
		body.push( pad( data ) );
		at += pad( data ).length;
		sfnt += pad( raw ).length;
	} );
	const header = Buffer.alloc( 44 );
	header.write( 'wOFF', 0, 'latin1' );
	header.writeUInt32BE( 0x00010000, 4 );
	header.writeUInt32BE( at, 8 );
	header.writeUInt16BE( names.length, 12 );
	header.writeUInt32BE( sfnt, 16 );
	header.writeUInt16BE( 1, 20 );
	return Buffer.concat( [ header, directory, ...body ] );
};

const data = build( ...KINDS[ kind ] );
fs.writeFileSync( path.join( out, `digits-${ kind }.woff` ), data );
console.log( `digits-${ kind }.woff ${ data.length } bytes` );
