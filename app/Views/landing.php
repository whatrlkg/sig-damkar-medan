<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Dinas Pemadam Kebakaran Kota Medan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Lora:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet"/>
<style>
:root{
  --navy:#0B1A30;
  --navy2:#0F2444;
  --red:#C41E0A;
  --red2:#D92B16;
  --white:#FFFFFF;
  --off:#F4F6FA;
  --text:#1A2540;
  --muted:#6B7A99;
  --border:#E3E8F0;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--white);color:var(--text);overflow-x:hidden;}

/* NAV */
nav{
  position:fixed;top:0;left:0;right:0;z-index:100;
  padding:22px 8%;
  display:flex;align-items:center;justify-content:space-between;
  transition:all .3s;
}
nav.on{
  background:rgba(11,26,48,.95);
  backdrop-filter:blur(20px);
  padding:14px 8%;
  box-shadow:0 1px 0 rgba(255,255,255,.06);
}
.nlogo{display:flex;align-items:center;gap:11px;}
.nicon{width:36px;height:36px;background:var(--red);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.ntitle{font-size:13px;font-weight:700;color:#fff;letter-spacing:.1px;}
.nsub{font-size:9px;color:rgba(255,255,255,.4);letter-spacing:1.5px;text-transform:uppercase;margin-top:1px;}
.nmenu{display:flex;align-items:center;gap:2px;}
.nlink{color:rgba(255,255,255,.55);text-decoration:none;font-size:13px;font-weight:500;padding:8px 14px;border-radius:7px;transition:all .2s;}
.nlink:hover{color:#fff;background:rgba(255,255,255,.07);}
.nbtn{
  background:var(--red);color:#fff;text-decoration:none;
  font-size:13px;font-weight:700;padding:9px 20px;border-radius:8px;
  margin-left:10px;transition:all .25s;
}
.nbtn:hover{background:var(--red2);transform:translateY(-1px);}

/* HERO */
.hero{
  min-height:100vh;
  background:var(--navy);
  display:flex;align-items:center;
  padding:110px 8% 80px;
  position:relative;overflow:hidden;
}
.hero::before{
  content:'';position:absolute;
  inset:0;
  background:
    radial-gradient(ellipse 55% 60% at 75% 35%,rgba(196,30,10,.14) 0%,transparent 65%),
    radial-gradient(ellipse 40% 40% at 20% 80%,rgba(15,36,68,.8) 0%,transparent 60%);
}
.hero::after{
  content:'';position:absolute;inset:0;
  background-image:radial-gradient(rgba(255,255,255,.06) 1px,transparent 1px);
  background-size:44px 44px;
  mask-image:radial-gradient(ellipse 85% 85% at 50% 50%,black,transparent);
}
.hero-wrap{
  position:relative;z-index:2;
  max-width:1050px;width:100%;
  display:grid;grid-template-columns:1fr 1fr;
  gap:64px;align-items:center;
}

/* Left */
.hleft{}
.hbadge{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.1);
  color:rgba(255,255,255,.55);
  font-size:10px;font-weight:600;
  padding:6px 14px;border-radius:20px;
  margin-bottom:22px;
  letter-spacing:1.5px;text-transform:uppercase;
}
.hbdot{width:6px;height:6px;background:#4ade80;border-radius:50%;animation:bp 2s ease-in-out infinite;}
@keyframes bp{0%,100%{opacity:1;}50%{opacity:.2;}}

h1{
  font-family:'Lora',serif;
  font-size:clamp(36px,4.2vw,56px);
  font-weight:700;line-height:1.12;
  letter-spacing:-.4px;color:#fff;
  margin-bottom:18px;
}
h1 .red{color:#FF4D3D;display:block;}
h1 .dim{color:rgba(255,255,255,.3);font-style:italic;display:block;}

.hdesc{
  font-size:15px;line-height:1.85;
  color:rgba(255,255,255,.45);
  font-weight:300;
  max-width:400px;margin-bottom:32px;
}

.hbtns{display:flex;gap:10px;flex-wrap:wrap;}
.hb1{
  display:inline-flex;align-items:center;gap:8px;
  background:var(--red);color:#fff;text-decoration:none;
  font-size:14px;font-weight:700;padding:13px 26px;border-radius:9px;
  transition:all .3s;box-shadow:0 4px 18px rgba(196,30,10,.38);
}
.hb1:hover{background:var(--red2);transform:translateY(-2px);box-shadow:0 7px 26px rgba(196,30,10,.5);}
.hb2{
  display:inline-flex;align-items:center;gap:8px;
  color:rgba(255,255,255,.45);text-decoration:none;
  font-size:14px;font-weight:500;padding:13px 20px;border-radius:9px;
  border:1px solid rgba(255,255,255,.1);transition:all .3s;
}
.hb2:hover{color:#fff;border-color:rgba(255,255,255,.2);}

/* Right card */
.hright{}
.hcard{
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.09);
  border-radius:16px;overflow:hidden;
}
.hcbar{
  background:rgba(255,255,255,.05);
  border-bottom:1px solid rgba(255,255,255,.07);
  padding:12px 16px;display:flex;align-items:center;gap:7px;
}
.hcd{width:10px;height:10px;border-radius:50%;}
.hcurl{margin-left:8px;font-size:10px;color:rgba(255,255,255,.25);font-family:monospace;}
.hcmap{
  height:220px;
  background:linear-gradient(135deg,#0A1525,#121E38);
  position:relative;overflow:hidden;
}
.hcgrid{
  position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
  background-size:34px 34px;
}
.hcglow{position:absolute;inset:0;background:radial-gradient(ellipse 50% 50% at 52% 48%,rgba(196,30,10,.1) 0%,transparent 65%);}
svg.hcsvg{position:absolute;inset:0;width:100%;height:100%;}
.pin{position:absolute;display:flex;flex-direction:column;align-items:center;gap:5px;}
.pin-c{width:11px;height:11px;border-radius:50%;border:2px solid rgba(255,255,255,.65);position:relative;}
.pin-c::after{content:'';position:absolute;inset:-7px;border-radius:50%;border:1px solid currentColor;opacity:.2;animation:pr 2.5s ease-out infinite;}
@keyframes pr{0%{transform:scale(.4);opacity:.3;}100%{transform:scale(2.8);opacity:0;}}
.pin-t{font-size:8px;font-weight:600;color:rgba(255,255,255,.65);background:rgba(10,21,37,.8);border:1px solid rgba(255,255,255,.09);padding:2px 7px;border-radius:4px;white-space:nowrap;}
.hcinfo{padding:14px;display:grid;grid-template-columns:1fr 1fr;gap:8px;}
.hci{padding:11px 12px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:8px;}
.hcil{font-size:8px;color:rgba(255,255,255,.28);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:3px;}
.hciv{font-size:13px;font-weight:600;}

/* FEATURES */
.feat-sec{padding:90px 8%;background:var(--off);}
.stag{font-size:10px;font-weight:700;color:var(--red);letter-spacing:2.5px;text-transform:uppercase;display:block;margin-bottom:12px;}
.stitle{font-family:'Lora',serif;font-size:clamp(28px,3.3vw,40px);font-weight:700;line-height:1.2;letter-spacing:-.3px;color:var(--navy);margin-bottom:44px;}
.stitle em{font-style:italic;color:var(--red);}
.fgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;max-width:980px;}
.fcard{
  background:var(--white);border:1px solid var(--border);
  border-radius:12px;padding:28px 24px;
  transition:all .25s;
}
.fcard:hover{border-color:rgba(196,30,10,.18);box-shadow:0 8px 28px rgba(0,0,0,.06);transform:translateY(-3px);}
.ficon{font-size:26px;margin-bottom:14px;}
.fname{font-size:15px;font-weight:700;color:var(--navy);margin-bottom:8px;}
.fdesc{font-size:12.5px;color:var(--muted);line-height:1.75;}

/* ABOUT */
.about-sec{
  padding:90px 8%;
  background:var(--navy);
  position:relative;overflow:hidden;
}
.about-sec::before{
  content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse 50% 60% at 80% 30%,rgba(196,30,10,.1) 0%,transparent 60%);
}
.about-inner{max-width:980px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;position:relative;z-index:2;}
.atag{font-size:10px;font-weight:700;color:rgba(255,100,80,.7);letter-spacing:2.5px;text-transform:uppercase;display:block;margin-bottom:12px;}
.atitle{font-family:'Lora',serif;font-size:clamp(26px,3vw,38px);font-weight:700;color:#fff;line-height:1.2;margin-bottom:20px;}
.atitle em{font-style:italic;color:#FF6B5B;}
.about-left p{font-size:14px;color:rgba(255,255,255,.45);line-height:1.9;font-weight:300;margin-bottom:14px;}
.about-left strong{color:rgba(255,255,255,.8);}
.locs{display:flex;flex-direction:column;gap:10px;}
.loc{
  display:flex;align-items:center;gap:13px;
  padding:14px 16px;
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.07);
  border-radius:10px;transition:all .25s;
}
.loc:hover{background:rgba(255,255,255,.07);border-color:rgba(196,30,10,.2);transform:translateX(4px);}
.loc-i{font-size:20px;flex-shrink:0;}
.loc-n{font-size:13px;font-weight:600;color:#fff;}
.loc-s{font-size:11px;color:rgba(255,255,255,.3);margin-top:1px;}
.loc-b{
  margin-left:auto;flex-shrink:0;
  font-size:9px;font-weight:700;padding:3px 9px;border-radius:8px;
}
.br{color:#FF7B6B;background:rgba(196,30,10,.15);border:1px solid rgba(196,30,10,.2);}
.bb{color:#7EB8FF;background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.18);}
.bg{color:#5EE89A;background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.15);}

/* CTA */
.cta-sec{padding:90px 8%;text-align:center;background:var(--off);border-top:1px solid var(--border);}
.cta-inner{max-width:480px;margin:0 auto;}
.ctitle{font-family:'Lora',serif;font-size:clamp(28px,3.8vw,44px);font-weight:700;line-height:1.15;color:var(--navy);margin-bottom:14px;}
.ctitle em{font-style:italic;color:var(--red);}
.cdesc{font-size:14px;color:var(--muted);line-height:1.8;margin-bottom:28px;}
.cbtn{
  display:inline-flex;align-items:center;gap:9px;
  background:var(--navy);color:#fff;text-decoration:none;
  font-size:14px;font-weight:700;padding:14px 30px;border-radius:9px;
  transition:all .3s;
}
.cbtn:hover{background:var(--red);transform:translateY(-2px);box-shadow:0 8px 24px rgba(196,30,10,.3);}

/* FOOTER */
footer{padding:26px 8%;background:var(--navy2);border-top:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:space-between;}
.fl{font-size:12px;color:rgba(255,255,255,.28);}
.fl strong{color:rgba(255,255,255,.55);}
.fr{display:flex;align-items:center;gap:7px;font-size:12px;color:rgba(255,255,255,.22);}
.frdot{width:5px;height:5px;background:#4ade80;border-radius:50%;animation:bp 2s ease-in-out infinite;}
</style>
</head>
<body>

<!-- NAV -->
<nav id="nav">
  <div class="nlogo">
    <div class="nicon">🔥</div>
    <div>
      <div class="ntitle">Damkar Kota Medan</div>
      <div class="nsub">Sistem Informasi Geografis</div>
    </div>
  </div>
  <div class="nmenu">
    <a href="#fitur" class="nlink">Fitur</a>
    <a href="#lokasi" class="nlink">Lokasi</a>
    <a href="<?= base_url('peta') ?>" class="nbtn">Buka Peta</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-wrap">
    <div class="hleft">
      <div class="hbadge"><div class="hbdot"></div>Siaga 24 Jam · Kota Medan</div>
      <h1>
        Peta Lokasi
        <span class="red">Pemadam Kebakaran</span>
        <span class="dim">Kota Medan</span>
      </h1>
      <p class="hdesc">Temukan pos pemadam kebakaran terdekat, lihat jalur rute antar pos, dan cakupan wilayah layanan secara interaktif.</p>
      <div class="hbtns">
        <a href="<?= base_url('peta') ?>" class="hb1">🗺️ Buka Peta</a>
        <a href="#fitur" class="hb2">Pelajari lebih lanjut</a>
      </div>
    </div>

    <div class="hright">
      <div class="hcard">
        <div class="hcbar">
          <div class="hcd" style="background:#FF5F57"></div>
          <div class="hcd" style="background:#FEBC2E"></div>
          <div class="hcd" style="background:#28C840"></div>
          <span class="hcurl">sig-damkar-medan / peta</span>
        </div>
        <div class="hcmap">
          <div class="hcgrid"></div>
          <div class="hcglow"></div>
          <svg class="hcsvg" viewBox="0 0 400 220">
            <line x1="192" y1="115" x2="268" y2="88" stroke="rgba(88,166,255,.2)" stroke-width="1.5" stroke-dasharray="6,5"/>
            <line x1="192" y1="115" x2="135" y2="150" stroke="rgba(88,166,255,.2)" stroke-width="1.5" stroke-dasharray="6,5"/>
            <line x1="192" y1="115" x2="228" y2="172" stroke="rgba(88,166,255,.18)" stroke-width="1.5" stroke-dasharray="6,5"/>
            <line x1="192" y1="115" x2="244" y2="52" stroke="rgba(88,166,255,.14)" stroke-width="1" stroke-dasharray="5,5"/>
            <line x1="268" y1="88" x2="304" y2="128" stroke="rgba(88,166,255,.12)" stroke-width="1" stroke-dasharray="4,5"/>
            <polygon points="162,78,238,70,265,146,208,176,146,153,138,103" fill="rgba(196,30,10,.05)" stroke="rgba(196,30,10,.18)" stroke-width="1.2" stroke-dasharray="5,4"/>
          </svg>
          <div class="pin" style="top:43%;left:44%">
            <div class="pin-c" style="background:#C41E0A;color:#C41E0A"></div>
            <div class="pin-t">Kantor Pusat</div>
          </div>
          <div class="pin" style="top:28%;left:63%;animation-delay:.5s">
            <div class="pin-c" style="background:#D97706;color:#D97706"></div>
            <div class="pin-t">UPT Tembung</div>
          </div>
          <div class="pin" style="top:58%;left:31%;animation-delay:1s">
            <div class="pin-c" style="background:#059669;color:#059669"></div>
            <div class="pin-t">UPT Helvetia</div>
          </div>
          <div class="pin" style="top:70%;left:54%;animation-delay:1.4s">
            <div class="pin-c" style="background:#059669;color:#059669"></div>
            <div class="pin-t">Pos Amplas</div>
          </div>
          <div class="pin" style="top:18%;left:58%;animation-delay:.3s">
            <div class="pin-c" style="background:#D97706;color:#D97706"></div>
            <div class="pin-t">UPT Belawan</div>
          </div>
        </div>
        <div class="hcinfo">
          <div class="hci"><div class="hcil">Status</div><div class="hciv" style="color:#4ADE80">● Online</div></div>
          <div class="hci"><div class="hcil">Total Pos</div><div class="hciv" style="color:#FF6347">10 Lokasi</div></div>
          <div class="hci"><div class="hcil">Wilayah</div><div class="hciv" style="color:#60A5FA">8 Kecamatan</div></div>
          <div class="hci"><div class="hcil">Darurat</div><div class="hciv" style="color:#FBBF24">0811-6566-113</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="feat-sec" id="fitur">
  <div style="max-width:980px;margin:0 auto;">
    <span class="stag">Fitur Peta</span>
    <h2 class="stitle">Apa yang Bisa Kamu<br>Temukan di <em>Peta</em></h2>
    <div class="fgrid">
      <div class="fcard">
        <div class="ficon">📍</div>
        <div class="fname">Lokasi Pos Damkar</div>
        <div class="fdesc">Semua pos pemadam aktif di Kota Medan dengan marker berwarna berbeda sesuai tipe fasilitas.</div>
      </div>
      <div class="fcard">
        <div class="ficon">🛣️</div>
        <div class="fname">Rute Antar Pos</div>
        <div class="fdesc">Jalur penghubung antar pos ditampilkan untuk memudahkan koordinasi penanganan kebakaran.</div>
      </div>
      <div class="fcard">
        <div class="ficon">🗺️</div>
        <div class="fname">Wilayah Kecamatan</div>
        <div class="fdesc">Batas kecamatan divisualisasikan dengan warna berbeda agar mudah melihat cakupan per wilayah.</div>
      </div>
      <div class="fcard">
        <div class="ficon">🔍</div>
        <div class="fname">Filter Wilayah</div>
        <div class="fdesc">Saring tampilan berdasarkan kecamatan atau tipe pos — hasilnya langsung diperbarui di peta.</div>
      </div>
      <div class="fcard">
        <div class="ficon">⭐</div>
        <div class="fname">Ulasan Pengguna</div>
        <div class="fdesc">Baca dan tulis ulasan tentang pelayanan tiap pos berdasarkan pengalaman nyata masyarakat.</div>
      </div>
      <div class="fcard">
        <div class="ficon">ℹ️</div>
        <div class="fname">Info Detail</div>
        <div class="fdesc">Alamat, koordinat, telepon, dan deskripsi lengkap tersedia saat kamu klik marker di peta.</div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="about-sec" id="lokasi">
  <div class="about-inner">
    <div class="about-left">
      <span class="atag">Tentang</span>
      <h2 class="atitle">Dinas Pemadam<br><em>Kebakaran Medan</em></h2>
      <p>Dinas Pemadam Kebakaran dan Penyelamatan Kota Medan bertugas melindungi masyarakat dari ancaman kebakaran dan bencana lainnya.</p>
      <p>Dengan <strong>10 pos aktif</strong> yang tersebar di seluruh penjuru kota, tim kami siap merespons setiap kedaruratan 24 jam sehari, 7 hari seminggu.</p>
      <p>Untuk kedaruratan, segera hubungi <strong>0811-6566-113</strong> atau gunakan peta untuk menemukan pos terdekat dari lokasi kamu.</p>
    </div>
    <div class="locs">
      <div class="loc">
        <span class="loc-i">🏛️</span>
        <div><div class="loc-n">Kantor Pusat Disdamkar</div><div class="loc-s">Jl. Candi Borobudur No.2, Medan Petisah</div></div>
        <span class="loc-b br">Pusat</span>
      </div>
      <div class="loc">
        <span class="loc-i">🚒</span>
        <div><div class="loc-n">UPT Medan Tembung</div><div class="loc-s">Medan Tembung, Kota Medan</div></div>
        <span class="loc-b bb">UPT</span>
      </div>
      <div class="loc">
        <span class="loc-i">🚒</span>
        <div><div class="loc-n">UPT Medan Amplas</div><div class="loc-s">Timbang Deli, Medan Amplas</div></div>
        <span class="loc-b bb">UPT</span>
      </div>
      <div class="loc">
        <span class="loc-i">🚒</span>
        <div><div class="loc-n">UPT Belawan & UPT Helvetia</div><div class="loc-s">Belawan · Jl. Gaperta Ujung</div></div>
        <span class="loc-b bb">UPT</span>
      </div>
      <div class="loc">
        <span class="loc-i">🧯</span>
        <div><div class="loc-n">5 Pos Pemadam</div><div class="loc-s">Tuntungan · Percut · Sunggal · Merangin · Deli Tua</div></div>
        <span class="loc-b bg">Pos</span>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-sec">
  <div class="cta-inner">
    <h2 class="ctitle">Temukan Pos<br><em>Terdekat</em> dari Kamu</h2>
    <p class="cdesc">Buka peta interaktif dan lihat informasi lengkap seluruh pos pemadam kebakaran di Kota Medan.</p>
    <a href="<?= base_url('peta') ?>" class="cbtn">🗺️ Buka Peta Sekarang</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="fl"><strong>Dinas Pemadam Kebakaran & Penyelamatan Kota Medan</strong> · 2025</div>
  <div class="fr"><div class="frdot"></div>Sistem aktif 24/7</div>
</footer>

<script>
window.addEventListener('scroll',()=>{
  document.getElementById('nav').classList.toggle('on',scrollY>50);
});
</script>
</body>
</html>