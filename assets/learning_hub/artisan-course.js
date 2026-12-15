function baseurl(){
    var base = window.location;

    if(base.host=='localhost'){
        return "https://" + base.host + "/audit_it/";
    }else{
        return "https://" + base.host + "/";
    }
}

/* External reading and quiz activities; quiz results remain on The Artisan website. */
window.PIRBArtisan=(()=>{
 const key='pirb-artisan-november-2026-v1';
 const media=window.PIRBLearningMedia?.artisan;
 const courseImage=media?.image|| baseurl()+'assets/learning_hub/assets/artisan-november-2026.png';
 const courseImageAlt=media?.imageAlt??'The Artisan, Issue 028, November 2026 magazine cover';
 const activities=[
  {title:'Read the magazine',description:'Read the November 2026 issue of The Artisan. Open the magazine to unlock the quiz module.',action:'Read the magazine',url:'https://www.theartisan.africa/home/viewmagazine?issue=29',type:'Reading'},
  {title:'Take the quiz',description:'After reading the magazine, take the November issue quiz on The Artisan website. Your quiz result is recorded on The Artisan website.',action:'Take the quiz',url:'https://www.theartisan.africa/home/quiz?issue=29',type:'External quiz'}
 ];
 let progress={};try{progress=JSON.parse(localStorage.getItem(key))||{};}catch{}
 function persist(){try{localStorage.setItem(key,JSON.stringify(progress));}catch{}}
 const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 function render(host){
  const count=Number(Boolean(progress.read))+Number(Boolean(progress.quiz)),open=host.dataset.artisanOpen==='true';
  host.innerHTML='<div class="lh-course lh-artisan-course"><div class="lh-course-card"><img class="lh-course-image lh-artisan-cover" src="'+esc(courseImage)+'" alt="'+esc(courseImageAlt)+'"><div class="lh-cover"><h2>The Artisan — November 2026</h2><details class="lh-description"><summary>Course Description</summary><p>Read the November 2026 issue of The Artisan, then take the accompanying quiz on The Artisan website.</p></details><b>'+count+' of 2 activities opened</b><div class="lh-course-meta"><span>▤ Reading + quiz</span><span>▦ 2 modules</span><span class="lh-cpd-value">CPD Credit Value: 2 points</span></div></div><div class="lh-progress"><progress max="2" value="'+count+'" aria-label="Artisan activity progress"></progress><span>'+Math.round(count/2*100)+'%</span></div><button type="button" class="lh-learn-toggle" aria-expanded="'+open+'" aria-controls="artisan-november-modules">'+(open?'Hide modules':'Let’s Learn')+'</button></div><div class="lh-modules" id="artisan-november-modules" '+(open?'':'hidden')+'><div class="lh-blocks">'+activities.map((activity,i)=>{
   const done=i===0?progress.read:progress.quiz,unlocked=i===0||progress.read,next=unlocked&&!done;
   return '<button type="button" data-artisan-module="'+i+'" class="'+(next?'lh-next-module':'')+'" aria-expanded="false" aria-controls="artisan-november-panel-'+i+'" '+(unlocked?'':'disabled')+'><span class="lh-step '+(done?'lh-step-completed':'')+'">'+(done?'✓':i+1)+'</span><span><strong>'+activity.title+'</strong>'+(!unlocked?'<small>Locked · open the magazine first</small>':'')+'<span class="lh-module-meta"><span>▦ 1 module</span><span>▤ '+activity.type+'</span></span></span><span aria-hidden="true">'+(unlocked?'›':'○')+'</span></button><div class="lh-player" id="artisan-november-panel-'+i+'" hidden><p>'+activity.description+'</p><a class="button" href="'+activity.url+'" target="_blank" rel="noopener" data-artisan-action="'+i+'">'+activity.action+' ↗</a></div>';
  }).join('')+'</div></div></div>';
  host.querySelector('.lh-learn-toggle').onclick=()=>{host.dataset.artisanOpen=String(!open);render(host);};
  host.querySelectorAll('[data-artisan-module]').forEach(button=>button.onclick=()=>{
   const index=Number(button.dataset.artisanModule);if(index===1&&!progress.read)return;
   const panel=host.querySelector('#artisan-november-panel-'+index),expanded=button.getAttribute('aria-expanded')==='true';
   host.querySelectorAll('[data-artisan-module]').forEach(other=>other.setAttribute('aria-expanded','false'));
   host.querySelectorAll('.lh-player').forEach(other=>other.hidden=true);
   button.setAttribute('aria-expanded',String(!expanded));panel.hidden=expanded;
  });
  host.querySelectorAll('[data-artisan-action]').forEach(link=>link.onclick=()=>{
   const index=Number(link.dataset.artisanAction);if(index===1&&!progress.read)return;
   if(index===0)progress.read=true;else progress.quiz=true;persist();
   setTimeout(()=>{if(!host.isConnected)return;host.dataset.artisanOpen='true';render(host);host.querySelector('[data-artisan-module="'+(index===0?1:index)+'"]').click();},0);
  });
 }
 return {mount:render};
})();
