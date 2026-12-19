import { build } from 'esbuild';
import { mkdir, copyFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
const here = new URL('./',import.meta.url);
const out = new URL('../docs/live/',here);
await mkdir(new URL('8_4_28/',out),{recursive:true});
await copyFile(new URL('node_modules/@php-wasm/web-8-4/asyncify/8_4_28/php_8_4.wasm',here),new URL('8_4_28/php_8_4.wasm',out));
await build({entryPoints:[fileURLToPath(new URL('worker-entry.js',here))],outfile:fileURLToPath(new URL('php-worker.js',out)),bundle:true,format:'esm',platform:'browser',external:['node:*','events','worker_threads']});
