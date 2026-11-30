'use strict';
// Conservative PR browser scope. No unknown PHP or routing changes are treated as isolated.
const {execFileSync}=require('node:child_process');
const fs=require('node:fs');
const assert=require('node:assert/strict');
const root='wp-content/themes/mrseo-tech/inc/';
const core=['uk','ru','en','pl','de'];
const eu=['fr','it','es','nl','ro','cs','pt','sv','da','fi','hu','sk','el','bg','hr'];
const full=()=>[0,1,2,3].map(shard=>({shard,locales:'all'}));
const fields=new Set(['title','description','desc','headline','hero','lead','pains','benefits','result','faq','sectionTitle','ctaTitle','ctaLead','button','scenelabel','intro','introText','focus','problems','outcomes','process','example','risk','cta','solutions','verification','capabilities','workflow']);
const eq=(a,b)=>JSON.stringify(a)===JSON.stringify(b);
function stringsOnly(a,b){
 if(eq(a,b))return true;
 if(typeof a==='string'&&typeof b==='string'){
  // Prevent treating changed links, markup or asset references as text-only.
  return !/[<>]|https?:\/\/|(?:^|\s)\/[^\s]|\.(?:php|js|css|svg|png|webp)\b/i.test(a+b);
 }
 return Array.isArray(a)&&Array.isArray(b)&&a.length===b.length&&a.every((x,i)=>stringsOnly(x,b[i]));
}
function record(a,b){
 if(!a||!b||typeof a!=='object'||typeof b!=='object'||Array.isArray(a)||Array.isArray(b)||!eq(Object.keys(a),Object.keys(b)))return false;
 return Object.keys(a).every(k=>eq(a[k],b[k])||(fields.has(k)&&stringsOnly(a[k],b[k])));
}
function records(a,b){
 return a&&b&&eq(Object.keys(a),Object.keys(b))&&Object.keys(a).every(k=>record(a[k],b[k]));
}
function unpack(s,marker){
 const start="<<<'"+marker+"'\n",end='\n'+marker+';';
 const i=s.indexOf(start),j=s.indexOf(end,i+start.length);
 if(i<0||j<0||s.indexOf(start,i+1)>=0)return null;
 return {shell:s.slice(0,i+start.length)+s.slice(j),data:JSON.parse(s.slice(i+start.length,j))};
}
function isolate(path,oldText,newText){
 if(!path.startsWith(root))return null;
 const name=path.slice(root.length);
 const n=name.match(/^en-gb-services-part([1-5])\.php$/);
 const marker=n?'MRSEO_GB_PART'+n[1]:({'uk-market-core-content.php':'MRSEO_UK_CORE','uk-market-content.php':'MRSEO_UK_MARKET','development-content.php':'MRSEO_DEV_DATA','international-content.php':'MRSEO_INT_DATA'})[name];
 if(!marker)return null;
 const a=unpack(oldText,marker),b=unpack(newText,marker);
 if(!a||!b||a.shell!==b.shell)return null;
 if(n||marker==='MRSEO_UK_CORE'||marker==='MRSEO_UK_MARKET')return records(a.data,b.data)?['en']:null;
 if(marker==='MRSEO_INT_DATA'){
  if(!eq(Object.keys(a.data),Object.keys(b.data))||!eq(a.data.ui,b.data.ui))return null;
  if(!eq(Object.keys(a.data.pages),Object.keys(b.data.pages)))return null;
  const changed=Object.keys(a.data.pages).filter(k=>!eq(a.data.pages[k],b.data.pages[k]));
  return changed.every(k=>['pl','de'].includes(k)&&records(a.data.pages[k],b.data.pages[k]))?changed:null;
 }
 if(!eq(Object.keys(a.data),Object.keys(b.data)))return null;
 const changed=Object.keys(a.data).filter(k=>!eq(a.data[k],b.data[k]));
 return changed.every(k=>core.includes(k)&&record(a.data[k],b.data[k]))?changed:null;
}
function matrix(changes,read){
 const selected=new Set();
 try{
  for(const [status,path] of changes){
   if(path.startsWith('docs/'))continue;
   if(status!=='M')return full();
   const affected=isolate(path,read('base',path),read('head',path));
   if(!affected)return full();
   for(const locale of affected)selected.add(locale);
  }
 }catch(err){console.error('Scope fallback:',err.message);return full();}
 if(!selected.size)return full();
 const rows=new Map();
 for(const locale of selected){
  const shard=core.includes(locale)?3:eu.indexOf(locale)%3;
  if(!rows.has(shard))rows.set(shard,[]);
  rows.get(shard).push(locale);
 }
 return [...rows].map(([shard,locales])=>({shard,locales:locales.sort().join(',')}));
}
function selfTest(){
 const path=root+'en-gb-services-part1.php';
 const make=(d,tail='')=>"<?php\n<<<'MRSEO_GB_PART1'\n"+JSON.stringify(d)+'\nMRSEO_GB_PART1;'+tail;
 const a=make({slug:{lead:'Old',related:[['seo','SEO']]}}),b=make({slug:{lead:'New',related:[['seo','SEO']]}});
 const check=(changes,x=a,y=b)=>matrix(changes,(side)=>side==='base'?x:y);
 assert.deepEqual(check([['M',path]]),[{shard:3,locales:'en'}]);
 assert.deepEqual(check([['M',path],['M','docs/PROJECT-HANDOFF.md']]),[{shard:3,locales:'en'}]);
 for(const change of [[['D',path]],[['A',path]],[['M',path],['M','wp-content/themes/mrseo-tech/functions.php']],[['M','unknown.php']],[['R100',path]]])assert.deepEqual(check(change),full());
 assert.deepEqual(check([['M',path]],a,make({slug:{lead:'New',related:[['ads','SEO']]}})),full());
 assert.deepEqual(check([['M',path]],a,b+' code'),full());
 assert.deepEqual(check([['M',path]],a,make({newSlug:{lead:'New',related:[['seo','SEO']]}})),full());
 assert.deepEqual(check([['M',path]],a,make({slug:{lead:'<a href="/new">New</a>',related:[['seo','SEO']]}})),full());
 assert.deepEqual(matrix([],()=>''),full());
}
selfTest();
if(process.argv.includes('--self-test')){console.log('Locale scope classifier tests PASS');process.exit(0);}
let rows=full();
try{
 const base=process.env.MRSEO_BASE_SHA;
 if(!/^[a-f0-9]{40}$/.test(base||''))throw Error('missing base SHA');
 const tokens=execFileSync('git',['diff','--name-status','--no-renames','-z',base,'HEAD'],{encoding:'utf8'}).split('\0').filter(Boolean);
 if(tokens.length%2)throw Error('unexpected git diff');
 const changes=[];for(let i=0;i<tokens.length;i+=2)changes.push([tokens[i],tokens[i+1]]);
 rows=matrix(changes,(side,path)=>execFileSync('git',['show',(side==='base'?base:'HEAD')+':'+path],{encoding:'utf8'}));
}catch(e){console.error('Full browser scope:',e.message);}
console.log('Browser scope: '+JSON.stringify(rows));
fs.appendFileSync(process.env.GITHUB_OUTPUT,'matrix='+JSON.stringify({include:rows})+'\n');
