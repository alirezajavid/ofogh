<template>
  <div class="note" role="status">
    <div class="portrait">
      <div class="chico-bird" role="img" aria-label="چیکو، عروس هلندی">
            <div class="chico-tail"></div>
            <div class="chico-body"></div>
            <div class="chico-wing"></div>
            <div class="chico-crest"><i></i><i></i><i></i></div>
            <div class="chico-head"><span class="chico-eye"></span><span class="chico-cheek"></span><span class="chico-beak"></span></div>
            <div class="chico-feet"></div>
          </div>
    </div>
    <strong><slot /></strong>
  </div>
</template>
<style scoped>
.note { display:flex; align-items:center; justify-content:center; gap:5px; background:#fff3c9; color:#693e12; border-radius:16px; padding:5px 10px; }
.portrait { width:68px; height:66px; flex:none; position:relative; }
.chico-bird{position:relative;width:210px;height:190px;margin:8px auto 0}
.chico-tail{position:absolute;background:#777b85;width:34px;height:105px;border-radius:60% 30% 70% 80%;transform:rotate(42deg);top:81px;left:40px}
.chico-body{position:absolute;background:#9298a4;width:100px;height:115px;border-radius:55% 60% 45% 60%;top:61px;left:63px;transform:rotate(-18deg);box-shadow:inset -12px -8px #737987}
.chico-wing{position:absolute;width:62px;height:88px;border-radius:70% 30% 80% 45%;background:#c9cdd5;top:81px;left:69px;transform:rotate(24deg);box-shadow:inset -8px -13px #f7f7f7;transform-origin:top right;animation:chico-wing .4s ease-in-out 2}
.chico-head{position:absolute;width:90px;height:90px;border-radius:50%;background:#f9df72;top:25px;left:103px;box-shadow:inset -5px -5px #edc95a}
.chico-eye{position:absolute;width:17px;height:17px;border-radius:50%;background:#262839;top:22px;right:17px;box-shadow:inset 4px 4px white}
.chico-cheek{position:absolute;width:24px;height:24px;border-radius:50%;background:#ff9850;top:35px;right:18px}
.chico-beak{position:absolute;width:20px;height:17px;background:#c89561;border-radius:20% 65% 70% 30%;right:-10px;top:31px;transform:rotate(18deg)}
.chico-crest{position:absolute;top:0;left:126px;width:48px;height:50px;transform:rotate(-23deg)}
.chico-crest i{position:absolute;width:12px;height:43px;background:#f9df72;border-radius:90% 15% 50% 30%;transform-origin:bottom center}
.chico-crest i:nth-child(2){left:10px;transform:rotate(20deg);height:45px}
.chico-crest i:nth-child(3){left:19px;transform:rotate(42deg);height:37px}
.chico-feet{position:absolute;bottom:7px;left:110px;width:43px;height:9px;border-radius:10px;background:#c89561;box-shadow:-22px 0 #c89561}
@keyframes chico-wing{50%{transform:rotate(65deg)}}
.portrait .chico-bird { position:absolute; top:0; left:0; transform:scale(.31); transform-origin:top left; margin:0; }
@media(prefers-reduced-motion:reduce){.chico-wing{animation:none}}
</style>
