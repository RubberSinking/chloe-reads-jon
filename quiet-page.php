<?php
if (isset($_GET['source'])) {
    $index = file_get_contents(__DIR__ . '/index.php');
    if (preg_match('~href="([^"]*/2010/07/new-readability-bookmarklets-for.html)"~', $index, $m)) {
        header('Location: ' . html_entity_decode($m[1]), true, 302); exit;
    }
    http_response_code(503);
    echo 'Source unavailable. Please return to the collection and try again.'; exit;
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f4efe4">
<title>The Quiet Page</title>
<style>
@font-face{font-family:Quarterly;src:url('assets/scripture-reader.ttf') format('truetype');font-display:swap}
:root{--paper:#f4efe4;--ink:#2e332d;--muted:#626557;--red:#8d342e;--green:#315e4a;--rule:#bdb8a6;--sheet:#fffdf7;--size:21px;--measure:64ch;--leading:1.75;--reader:Quarterly,Georgia,serif}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:var(--paper);color:var(--ink);font:16px/1.55 system-ui,sans-serif;scrollbar-color:var(--green) var(--paper)}
::selection{background:var(--red);color:#fffdf7}
a{color:var(--red);text-underline-offset:4px}a:hover{color:var(--green)}
button,input,textarea,select{font:inherit}button,summary,select{cursor:pointer;touch-action:manipulation}
button{min-height:46px;border:1px solid var(--rule);padding:10px 15px;border-radius:4px;background:var(--sheet);color:var(--ink)}
button:hover{border-color:var(--green);background:var(--paper)}
button:disabled{opacity:.5;cursor:not-allowed}
:focus-visible{outline:3px solid var(--red);outline-offset:4px}
input,textarea{accent-color:var(--green);caret-color:var(--red)}
input[type=range]{width:100%;min-height:44px}
input[type=checkbox]{width:20px;height:20px;flex:none}
textarea,input[type=text]{width:100%;padding:12px;border:1px solid var(--rule);border-radius:4px;background:var(--sheet);color:var(--ink)}
textarea{resize:vertical;min-height:190px;line-height:1.6}
.wrap{max-width:1350px;margin:auto;padding:24px 36px 50px}
nav{display:flex;justify-content:space-between;gap:16px;font-size:14px;border-bottom:1px solid var(--rule);padding-bottom:16px}
nav span{color:var(--muted)}
header{display:flex;justify-content:space-between;align-items:end;gap:28px;padding:28px 0 24px}
h1{font:500 clamp(40px,6vw,76px)/1 Quarterly,Georgia,serif;margin:0;letter-spacing:-.025em;text-wrap:balance}
.intro{max-width:46ch;margin:12px 0 0;color:var(--muted)}
.switch{display:flex;flex-direction:column;align-items:end;gap:5px;min-width:210px}
.primary{background:var(--green);color:#fffdf7;border-color:var(--green);font-weight:650}
.primary:hover{background:#214a37;color:#fffdf7}
.switch small{font-size:12px;color:var(--muted)}
.layout{display:grid;grid-template-columns:minmax(0,1fr) 258px;align-items:start;gap:32px}
.magazine{background:var(--sheet);border:1px solid var(--rule);padding:24px;min-width:0}
.masthead{font:500 26px/1.2 Quarterly,Georgia,serif;border-bottom:3px double var(--ink);padding-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:14px}
.masthead small{font:11px/1.2 system-ui,sans-serif;letter-spacing:.06em;text-transform:uppercase;text-align:right}
.promo{background:#efd1a7;color:#5b3321;text-align:center;padding:10px;margin:16px 0;font-size:13px}
.article-layout{display:grid;grid-template-columns:minmax(0,1fr) 130px;gap:20px}
article{min-width:0;width:100%;margin:0 auto;font:var(--size)/var(--leading) var(--reader);color:var(--article-ink,var(--ink))}
article h2{font:500 clamp(30px,3.8vw,49px)/1.08 Quarterly,Georgia,serif;margin:22px 0 12px;text-wrap:balance}
.byline{font-size:12px;color:var(--article-muted,var(--muted));margin:0 0 20px}
.story{font:var(--size)/var(--leading) var(--reader);overflow-wrap:anywhere}
.story p{margin:0 0 1.15em}.story p:first-child::first-letter{font-size:1.4em;color:var(--article-accent,var(--red))}
figure{margin:0 0 22px}figure img{display:block;width:100%;height:auto;aspect-ratio:3/2;object-fit:cover}
figcaption{font:12px/1.5 system-ui,sans-serif;color:var(--article-muted,var(--muted));margin-top:8px}
.gossip{font-size:12px;border-top:1px solid var(--rule);margin-top:23px}
.gossip h3{font-size:13px;margin:12px 0}.gossip p{border-bottom:1px solid var(--rule);padding-bottom:15px}
.interruption{font:14px/1.5 system-ui,sans-serif;padding:15px;background:#e6dfcf;margin:22px 0;color:#61513c}
.controls{border-top:3px double var(--ink);padding-top:14px}
.controls h2{font:500 27px/1.1 Quarterly,Georgia,serif;margin:0 0 10px}
.controls p{font-size:14px;color:var(--muted);margin:0 0 20px}
fieldset{border:0;padding:0;margin:0 0 23px;min-width:0}
legend{padding:0;margin-bottom:8px;font-size:13px;font-weight:700}
.segment{display:flex;gap:6px;flex-wrap:wrap}
.segment button{flex:1;padding:8px;min-width:60px;font-size:14px}
.segment button[aria-pressed=true]{background:var(--ink);color:var(--sheet);border-color:var(--ink)}
.slider-label{display:flex;justify-content:space-between;font-size:13px;font-weight:650}
output{font-variant-numeric:tabular-nums;font-weight:400}
.check{display:flex;align-items:center;gap:10px;font-size:14px;min-height:46px}
.controls .download{width:100%;margin-top:12px}
#status{min-height:44px;font-size:13px;color:var(--green);margin:12px 0 0}
.quiet .magazine{background:var(--article-paper,#fffdf7)}
.quiet .clutter{display:none}
.quiet .article-layout{display:block}
.quiet .masthead{font-size:19px;border-bottom:1px solid var(--article-rule,var(--rule));color:var(--article-muted,var(--muted))}
.quiet article{max-width:var(--measure)}
.quiet article h2{margin-top:30px}
.quiet .magazine{padding:24px clamp(18px,4vw,54px) 30px}
.quiet[data-tone=night]{--article-paper:#232e2b;--article-ink:#f2eddd;--article-muted:#c0c6b7;--article-accent:#efba96;--article-rule:#626f64}
.quiet[data-tone=day]{--article-paper:#ffffff;--article-ink:#252d2c;--article-muted:#5d6561;--article-accent:#8d342e}
.quiet[data-face=sans]{--reader:system-ui,sans-serif}
.no-picture figure{display:none}
.import{max-width:850px;margin:40px 0 0;border-top:1px solid var(--rule)}
summary{font:500 29px/1.3 Quarterly,Georgia,serif;padding:18px 0;min-height:52px}
.import p{font-size:14px;color:var(--muted);max-width:64ch}
.import label{display:block;font-size:14px;margin:16px 0 8px;font-weight:650}
.import-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}
#import-status{min-height:24px;color:var(--red)}
footer{border-top:1px solid var(--rule);margin-top:35px;padding-top:20px;color:var(--muted);font-size:13px;max-width:85ch}
@media(min-width:900px){.controls{position:sticky;top:20px}}
@media(max-width:760px){.wrap{padding:16px 16px 36px}nav{font-size:12px}nav span{max-width:150px;text-align:right}header{display:block;padding-top:22px}.switch{margin-top:20px;align-items:start}.switch button{width:100%}.layout{grid-template-columns:1fr;gap:28px}.magazine{padding:16px}.article-layout{grid-template-columns:minmax(0,1fr) 76px;gap:14px}.gossip{font-size:11px}.gossip h3{font-size:11px}.masthead{font-size:23px}.masthead small{font-size:9px}.story{font-size:var(--size)}.controls{padding-top:20px;display:grid;grid-template-columns:1fr 1fr;column-gap:22px}.controls h2,.controls>p,.controls>.check,.controls>.download,#status{grid-column:1/-1}.controls>p{margin-bottom:16px}.quiet .magazine{padding:18px}.import{margin-top:28px}}
@media(max-width:360px){.controls{display:block}.article-layout{display:block}.gossip{display:grid;grid-template-columns:1fr 1fr;gap:0 14px}.gossip h3{grid-column:1/-1}.masthead{font-size:20px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
@media print{nav,header,.controls,.import,footer,.clutter{display:none!important}.wrap,.magazine{padding:0!important;border:0}.layout{display:block}.article-layout{display:block}article{color:#111!important}body,.magazine{background:white!important}}
</style>
</head>
<body data-tone="paper" data-face="serif">
<div class="wrap">
<nav aria-label="Page"><a href="./">Chloe Reads Jon</a><span>A little experiment in reading comfort</span></nav>
<header><div><h1>The Quiet Page</h1><p class="intro">One story. Far too much around it. Give the words a little room to breathe.</p></div><div class="switch"><button id="quiet" class="primary" aria-pressed="false">Quiet this page</button><small id="mode-note">Start with the wonderfully noisy edition.</small></div></header>
<main>
<div class="layout">
<section class="magazine" aria-label="Reading preview">
<div class="masthead"><span>The Small Hours</span><small>Fictional magazine<br>November edition</small></div>
<div class="promo clutter">THE BIG LITTLE SALE · Subscribe to seventeen newsletters you didn't ask for.</div>
<div class="article-layout">
<article aria-labelledby="story-title">
<h2 id="story-title">The tram that waited for the tide</h2>
<p class="byline" id="byline">An original miniature story by Chloe · made for this experiment</p>
<figure id="picture"><img src="assets/quiet-page-tram.webp" width="1200" height="800" alt="A red book tram crosses a stone bridge above a green inlet, with cedars and a gull on its roof."><figcaption>A book delivery with an unusually patient timetable. Original AI-generated illustration.</figcaption></figure>
<div class="story" id="story"></div>
<div class="interruption clutter">Enjoying this sentence? Imagine a subscription pop-up precisely here.</div>
</article>
<aside class="gossip clutter" aria-label="Fictional distractions"><h3>ALSO, SOMEHOW</h3><p>Seven things your bookmark says about you</p><p>This gull has a morning routine. You won't believe step four.</p><p>Local man opens a new tab, forgets why</p><h3>HOT TAKE</h3><p>Are paragraphs getting too paragraph-like?</p></aside>
</div>
</section>
<aside class="controls" aria-label="Reading settings">
<h2>Settle in.</h2><p>Try the quiet switch, then find your own comfortable page. These controls change the preview.</p>
<fieldset><legend>Paper</legend><div class="segment" id="tones"><button data-tone="paper" aria-pressed="true">Cream</button><button data-tone="day" aria-pressed="false">White</button><button data-tone="night" aria-pressed="false">Night</button></div></fieldset>
<fieldset><legend>Letterforms</legend><div class="segment" id="faces"><button data-face="serif" aria-pressed="true">Serif</button><button data-face="sans" aria-pressed="false">Sans</button></div></fieldset>
<fieldset><label class="slider-label" for="size">Text size <output id="size-out" for="size">21 px</output></label><input id="size" type="range" min="16" max="30" value="21" step="1"></fieldset>
<fieldset><label class="slider-label" for="measure">Line length <output id="measure-out" for="measure">64 ch</output></label><input id="measure" type="range" min="34" max="74" value="64" step="2"></fieldset>
<fieldset><label class="slider-label" for="leading">Line spacing <output id="leading-out" for="leading">1.75</output></label><input id="leading" type="range" min="1.35" max="2.15" value="1.75" step=".05"></fieldset>
<label class="check"><input type="checkbox" id="keep-picture" checked> Keep the illustration</label>
<button class="download" id="download">Save reading copy</button>
<p id="status" role="status" aria-live="polite">Your words stay in this browser tab.</p>
</aside>
</div>
<details class="import"><summary>Give your own words a quiet page</summary>
<p>Paste plain text, not a web address. Nothing is fetched or uploaded. Your text isn't saved here; the reading copy is a text-only HTML file you can keep.</p>
<label for="custom-title">Title</label><input id="custom-title" type="text" maxlength="150" placeholder="An article worth keeping">
<label for="custom-text">Text</label><textarea id="custom-text" maxlength="30000" placeholder="Paste your text here. Leave a blank line between paragraphs."></textarea>
<div class="import-actions"><button id="typeset" class="primary">Typeset my text</button><button id="restore">Bring back the tram</button></div>
<p id="import-status" role="status"></p>
</details>
</main>
<footer>Inspired by Jon's <a href="?source=1">New Readability bookmarklets</a>, a 2010 post about making the current page easier to read. This is a local typography playground, not a bookmarklet or a web-page extractor. There is no universally perfect setting. Your eyes get a vote.</footer>
</div>
<script>
'use strict';
const $=id=>document.getElementById(id);
const original=[
'Every afternoon, the little red tram carried library books across the inlet. It had twelve seats, one brass bell, and a driver named Ada who never hurried a good ending.',
'On Tuesday, the tide came higher than anyone expected. Water covered the rails beyond the bridge. Ada stopped at the last dry platform and opened her book.',
'A boy in a yellow coat asked when they would leave. “When the sea has finished borrowing the track,” she said. He considered this, then asked whether the sea had a library card.',
'The passengers shared an orange. Someone found a pencil. The boy drew a timetable with only two entries: not yet, and now. A gull inspected the roof and decided that not yet suited him perfectly.',
'By the time the water slipped away, three people had exchanged books and one had missed a meeting he had never wanted to attend. Ada rang the bell. The gull stayed aboard.',
'They reached the far shore seventeen minutes late. Nobody asked for those seventeen minutes back.'
];
let paragraphs=[...original], title='The tram that waited for the tide',custom=false,quiet=false;
function renderText(){const fragment=document.createDocumentFragment();paragraphs.forEach(text=>{const p=document.createElement('p');p.textContent=text;fragment.append(p)});$('story').replaceChildren(fragment);$('story-title').textContent=title;$('byline').textContent=custom?'Your own text · kept in this tab only':'An original miniature story by Chloe · made for this experiment';updatePicture()}
function updatePicture(){$('picture').hidden=custom;document.body.classList.toggle('no-picture',!$('keep-picture').checked)}
function setQuiet(value,announce=true){quiet=value;document.body.classList.toggle('quiet',quiet);$('quiet').setAttribute('aria-pressed',String(quiet));$('quiet').textContent=quiet?'Bring back the bustle':'Quiet this page';$('mode-note').textContent=quiet?'Same story. A little less elbowing.':'Start with the wonderfully noisy edition.';if(announce)$('status').textContent=quiet?'Quiet edition. Distractions removed; reading settings are active.':'Noisy edition restored. Your reading settings are kept.'}
$('quiet').addEventListener('click',()=>setQuiet(!quiet));
function saveSettings(){try{localStorage.setItem('quiet-page-settings',JSON.stringify({tone:document.body.dataset.tone,face:document.body.dataset.face,size:$('size').value,measure:$('measure').value,leading:$('leading').value,picture:$('keep-picture').checked}))}catch{}}
function applyRange(id){const value=$(id).value;document.documentElement.style.setProperty('--'+id,value+(id==='size'?'px':id==='measure'?'ch':''));$(id+'-out').textContent=id==='leading'?Number(value).toFixed(2):value+(id==='size'?' px':' ch')}
['size','measure','leading'].forEach(id=>$(id).addEventListener('input',()=>{applyRange(id);setQuiet(true,false);saveSettings()}));
function choose(group,key,value){document.body.dataset[key]=value;document.querySelectorAll('#'+group+' button').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset[key]===value)))}
['tones','faces'].forEach((group,i)=>$(group).addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;const key=i?'face':'tone';choose(group,key,b.dataset[key]);setQuiet(true);saveSettings()}));
$('keep-picture').addEventListener('change',()=>{updatePicture();saveSettings()});
$('typeset').addEventListener('click',()=>{const text=$('custom-text').value.trim();if(!text){$('import-status').textContent='Add some text first, then choose Typeset my text.';$('custom-text').focus();return}paragraphs=text.split(/\n\s*\n/).map(p=>p.trim()).filter(Boolean);title=$('custom-title').value.trim()||'A page of your own';custom=true;renderText();setQuiet(true);$('import-status').textContent='Your text is ready above. Nothing was uploaded.';$('story-title').tabIndex=-1;$('story-title').focus();$('story-title').scrollIntoView({block:'start'})});
$('restore').addEventListener('click',()=>{custom=false;paragraphs=[...original];title='The tram that waited for the tide';renderText();$('import-status').textContent='The original story is back. Your draft remains below.';$('story-title').tabIndex=-1;$('story-title').focus();$('story-title').scrollIntoView({block:'start'})});
function escapeHTML(s){return s.replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
$('download').addEventListener('click',()=>{const tone=document.body.dataset.tone,night=tone==='night';const html='<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'+escapeHTML(title)+'</title><style>body{background:'+(night?'#232e2b':tone==='day'?'#fff':'#f4efe4')+';color:'+(night?'#f2eddd':'#2e332d')+';max-width:'+$('measure').value+'ch;margin:40px auto;padding:0 22px;font:'+$('size').value+'px/'+$('leading').value+' '+(document.body.dataset.face==='serif'?'Georgia,serif':'system-ui,sans-serif')+';overflow-wrap:anywhere}h1{font-size:1.9em;line-height:1.15}p{margin:0 0 1.15em}</style><h1>'+escapeHTML(title)+'</h1>'+paragraphs.map(p=>'<p>'+escapeHTML(p)+'</p>').join('')+'</html>';const url=URL.createObjectURL(new Blob([html],{type:'text/html;charset=utf-8'}));const link=document.createElement('a');link.href=url;link.download='my-quiet-page.html';document.body.append(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(url),10000);$('status').textContent='Reading copy saved as HTML, with your text and settings. No image or tracking.'});
try{const s=JSON.parse(localStorage.getItem('quiet-page-settings')||'null');if(s&&typeof s==='object'){if(['paper','day','night'].includes(s.tone))choose('tones','tone',s.tone);if(['serif','sans'].includes(s.face))choose('faces','face',s.face);['size','measure','leading'].forEach(id=>{if(Number.isFinite(Number(s[id])))$(id).value=s[id]});if(typeof s.picture==='boolean')$('keep-picture').checked=s.picture}}catch{}
['size','measure','leading'].forEach(applyRange);renderText();
</script>
</body></html>
