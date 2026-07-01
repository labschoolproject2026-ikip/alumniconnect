{{-- Toast notifikasi ala HP: 1-2 tampil slide, banyak dirangkum, sisanya di lonceng --}}
<div id="notifToastWrap" aria-live="polite"></div>
<style>
#notifToastWrap{position:fixed;top:14px;right:14px;z-index:9999;display:flex;flex-direction:column;gap:10px;max-width:340px;width:calc(100% - 28px);pointer-events:none}
@media(min-width:640px){#notifToastWrap{width:340px}}
.ntoast{pointer-events:auto;background:#fff;border:1px solid #E2E8F0;border-left:4px solid #0F2744;border-radius:12px;box-shadow:0 8px 24px rgba(15,23,42,.12);padding:12px 14px;display:flex;gap:10px;align-items:flex-start;cursor:pointer;transform:translateX(120%);opacity:0;transition:transform .35s cubic-bezier(.2,.8,.2,1),opacity .35s}
.ntoast.show{transform:translateX(0);opacity:1}
.ntoast.hide{transform:translateX(120%);opacity:0}
.ntoast .ic{width:34px;height:34px;border-radius:9px;background:#EFF6FF;color:#2563EB;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px}
.ntoast .bd{flex:1;min-width:0}
.ntoast .tt{font-size:12.5px;font-weight:800;color:#0F172A;margin-bottom:2px}
.ntoast .ms{font-size:11.5px;color:#64748B;line-height:1.5;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.ntoast .cl{background:none;border:none;color:#CBD5E1;font-size:16px;cursor:pointer;line-height:1;padding:0 2px;flex-shrink:0}
.ntoast.summary{border-left-color:#2563EB}
.ntoast.summary .ic{background:#EFF6FF;color:#1D4ED8}
</style>
<script>
(function(){
  var POLL_URL='/notifications/poll'; // sesuaikan bila route-mu beda
  var INTERVAL=15000;                 // polling tiap 15 detik
  var MAX_VISIBLE=3;                  // maksimal toast tampil sekaligus
  var AUTO_MS=5000;                   // toast hilang otomatis (5 detik)
  var wrap=document.getElementById('notifToastWrap');
  if(!wrap) return;

  function ssGet(k){try{return sessionStorage.getItem(k)}catch(e){return null}}
  function ssSet(k,v){try{sessionStorage.setItem(k,v)}catch(e){}}
  function trimVisible(){ while(wrap.children.length>MAX_VISIBLE){ wrap.removeChild(wrap.firstElementChild); } }

  function makeToast(title,msg,summary){
    var t=document.createElement('div');
    t.className='ntoast'+(summary?' summary':'');
    t.innerHTML='<div class="ic"><i class="fa-solid '+(summary?'fa-layer-group':'fa-bell')+'"></i></div>'+
      '<div class="bd"><div class="tt"></div><div class="ms"></div></div>'+
      '<button class="cl" aria-label="Tutup">&times;</button>';
    t.querySelector('.tt').textContent=title;
    t.querySelector('.ms').textContent=msg;
    var remove=function(){ t.classList.add('hide'); setTimeout(function(){ if(t.parentNode)t.parentNode.removeChild(t); },350); };
    t.addEventListener('click',function(){ window.location.href='/notifications'; });
    t.querySelector('.cl').addEventListener('click',function(e){ e.stopPropagation(); remove(); });
    wrap.appendChild(t); trimVisible();
    requestAnimationFrame(function(){ t.classList.add('show'); });
    setTimeout(remove,AUTO_MS);
  }

  function updateBell(count){
    var bell=document.querySelector('.topbar-notif'); if(!bell) return;
    var dot=bell.querySelector('.notif-dot');
    if(count>0){ if(!dot){ dot=document.createElement('span'); dot.className='notif-dot'; bell.appendChild(dot); } }
    else if(dot){ dot.remove(); }
  }

  function poll(){
    fetch(POLL_URL,{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}})
      .then(function(r){ return r.ok?r.json():null; })
      .then(function(d){
        if(!d) return;
        updateBell(d.unread_count||0);
        var list=d.notifications||[];
        var maxId=0; list.forEach(function(n){ if(n.id>maxId)maxId=n.id; });
        if(ssGet('notifLastId')===null){ ssSet('notifLastId',String(maxId)); return; } // baseline awal: jangan banjir notif lama
        var last=parseInt(ssGet('notifLastId')||'0',10);
        var fresh=list.filter(function(n){ return n.id>last; });
        if(fresh.length===0){ if(maxId>last)ssSet('notifLastId',String(maxId)); return; }
        if(fresh.length<=2){
          fresh.slice().reverse().forEach(function(n){ makeToast(n.title||'Notifikasi', n.message||'', false); });
        } else {
          makeToast(fresh.length+' notifikasi baru','Ketuk untuk lihat semua di lonceng.', true);
        }
        ssSet('notifLastId',String(maxId));
      }).catch(function(){});
  }
  poll(); setInterval(poll, INTERVAL);
})();
</script>
