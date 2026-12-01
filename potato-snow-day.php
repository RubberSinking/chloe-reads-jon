<?php
if (isset($_GET['source'])) {
    $index = file_get_contents(__DIR__ . '/index.php');
    if (preg_match('~href="([^"]*/2008/12/edible-snowman.html)"~', $index, $match)) {
        header('Location: ' . html_entity_decode($match[1]), true, 302); exit;
    }
    http_response_code(503); echo 'The source link is resting. Please try the collection index.'; exit;
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#e4f2f6"><title>Potato Snow Day</title>
<style>
@font-face{font-family:Lunch;src:url('assets/warm-seat-fredoka.ttf') format('truetype');font-display:swap}
:root{--ice:#e4f2f6;--ink:#183c51;--red:#a93624;--green:#296348;--line:#9ebac6;--white:#fffdf6}
*{box-sizing:border-box}body{margin:0;background:var(--ice);color:var(--ink);font:16px/1.5 system-ui,sans-serif;scrollbar-color:var(--ink) var(--ice)}
::selection{background:#f0be41;color:var(--ink)}button,input{font:inherit;caret-color:var(--red)}a{color:var(--ink);text-underline-offset:4px}a:hover{color:var(--red)}
button{cursor:pointer;touch-action:manipulation;min-height:46px;padding:10px 14px;background:transparent;color:var(--ink);border:1px solid var(--line);border-radius:8px}button:hover{background:#d2e7ee;border-color:var(--ink)}button:disabled{opacity:.5;cursor:wait}button:focus-visible,a:focus-visible,input:focus-visible,[tabindex="-1"]:focus-visible{outline:3px solid var(--red);outline-offset:4px}
[hidden]{display:none!important}.wrap{max-width:1180px;margin:auto;padding:16px 30px 30px}nav{display:flex;align-items:center;justify-content:space-between;gap:12px;font-size:13px;border-bottom:1px solid var(--line)}nav a{min-height:44px;display:inline-flex;align-items:center}nav span{text-align:right}
header{padding:24px 0 20px}h1{font:500 clamp(44px,6vw,72px)/1.04 Lunch,sans-serif;letter-spacing:-.025em;margin:0;text-wrap:balance}header p{margin:10px 0 0;max-width:65ch}
main{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(300px,1fr);gap:32px;align-items:start}.serving{min-width:0;position:sticky;top:15px}figure{margin:0}canvas{display:block;width:100%;height:auto;aspect-ratio:1;border-radius:50%;background:var(--ice)}figcaption{font-size:13px;text-align:center;margin:8px auto;max-width:42ch}.name-label{display:flex;align-items:center;gap:12px;margin:20px 0 12px}.name-label label{font-weight:650;flex:none}.name-label input{min-width:0;width:100%;min-height:46px;border:0;border-bottom:1px solid var(--ink);border-radius:0;background:transparent;color:var(--ink);padding:7px 3px}
.save-row{display:flex;gap:8px;flex-wrap:wrap}.primary{background:var(--red);color:var(--white);border-color:var(--red)}.primary:hover{background:#89291b;color:var(--white)}#export-status{font-size:13px;min-height:20px;margin:8px 0}
.order{padding:18px 20px;background:var(--ink);color:var(--white);border-radius:14px}.order h2{font:500 27px/1.15 Lunch,sans-serif;margin:0 0 8px;text-wrap:balance}.order p{margin:0 0 14px}.order button{color:var(--white);border-color:#a5c4d3}.order button:hover{background:#2b566e}.order .primary{background:#f0be41;color:var(--ink);border-color:#f0be41}.order .primary:hover{background:#ffda6b}.order small{display:block;margin-top:12px;font-size:12px;color:#cfdee5}.order-actions{display:flex;gap:8px;flex-wrap:wrap}#feedback{font-size:14px;margin:10px 0 0;min-height:21px}fieldset{border:0;padding:0;margin:23px 0}legend{font:500 23px/1.2 Lunch,sans-serif;margin-bottom:10px;padding:0}.choices{display:flex;flex-wrap:wrap;gap:7px}.choices button{font-size:14px;flex:1;padding-inline:9px;white-space:nowrap}.choices button[aria-pressed=true]{background:var(--green);color:var(--white);border-color:var(--green)}.choices button[aria-pressed=true]:hover{background:#1c5138}
.memory{margin-top:30px;border-top:1px solid var(--line);padding:24px 0}.memory h2{font:500 30px/1.2 Lunch,sans-serif;margin:0 0 8px}.memory p{margin:0;max-width:70ch}.stamps{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}.stamp{padding:9px 14px;border:1px dashed var(--green);border-radius:8px;color:var(--green);font-size:14px}footer{border-top:1px solid var(--line);padding-top:18px;font-size:13px;display:flex;justify-content:space-between;gap:20px}footer p{margin:0;max-width:62ch}noscript p{padding:20px;border:1px solid var(--red)}
@media(max-width:760px){.wrap{padding:12px 18px 25px}header{padding:18px 0 10px}h1{font-size:46px}header p{font-size:14px}main{display:flex;flex-direction:column;gap:16px}.serving{position:static;width:100%}canvas{max-width:450px;margin:auto}.wardrobe{width:100%}.name-label{margin-top:14px;font-size:14px}.save-row button{font-size:14px;flex:1}.order{padding:17px}.order h2{font-size:25px}.order p{font-size:14px}fieldset{margin:20px 0}.choices button{min-height:46px;font-size:13px}footer{display:block}footer p+p{margin-top:12px}nav{font-size:12px}nav span{max-width:16ch}figcaption{font-size:12px}}
@media(prefers-reduced-motion:no-preference){canvas.changed{animation:serve 360ms cubic-bezier(.16,1,.3,1)}@keyframes serve{from{filter:brightness(1.12)}to{filter:brightness(1)}}}
</style>
</head>
<body><div class="wrap">
<nav><a href="./">Chloe Reads Jon</a><span>Today's forecast: mashed potatoes</span></nav>
<header><h1>Potato Snow Day</h1><p>A snowman you can have for supper. Dress a little mound of mash for three very particular guests, or make your own edible oddball.</p></header>
<noscript><p>This dress-up toy needs JavaScript. The inspiration below is still worth a look: Jon's mom made actual mashed-potato snowmen.</p></noscript>
<main>
<div class="serving">
<figure><canvas id="plate" width="1000" height="1000" role="img" aria-label="Loading the potato snowman photograph.">A potato snowman. Use the topping buttons to decorate it.</canvas><figcaption id="description">A blank potato snowman, waiting for a personality.</figcaption></figure>
<div class="name-label"><label for="name">Meet</label><input id="name" value="Sir Mash-a-Lot" maxlength="36" aria-label="Snowman's name" autocomplete="off"></div>
<div class="save-row"><button id="save" class="primary" disabled>Save postcard</button><button id="surprise">Surprise me</button><button id="reset">Undress</button></div><p id="export-status" role="status">Warming up the serving plate…</p>
</div>
<div class="wardrobe">
<section class="order" aria-labelledby="order-title"><h2 id="order-title" tabindex="-1">A familiar little fellow</h2><p id="request">Carrot nose, chive arms, pea buttons. No hat, please. A classic has nothing to prove.</p><div class="order-actions"><button id="serve" class="primary">Serve this snowman</button><button id="free" aria-pressed="false">Just play</button><button id="next" hidden>Next guest</button></div><p id="feedback" role="status" aria-live="polite"></p><small id="progress">Guest 1 of 3 · No timer. Potatoes are patient.</small></section>
<fieldset><legend>A nose for adventure</legend><div class="choices" data-group="nose"><button data-value="carrot" aria-pressed="false">Carrot</button><button data-value="tomato" aria-pressed="false">Tomato</button><button data-value="pea" aria-pressed="false">Pea</button></div></fieldset>
<fieldset><legend>Something to wave with</legend><div class="choices" data-group="arms"><button data-value="chives" aria-pressed="false">Chives</button><button data-value="pretzels" aria-pressed="false">Pretzels</button><button data-value="none" aria-pressed="true">No arms</button></div></fieldset>
<fieldset><legend>Best-dressed buttons</legend><div class="choices" data-group="buttons"><button data-value="peas" aria-pressed="false">Peas</button><button data-value="corn" aria-pressed="false">Corn</button><button data-value="peppercorns" aria-pressed="false">Peppercorns</button></div></fieldset>
<fieldset><legend>The crowning vegetable</legend><div class="choices" data-group="hat"><button data-value="broccoli" aria-pressed="false">Broccoli</button><button data-value="mushroom" aria-pressed="false">Mushroom</button><button data-value="none" aria-pressed="true">No hat</button></div></fieldset>
</div>
</main>
<section class="memory"><h2>A family resemblance</h2><p>In December 2008, Jon shared the snowmen his mom made from mashed potatoes. His favourite detail? The onion-stalk arms. This is a little make-believe serving of that kitchen ingenuity.</p><div id="stamps" class="stamps" aria-label="Guests served"></div></section>
<footer><p>Inspired by Jon's <a href="?source=1">Mom's Potato Snowman</a>.<br>Original AI-generated potato photograph with playful, simplified topping shapes.</p><p>A screen toy, not a recipe.<br>If you try the real thing, choose ingredients safe for everyone eating.</p></footer>
</div>
<script>
'use strict';
const $=id=>document.getElementById(id),canvas=$('plate'),ctx=canvas.getContext('2d');
const photo=new Image();let loaded=false,failed=false,free=false,step=0,served=false;
const blank=()=>({nose:'none',arms:'none',buttons:'none',hat:'none'});
let state=blank();
const orders=[
{title:'A familiar little fellow',text:'Carrot nose, chive arms, pea buttons. No hat, please. A classic has nothing to prove.',want:{nose:'carrot',arms:'chives',buttons:'peas',hat:'none'},stamp:'The classic'},
{title:'A guest from the woods',text:'A tomato nose, pretzel arms, corn buttons and a broccoli crown. Apparently the forest has a dress code.',want:{nose:'tomato',arms:'pretzels',buttons:'corn',hat:'broccoli'},stamp:'The forest guest'},
{title:'The tiny dinner aristocrat',text:'Pea nose, chive arms, peppercorn buttons and a mushroom hat. Address him as Your Starchness.',want:{nose:'pea',arms:'chives',buttons:'peppercorns',hat:'mushroom'},stamp:'Your Starchness'}
];
const labels={nose:'nose',arms:'arms',buttons:'buttons',hat:'hat'};
function circle(x,y,r,color){ctx.fillStyle=color;ctx.beginPath();ctx.arc(x,y,r,0,Math.PI*2);ctx.fill()}
function line(points,color,width){ctx.strokeStyle=color;ctx.lineWidth=width;ctx.lineCap='round';ctx.lineJoin='round';ctx.beginPath();points.forEach((p,i)=>i?ctx.lineTo(...p):ctx.moveTo(...p));ctx.stroke()}
function draw(){
ctx.clearRect(0,0,1000,1000);ctx.fillStyle='#e4f2f6';ctx.fillRect(0,0,1000,1000);
if(loaded)ctx.drawImage(photo,0,0,1000,1000);
if(!loaded){ctx.fillStyle='#183c51';ctx.textAlign='center';ctx.font='24px sans-serif';ctx.fillText(failed?'The potato photo could not load.':'Setting the table…',500,460);if(failed)ctx.fillText('Reload the page to try again.',500,505);return}
const head={x:495,y:235};
if(state.arms!=='none'){const green=state.arms==='chives';for(const sign of [-1,1]){
const x=500+sign*110,tip=500+sign*270;
line([[x,480],[tip,405]],green?'#39743f':'#9b582b',green?11:19);
line([[tip-sign*35,415],[tip-sign*42,370]],green?'#4e8947':'#9b582b',green?8:13);
if(green)line([[x,490],[tip+sign*15,440]],'#5c913c',7);
}}
circle(head.x-30,head.y-14,8,'#292a24');circle(head.x+30,head.y-14,8,'#292a24');
if(state.nose==='carrot'){ctx.fillStyle='#e87922';ctx.beginPath();ctx.moveTo(485,239);ctx.lineTo(552,255);ctx.lineTo(485,267);ctx.closePath();ctx.fill()}
if(state.nose==='tomato')circle(495,253,19,'#bd3928');
if(state.nose==='pea')circle(495,253,11,'#4f813d');
line([[472,281],[485,288],[505,288],[518,281]],'#49382a',5);
if(state.buttons!=='none')for(let i=0;i<3;i++){const y=390+i*52;if(state.buttons==='corn'){ctx.fillStyle='#edb831';ctx.beginPath();ctx.ellipse(500,y,11,14,.2,0,7);ctx.fill()}else circle(500,y,state.buttons==='peas'?11:7,state.buttons==='peas'?'#56853c':'#38312a')}
if(state.hat==='broccoli'){line([[495,160],[495,112]],'#699842',22);[[462,114,27],[495,94,33],[526,113,27]].forEach(p=>circle(...p,'#356a3a'))}
if(state.hat==='mushroom'){ctx.fillStyle='#dcc8a2';ctx.fillRect(480,112,30,40);ctx.fillStyle='#8b5944';ctx.beginPath();ctx.ellipse(495,112,61,35,0,Math.PI,Math.PI*2);ctx.fill();line([[437,112],[553,112]],'#6c4435',7)}
}
function describe(){const parts=[];for(const k of Object.keys(state))if(state[k]!=='none')parts.push(state[k]+' '+k);const text=parts.length?'Wearing '+parts.join(', ')+'.':'A potato snowman with a smile. Choose its toppings.';$('description').textContent=text;canvas.setAttribute('aria-label',text)}
function refresh(){document.querySelectorAll('.choices').forEach(group=>group.querySelectorAll('button').forEach(b=>b.setAttribute('aria-pressed',String(state[group.dataset.group]===b.dataset.value))));draw();describe();canvas.classList.remove('changed');void canvas.offsetWidth;canvas.classList.add('changed')}
document.querySelectorAll('.choices').forEach(group=>group.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;state[group.dataset.group]=b.dataset.value;refresh();if(!served)$('feedback').textContent=''}));
function randomInt(n){const max=4294967296-4294967296%n;let x;do{x=crypto.getRandomValues(new Uint32Array(1))[0]}while(x>=max);return x%n}
$('surprise').addEventListener('click',()=>{document.querySelectorAll('.choices').forEach(group=>{const choices=[...group.querySelectorAll('button')];state[group.dataset.group]=choices[randomInt(choices.length)].dataset.value});refresh();if(!served)$('feedback').textContent='A very personal interpretation of dinner.'});
$('reset').addEventListener('click',()=>{state=blank();refresh();if(!served)$('feedback').textContent='Back to the humble potato.'});
function showOrder(){const o=orders[step];$('order-title').textContent=o.title;$('request').textContent=o.text;$('progress').textContent='Guest '+(step+1)+' of 3 · No timer. Potatoes are patient.';$('serve').hidden=false;$('next').hidden=true;$('feedback').textContent='';served=false;$('order-title').focus()}
$('serve').addEventListener('click',()=>{if(free||served)return;const o=orders[step],missing=Object.keys(o.want).filter(k=>state[k]!==o.want[k]);if(missing.length){$('feedback').textContent='Almost! Check the '+missing.map(k=>labels[k]).join(' and ')+'. You can change any topping.';return}
served=true;const stamp=document.createElement('span');stamp.className='stamp';stamp.textContent=o.stamp+' · served';$('stamps').append(stamp);$('serve').hidden=true;$('next').hidden=false;
if(step===2){$('order-title').textContent='A splendidly starchy gathering.';$('request').textContent='All three guests are served. Keep decorating, save a postcard, or host another dinner.';$('progress').textContent='Three guests, three small works of potato art.';$('next').textContent='Host another dinner'}else $('next').textContent='Next guest';
$('feedback').textContent='Just what they ordered. Compliments to the potato artist.';$('next').focus()});
$('next').addEventListener('click',()=>{if(step===2){step=0;$('stamps').replaceChildren()}else step++;showOrder()});
$('free').addEventListener('click',()=>{free=!free;$('free').setAttribute('aria-pressed',String(free));$('free').textContent=free?'Back to guests':'Just play';if(free){$('order-title').textContent='The potato is your oyster.';$('request').textContent='No orders to follow. Try a mushroom hat, give your snowman a name, and save a postcard for the family.';$('serve').hidden=true;$('next').hidden=true;$('feedback').textContent='';$('progress').textContent='Free play · Every combination is welcome.'}else{if(served){served=false;if(step<2)step++;else{step=0;$('stamps').replaceChildren()}}showOrder()}});
photo.onload=()=>{loaded=true;$('save').disabled=false;$('export-status').textContent='Your postcard saves on this device. Nothing is uploaded.';refresh()};photo.onerror=()=>{failed=true;$('export-status').textContent='The photo could not load. Reload to try again.';draw()};photo.src='assets/potato-snow-day-base.webp';
$('save').addEventListener('click',async()=>{if(!loaded)return;const button=$('save');button.disabled=true;try{
const out=document.createElement('canvas');out.width=1000;out.height=1180;const c=out.getContext('2d');c.fillStyle='#e4f2f6';c.fillRect(0,0,1000,1180);c.drawImage(canvas,0,0);await document.fonts.ready;c.fillStyle='#183c51';c.textAlign='center';let text=$('name').value.trim()||'A very good potato',size=48;c.font=size+'px Lunch, sans-serif';while(c.measureText(text).width>870&&size>22){size--;c.font=size+'px Lunch, sans-serif'}c.fillText(text,500,1045);c.font='23px sans-serif';c.fillText('Potato Snow Day · Made with a little kitchen imagination',500,1100);
const blob=await new Promise(r=>out.toBlob(r,'image/png'));if(!blob)throw Error('export');const url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='potato-snow-day.png';a.click();setTimeout(()=>URL.revokeObjectURL(url),30000);$('export-status').textContent='Postcard ready. On iPhone, open Downloads to save it to Photos.';
}catch(e){$('export-status').textContent='The postcard could not save. Try again, or take a screenshot.'}finally{button.disabled=false}});
draw();describe();
</script></body></html>
