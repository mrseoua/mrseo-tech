'use strict';
const base='https://mrseo.tech';
const pause = ms=>new Promise(resolve=>setTimeout(resolve,ms));
async function get(url, headers={}) {
  const r=await fetch(url,{headers,redirect:'manual',signal:AbortSignal.timeout(14000)});
  if(r.status===429) {
    const raw=r.headers.get('retry-after');
    const delay=raw && /^\d+$/.test(raw)?Number(raw)*1000:raw?Date.parse(raw)-Date.now():6500;
    if(!Number.isFinite(delay)||delay>30000) throw Error('HTTP 429 retry budget');
    await pause(Math.max(1500,delay));
    const retry=await fetch(url,{headers,redirect:'manual',signal:AbortSignal.timeout(14000)});
    if(retry.status===429) throw Error('HTTP 429 persisted');
    return retry;
  }
  return r;
}
function format(r, path, encoding, visit) {
  const h=r.headers;
  const age=Number(h.get('age'));
  console.log('CACHE',JSON.stringify({path,encoding,visit,status:r.status,servedEncoding:h.get('content-encoding'),
    vary:h.get('vary')?.split(',').map(x=>x.trim().toLowerCase()).filter(x=>['accept-encoding','cookie','user-agent','origin'].includes(x))||[],
    cacheControl:h.get('cache-control')?.toLowerCase().match(/(?:private|public|no-cache|no-store|immutable|must-revalidate|(?:s-)?max-age=\d+)/g)||[],
    expires:!!h.get('expires'),etag:!!h.get('etag'),modified:!!h.get('last-modified'),
    age:h.has('age')&&Number.isFinite(age)?age:null,
    cacheMarkers:['x-cache','x-litespeed-cache','cf-cache-status'].map(n=>h.get(n)?.match(/\b(hit|miss|bypass|dynamic|expired|revalidated|stale)\b/i)?.[1]||null),
    hasCookie:h.has('set-cookie')}));
}
async function dns(provider,url,name) {
  const r=await get(url,{accept:'application/dns-json'});
  const result=await r.json();
  const txt=(result.Answer||[]).filter(a=>a.type===16).map(a=>a.data.replace(/"\s+"/g,'').replace(/^"|"$/g,''));
  const spf=txt.filter(t=>/^v=spf1\b/i.test(t)).map(t=>t.split(/\s+/).slice(1).map(token=>{
    let word = token.replace(/^[+~-?]/,'').split(/[:=/]/)[0];
    if(!/^(all|a|mx|ip4|ip6|exists|include|redirect|ptr|exp)$/i.test(word))word='other';
    return word.toLowerCase();
  }));
  const dmarc=txt.filter(t=>/^v=DMARC1\b/i.test(t)).map(t=>t.match(/(?:^|;)\s*p=(none|quarantine|reject)/i)?.[1]||'unspecified');
  console.log('DNSCONFIRM',JSON.stringify({provider,name,status:result.Status,spf,dmarc}));
}

(async()=>{
  await Promise.all(['mrseo.tech','_dmarc.mrseo.tech'].flatMap(name=>[
    dns('Google','https://dns.google/resolve?type=TXT&name='+name,name),
    dns('Cloudflare','https://cloudflare-dns.com/dns-query?type=TXT&name='+name,name),
  ]));
  for(const [path,encodings] of [
    ['/',['br','gzip','identity']],['/contact/',['br','br']],['/pl/contact/',['br','br']],
    ['/md-ru/contact/',['br','br']],['/wp-content/themes/mrseo-tech/assets/site.js',['br','gzip','br']],
    ['/wp-content/themes/mrseo-tech/assets/contact-ui.css',['br','gzip','br']],
  ]) {
    for(const [i,encoding] of encodings.entries()) {
      const result=await get(base+path,{'accept-encoding':encoding});
      format(result,path,encoding,i+1);
      await result.arrayBuffer();
      await pause(1200);
    }
  }
})().catch(e=>{console.error('Supplemental read-only probe stopped:',e.message.replace(/https?:\/\/[^\s]+/g,'[URL]'));process.exitCode=1;});
