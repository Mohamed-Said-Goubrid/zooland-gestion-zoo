import { PHP, loadPHPRuntime } from '@php-wasm/universal';
import * as loader from './node_modules/@php-wasm/web-8-4/asyncify/php_8_4.js';
let php;
let queue = Promise.resolve();
const base = new URL('./', import.meta.url);
function fromBase64(s) {
  return Uint8Array.from(atob(s), c => c.charCodeAt(0));
}
function toBase64(bytes) {
  let text = '';
  for (let i = 0; i < bytes.length; i += 8192) {
    text += String.fromCharCode(...bytes.subarray(i, i + 8192));
  }
  return btoa(text);
}
async function request(data) {
  php.writeFile('/app/request.json', JSON.stringify(data));
  const result = await php.run({code:"<?php define('ZOOLAND_BRIDGE', true); require '/app/api.php';"});
  if (result.exitCode !== 0) throw new Error('PHP ne répond pas.');
  try { return JSON.parse(result.text); }
  catch { throw new Error('La réponse de PHP est illisible.'); }
}
async function boot(saved) {
  php = new PHP(await loadPHPRuntime(loader));
  php.mkdirTree('/app');
  for (const name of ['api.php', 'catalog.json', 'seed.sql']) {
    const response = await fetch(new URL(name, base));
    if (!response.ok) throw new Error('Chargement impossible.');
    php.writeFile('/app/' + name, await response.text());
  }
  if (saved) php.writeFile('/app/zooland.sqlite', fromBase64(saved));
  let state = await request({action:'state'});
  if (!state.ok && saved) {
    php.unlink('/app/zooland.sqlite');
    state = await request({action:'state'});
  }
  return state;
}
self.onmessage = ({data}) => {
  queue = queue.then(async () => {
    if (data.type === 'init') {
      self.postMessage({id:data.id, state:await boot(data.saved)});
    } else if (data.type === 'reset') {
      if (php.fileExists('/app/zooland.sqlite')) php.unlink('/app/zooland.sqlite');
      self.postMessage({id:data.id, state:await request({action:'state'})});
    } else {
      const state = await request(data.request);
      let saved;
      if (state.ok && data.request.action !== 'state') {
        saved = toBase64(php.readFileAsBuffer('/app/zooland.sqlite'));
      }
      self.postMessage({id:data.id, state, saved});
    }
  }).catch(error => self.postMessage({id:data.id, error:String(error.message || error)}));
};
