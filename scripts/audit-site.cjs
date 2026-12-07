#!/usr/bin/env node
/* Run against a LOCAL test WP instance, never a live customer database.
 * NODE_PATH=/path/to/node_modules node scripts/audit-site.cjs
 * Dependencies: playwright-core, @sparticuz/chromium, axe-core.
 * UI submissions are intercepted; real REST tests use invalid payloads only.
 */
const {chromium: pw} = require('playwright-core');
const chromiumModule = require('@sparticuz/chromium');
const chromium = chromiumModule.default || chromiumModule;
const assert = require('node:assert/strict');
const fs = require('node:fs');
const base = process.env.DCS_TEST_URL || 'http://127.0.0.1:8080';
const results = [];
const check = (name, value) => { results.push({ name, pass: Boolean(value) }); assert(value, name); };
(async () => {
 const browser = await pw.launch({args: chromium.args, executablePath: process.env.CHROMIUM_PATH || await chromium.executablePath(), headless:true});
 try {
  const page = await browser.newPage({viewport:{width:1440,height:1000},reducedMotion:'reduce'});
  const errors=[];const badResources=[];const assetURLs=new Set();
  page.on('pageerror', e=>errors.push(e.message));
  page.on('response', r=>{if(r.url().startsWith(base)&&r.status()>=400&&!r.url().includes('/wp-json/'))badResources.push([r.status(),r.url()]);});
  await page.goto(base,{waitUntil:'networkidle'});
  const routes=await page.evaluate(()=>['/','/projects/','/services/',...Object.values(DCS_PROJECTS).map(x=>new URL(x.permalink).pathname),...Object.values(DCS_CONFIG.services).map(x=>new URL(x.permalink).pathname)]);
  for(const route of routes){
   const res=await page.goto(base+route,{waitUntil:'networkidle'});
   check('HTTP 200 '+route,res.status()===200);
   (await page.evaluate(()=>[...document.querySelectorAll('img[src], source[src], script[src], link[rel=stylesheet]')].map(e=>e.src||e.href).filter(Boolean))).filter(url=>url.startsWith(base)).forEach(url=>assetURLs.add(url));
   check('single H1 '+route,await page.locator('h1').count()===1);
   check('image alternative attributes '+route,await page.locator('img:not([alt])').count()===0);
   const ids=await page.evaluate(()=>{const ids=[...document.querySelectorAll('[id]')].map(e=>e.id);return ids.length===new Set(ids).size;});check('unique IDs '+route,ids);
   const missing=await page.evaluate(()=>[...document.querySelectorAll('a[href^="#"]')].map(a=>a.getAttribute('href')).filter(h=>h.length>1&&!document.getElementById(decodeURIComponent(h.slice(1)))));check('local fragments '+route,missing.length===0);
   await page.addScriptTag({path:require.resolve('axe-core/axe.min.js')});
   const violations=await page.evaluate(async()=>{const r=await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa']}});return r.violations.map(v=>({id:v.id,targets:v.nodes.map(n=>n.target)}));});
   if(violations.length)console.error(route,JSON.stringify(violations));check('axe WCAG A/AA '+route,violations.length===0);
  }
  for(const url of assetURLs){const response=await page.request.get(url);check('local asset '+new URL(url).pathname,response.ok());}
  check('no failed local resources',badResources.length===0);
  const notFound=await page.request.get(base+'/audit-nonexistent-page-7654321/');check('missing page returns 404',notFound.status()===404);
  // Regression: malformed saved settings must not abort the script.
  for(const pref of ['null','[]','"invalid"','{bad json']){
   const p=await browser.newPage();const errs=[];p.on('pageerror',e=>errs.push(e.message));await p.addInitScript(value=>localStorage.setItem('dcs_a11y_v1',value),pref);await p.goto(base,{waitUntil:'networkidle'});check('safe saved preferences '+pref,errs.length===0);await p.close();
  }
  await page.goto(base,{waitUntil:'networkidle'});await page.emulateMedia({reducedMotion:'no-preference'});await page.reload({waitUntil:'networkidle'});await page.emulateMedia({reducedMotion:'reduce'});await page.waitForTimeout(100);check('live OS reduced-motion pauses hero',await page.locator('#heroReel').evaluate(e=>e.classList.contains('is-paused')));
  await page.locator('[data-reel-goto="0"]').focus();await page.keyboard.press('ArrowRight');check('hero arrow navigation',await page.locator('[data-reel-goto="1"]').getAttribute('aria-selected')==='true');await page.keyboard.press('End');check('hero End navigation',await page.locator('[data-reel-goto="3"]').getAttribute('aria-selected')==='true');
  // No real valid submissions: these browser requests are fulfilled in memory.
  let posts=0;await page.route('**/wp-json/dcs/v1/quote',async route=>{posts++;await new Promise(r=>setTimeout(r,350));await route.fulfill({status:422,contentType:'application/json',body:JSON.stringify({message:'Test validation response'})});});
  await page.locator('#q-name').fill('Audit Test');await page.locator('#q-email').fill('audit@example.invalid');await page.locator('#q-phone').fill('1234567890');
  await page.evaluate(()=>{const form=document.querySelector('#quoteForm');form.requestSubmit();form.requestSubmit();});await page.waitForFunction(()=>!document.querySelector('#formAlert').hidden);check('only one quote in flight',posts===1);check('validation error visible',await page.locator('#formAlert').isVisible());check('submit unlocked after error',await page.locator('#quoteSubmit').isEnabled());
  let waitlistPosts=0;
  await page.route('**/wp-json/dcs/v1/waitlist',async route=>{waitlistPosts++;await new Promise(r=>setTimeout(r,350));await route.fulfill({status:422,contentType:'application/json',body:JSON.stringify({message:'Test waitlist validation response'})});});
  await page.locator('[data-waitlist]').first().click();
  await page.locator('#wl-name').fill('Audit Test');await page.locator('#wl-email').fill('audit@example.invalid');
  await page.evaluate(()=>{const form=document.querySelector('#waitlistForm');form.dispatchEvent(new Event('submit',{bubbles:true,cancelable:true}));form.dispatchEvent(new Event('submit',{bubbles:true,cancelable:true}));});
  await page.waitForFunction(()=>!document.querySelector('#wlAlert').hidden);
  check('only one waitlist request in flight',waitlistPosts===1);check('waitlist unlocked after error',await page.locator('#wlSubmit').isEnabled());
  // Actual endpoint rejection paths; never submit a valid inquiry.
  const nonceResponse=await page.request.get(base+'/wp-json/dcs/v1/nonce');check('nonce uncached',/no-store/.test(nonceResponse.headers()['cache-control']||''));const {nonce}=await nonceResponse.json();
  const rejected=await page.request.post(base+'/wp-json/dcs/v1/quote',{data:{}});check('missing nonce rejected',rejected.status()===403);
  const invalid=await page.request.post(base+'/wp-json/dcs/v1/quote',{headers:{'X-DCS-Nonce':nonce},data:{name:'',email:'not-an-email',phone:''}});check('invalid quote rejected',invalid.status()===422);
  const waitlist=await page.request.post(base+'/wp-json/dcs/v1/waitlist',{headers:{'X-DCS-Nonce':nonce},data:{name:'',email:'',topic:''}});check('invalid waitlist rejected',waitlist.status()===422);
  check('no page JavaScript exceptions',errors.length===0);
  console.log(JSON.stringify({checks:results.length,results},null,2));
 } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
