<?php ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>SIG Pemadam Kebakaran – Kota Medan</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css"/>
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.min.js"></script>
<style>
:root{
  --red:#E02020;--red2:#FF3B30;
  --navy:#0A1628;--navy2:#152340;--navy3:#1E3A6E;
  --blue:#1A6FFF;--blue2:#4D94FF;
  --white:#FFFFFF;--gray:#F7F8FC;--gray2:#EAECF4;--gray3:#8E99B5;
  --green:#00C875;--amber:#FF9500;--purple:#7B2FFF;
  --sidebar:310px;--header:60px;
  --shadow:0 2px 16px rgba(10,22,40,.08);
  --shadow-lg:0 8px 40px rgba(10,22,40,.14);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--gray);color:#1A2540;height:100vh;display:flex;flex-direction:column;overflow:hidden;}

/* ── HEADER ── */
header{
  height:var(--header);flex-shrink:0;
  background:linear-gradient(135deg,var(--navy) 0%,var(--navy2) 100%);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 20px;z-index:1000;
  box-shadow:0 2px 20px rgba(0,0,0,.3);
}
.hl{display:flex;align-items:center;gap:12px;}
.hlogo{
  width:36px;height:36px;background:var(--red);border-radius:9px;
  display:flex;align-items:center;justify-content:center;font-size:18px;
  box-shadow:0 3px 12px rgba(224,32,32,.45);
}
.htitle{font-size:14px;font-weight:800;color:#fff;letter-spacing:.2px;}
.hsub{font-size:8px;color:rgba(255,255,255,.38);letter-spacing:2.5px;text-transform:uppercase;font-family:'JetBrains Mono',monospace;margin-top:1px;}
.hr{display:flex;align-items:center;gap:10px;}
.htime{font-family:'JetBrains Mono',monospace;font-size:11px;color:rgba(255,255,255,.4);}
.hbadge{display:flex;align-items:center;gap:6px;background:rgba(224,32,32,.15);border:1px solid rgba(224,32,32,.3);color:#FF9EA0;font-size:10px;font-weight:700;padding:5px 13px;border-radius:20px;letter-spacing:.3px;}
.hdot{width:6px;height:6px;background:#34D399;border-radius:50%;animation:blink 1.5s ease-in-out infinite;}
@keyframes blink{0%,100%{opacity:1;}50%{opacity:.2;}}

/* ── LAYOUT ── */
.layout{display:flex;flex:1;overflow:hidden;}

/* ── SIDEBAR ── */
.sidebar{
  width:var(--sidebar);flex-shrink:0;
  background:var(--white);
  border-right:1px solid var(--gray2);
  display:flex;flex-direction:column;overflow:hidden;
  box-shadow:2px 0 16px rgba(10,22,40,.06);
}

/* Stats top */
.sb-top{
  background:linear-gradient(135deg,var(--navy),var(--navy3));
  padding:14px 16px;flex-shrink:0;
}
.sb-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
.sb-stat{
  background:rgba(255,255,255,.09);border-radius:10px;
  padding:10px 6px;text-align:center;
  border:1px solid rgba(255,255,255,.07);
  transition:background .2s;
}
.sb-stat:hover{background:rgba(255,255,255,.14);}
.sb-stat .n{font-size:22px;font-weight:900;color:#fff;line-height:1;}
.sb-stat .l{font-size:7px;color:rgba(255,255,255,.45);letter-spacing:1.5px;text-transform:uppercase;margin-top:2px;font-family:'JetBrains Mono',monospace;}

/* Filter section */
.sb-filter{padding:14px 14px 12px;border-bottom:1px solid var(--gray2);}
.fl{font-size:9px;color:var(--gray3);letter-spacing:1.5px;text-transform:uppercase;font-weight:700;display:block;margin-bottom:5px;font-family:'JetBrains Mono',monospace;}
.fselect{
  width:100%;background:var(--gray);
  border:1.5px solid var(--gray2);color:#1A2540;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:11px;font-weight:600;padding:8px 10px;
  border-radius:9px;margin-bottom:10px;outline:none;
  transition:all .2s;
}
.fselect:focus{border-color:var(--blue2);background:#fff;box-shadow:0 0 0 3px rgba(26,111,255,.1);}
.ftypes{display:flex;gap:5px;}
.ftype{
  flex:1;background:var(--gray);border:1.5px solid var(--gray2);
  color:var(--gray3);font-size:10px;font-weight:700;
  padding:6px 3px;border-radius:9px;cursor:pointer;
  transition:all .2s;text-align:center;
}
.ftype:hover{border-color:var(--blue);color:var(--blue);}
.ftype.on{background:var(--navy);border-color:var(--navy);color:#fff;box-shadow:0 2px 8px rgba(10,22,40,.2);}

/* Tools section */
.sb-tools{padding:12px 14px;border-bottom:1px solid var(--gray2);background:#FAFBFF;}
.sb-tools .fl{margin-bottom:8px;}
.coord-row{display:flex;gap:6px;margin-bottom:8px;}
.coord-input{
  flex:1;background:#fff;border:1.5px solid var(--gray2);
  color:#1A2540;font-family:'JetBrains Mono',monospace;
  font-size:10px;font-weight:600;padding:7px 8px;
  border-radius:8px;outline:none;transition:all .2s;
}
.coord-input:focus{border-color:var(--purple);box-shadow:0 0 0 3px rgba(123,47,255,.1);}
.tools-grid{display:grid;grid-template-columns:1fr 1fr;gap:6px;}
.coord-row{display:flex;gap:6px;margin-bottom:8px;}
.coord-input{flex:1;background:#fff;border:1.5px solid var(--gray2);color:#1A2540;font-family:'JetBrains Mono',monospace;font-size:10px;padding:7px 8px;border-radius:8px;outline:none;transition:all .2s;}
.coord-input:focus{border-color:var(--purple);box-shadow:0 0 0 3px rgba(123,47,255,.1);}
.tool-btn{
  display:flex;align-items:center;justify-content:center;gap:5px;
  background:#fff;border:1.5px solid var(--gray2);
  color:#334155;font-family:'Plus Jakarta Sans',sans-serif;
  font-size:10px;font-weight:700;padding:8px 5px;
  border-radius:9px;cursor:pointer;transition:all .2s;
  box-shadow:var(--shadow);
}
.tool-btn:hover{border-color:var(--navy3);color:var(--navy);background:#F0F4FF;transform:translateY(-1px);}
.tool-btn.active{background:var(--navy);border-color:var(--navy);color:#fff;box-shadow:0 3px 12px rgba(10,22,40,.25);}

/* Wilayah badge */
.wb{
  margin:10px 14px 0;
  background:linear-gradient(135deg,#FFF0F0,#FFE0E0);
  border:1px solid #FFBDBD;border-radius:11px;
  padding:10px 14px;display:none;align-items:center;gap:12px;
}
.wb.show{display:flex;}
.wb-num{font-size:32px;font-weight:900;color:var(--red);line-height:1;}
.wb-text{font-size:11px;color:#B91C1C;font-weight:600;line-height:1.5;}

/* List */
.sb-list{flex:1;overflow-y:auto;padding:8px;}
.sb-list::-webkit-scrollbar{width:4px;}
.sb-list::-webkit-scrollbar-track{background:var(--gray);}
.sb-list::-webkit-scrollbar-thumb{background:var(--gray2);border-radius:2px;}

.scard{
  border-radius:11px;padding:11px 12px;cursor:pointer;
  border:1.5px solid var(--gray2);margin-bottom:6px;
  background:var(--white);transition:all .22s;
  box-shadow:0 1px 4px rgba(10,22,40,.04);
}
.scard:hover{
  border-color:#A5B4FC;
  box-shadow:0 4px 16px rgba(26,111,255,.1);
  transform:translateX(3px);
}
.scard.active{
  border-color:var(--red);background:#FFF8F8;
  box-shadow:0 4px 16px rgba(224,32,32,.12);
}
.sc-top{display:flex;align-items:flex-start;gap:9px;}
.sc-ico{
  width:32px;height:32px;border-radius:9px;
  display:flex;align-items:center;justify-content:center;
  font-size:16px;flex-shrink:0;
}
.sc-name{font-size:11.5px;font-weight:700;line-height:1.35;color:#1A2540;}
.sc-meta{margin-top:5px;padding-left:41px;display:flex;flex-direction:column;gap:2px;}
.sc-meta span{font-size:9.5px;color:var(--gray3);display:flex;align-items:center;gap:3px;}
.sc-bot{display:flex;align-items:center;justify-content:space-between;margin-top:5px;padding-left:41px;}
.tag{font-size:8px;padding:2px 8px;border-radius:8px;font-weight:800;letter-spacing:.3px;}
.t-pusat{background:#FFE4E4;color:#C41E0A;}
.t-upt{background:#FEF3C7;color:#B45309;}
.t-pos{background:#D1FAE5;color:#047857;}
.sc-stars{font-size:10px;color:#F59E0B;font-weight:700;}

/* MAP */
.map-wrap{flex:1;position:relative;overflow:hidden;}
#map{width:100%;height:100%;}

/* Leaflet popup */
.leaflet-popup-content-wrapper{
  border-radius:16px !important;
  box-shadow:0 12px 40px rgba(10,22,40,.18) !important;
  border:1px solid var(--gray2) !important;
  padding:0 !important;
}
.leaflet-popup-content{margin:0 !important;padding:0 !important;}
.leaflet-popup-tip-container{display:none !important;}
.leaflet-popup-close-button{
  top:10px !important;right:12px !important;
  color:var(--gray3) !important;font-size:18px !important;
  width:26px !important;height:26px !important;
  background:var(--gray) !important;
  border-radius:6px !important;
  display:flex !important;align-items:center !important;justify-content:center !important;
}

/* Legend */
.legend{
  position:absolute;bottom:20px;left:14px;z-index:800;
  background:rgba(255,255,255,.97);
  border:1px solid var(--gray2);border-radius:13px;
  padding:12px 16px;
  box-shadow:var(--shadow-lg);
  backdrop-filter:blur(12px);
}
.leg-title{font-size:8px;color:var(--gray3);letter-spacing:2px;text-transform:uppercase;font-weight:800;margin-bottom:8px;font-family:'JetBrains Mono',monospace;}
.li{display:flex;align-items:center;gap:8px;margin-bottom:5px;font-size:10px;font-weight:600;color:#334155;}
.li:last-child{margin-bottom:0;}
.ld{width:11px;height:11px;border-radius:50%;flex-shrink:0;}
.ll{width:20px;height:0;border-top:2.5px dashed #1A6FFF;flex-shrink:0;}
.lp{width:15px;height:10px;border-radius:3px;flex-shrink:0;opacity:.55;}
.lu{width:11px;height:11px;border-radius:50%;border:2.5px solid var(--purple);flex-shrink:0;}

/* Result panel */
.result-panel{
  position:absolute;bottom:20px;right:14px;z-index:800;
  background:rgba(255,255,255,.98);
  border:1px solid var(--gray2);border-radius:14px;
  padding:14px;width:280px;
  box-shadow:var(--shadow-lg);
  backdrop-filter:blur(12px);
  display:none;
}
.result-panel.show{display:block;animation:slideUp .2s ease;}
@keyframes slideUp{from{transform:translateY(8px);opacity:0;}to{transform:translateY(0);opacity:1;}}
.rp-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.rp-title{font-size:12px;font-weight:800;color:#1A2540;}
.rp-close{background:var(--gray);border:none;cursor:pointer;color:var(--gray3);font-size:14px;width:24px;height:24px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:all .2s;}
.rp-close:hover{background:var(--red);color:#fff;}
.rp-item{
  display:flex;align-items:center;gap:9px;
  padding:9px 10px;background:var(--gray);
  border-radius:9px;margin-bottom:5px;
  border:1px solid var(--gray2);transition:all .2s;
}
.rp-item:hover{border-color:#A5B4FC;background:#F5F7FF;}
.rp-item:last-child{margin-bottom:0;}
.rp-ico{font-size:17px;flex-shrink:0;}
.rp-name{font-size:11px;font-weight:700;color:#1A2540;line-height:1.3;}
.rp-sub{font-size:9px;color:var(--gray3);margin-top:1px;}
.rp-dist{
  margin-left:auto;flex-shrink:0;
  font-size:9px;font-weight:800;color:var(--purple);
  background:#F3EEFF;padding:3px 8px;border-radius:7px;
  border:1px solid #DDD0FF;white-space:nowrap;
}

/* ── POPUP SLIDE KANAN ── */
.pp{
  position:absolute;top:0;right:-440px;width:420px;height:100%;
  background:var(--white);border-left:1px solid var(--gray2);
  z-index:900;display:flex;flex-direction:column;
  transition:right .38s cubic-bezier(.4,0,.2,1);
  box-shadow:-8px 0 40px rgba(10,22,40,.1);
}
.pp.open{right:0;}

/* Close button */
.pp-x{
  position:absolute;top:12px;right:14px;
  width:30px;height:30px;border-radius:8px;
  background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);
  color:#fff;font-size:14px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  transition:all .2s;z-index:10;
}
.pp-x:hover{background:rgba(255,255,255,.25);}

/* Hero section */
.pp-hero{
  flex-shrink:0;padding:20px 20px 16px;
  background:linear-gradient(135deg,var(--navy) 0%,var(--navy3) 100%);
  position:relative;overflow:hidden;
}
.pp-hero::before{
  content:'';position:absolute;top:-60px;right:-60px;
  width:180px;height:180px;border-radius:50%;
  background:rgba(255,255,255,.04);
}
.pp-hero::after{
  content:'🔥';position:absolute;right:-10px;bottom:-20px;
  font-size:100px;opacity:.05;
}
.pp-badge{
  display:inline-flex;align-items:center;gap:5px;
  font-size:9px;padding:4px 10px;border-radius:10px;
  font-weight:700;letter-spacing:1px;text-transform:uppercase;
  background:rgba(255,255,255,.12);color:rgba(255,255,255,.7);
  margin-bottom:10px;border:1px solid rgba(255,255,255,.1);
}
.pp-name{font-size:16px;font-weight:800;color:#fff;line-height:1.25;margin-bottom:12px;}
.pp-rrow{display:flex;align-items:center;gap:10px;}
.pp-stars{font-size:16px;color:#FBBF24;letter-spacing:1px;}
.pp-rnum{font-size:26px;font-weight:900;color:#fff;line-height:1;}
.pp-rct{font-size:10px;color:rgba(255,255,255,.4);font-family:'JetBrains Mono',monospace;}

/* Tabs */
.pp-tabs{
  display:flex;border-bottom:2px solid var(--gray2);
  flex-shrink:0;background:#FAFBFF;
}
.pp-tab{
  flex:1;padding:12px 5px;font-size:10px;font-weight:700;
  cursor:pointer;border-bottom:2.5px solid transparent;
  color:var(--gray3);transition:all .2s;text-align:center;
  letter-spacing:.5px;text-transform:uppercase;margin-bottom:-2px;
}
.pp-tab:hover{color:#1A2540;background:rgba(26,111,255,.04);}
.pp-tab.on{color:var(--red);border-bottom-color:var(--red);background:#fff;}

/* Body */
.pp-body{flex:1;overflow-y:auto;padding:16px;}
.pp-body::-webkit-scrollbar{width:4px;}
.pp-body::-webkit-scrollbar-thumb{background:var(--gray2);border-radius:2px;}
.tc{display:none;}
.tc.on{display:block;}

/* Info grid */
.ig{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;}
.ib{
  background:var(--gray);border-radius:10px;
  padding:10px 12px;border:1px solid var(--gray2);
  transition:border-color .2s;
}
.ib:hover{border-color:#A5B4FC;}
.ibl{
  font-size:8px;color:var(--gray3);letter-spacing:1.5px;
  text-transform:uppercase;font-weight:700;margin-bottom:3px;
  font-family:'JetBrains Mono',monospace;
}
.ibv{font-size:12px;font-weight:700;color:#1A2540;}
.ibv.coord{font-family:'JetBrains Mono',monospace;font-size:10px;color:var(--blue);}
.ifw{
  background:var(--gray);border-radius:10px;
  padding:10px 12px;margin-bottom:8px;
  border:1px solid var(--gray2);transition:border-color .2s;
}
.ifw:hover{border-color:#A5B4FC;}

/* Rute button */
.rute-btn{
  width:100%;
  background:linear-gradient(135deg,var(--purple),#5B21B6);
  color:#fff;border:none;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:12px;font-weight:700;padding:12px;
  border-radius:10px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:8px;
  transition:all .3s;margin-top:4px;
  box-shadow:0 4px 16px rgba(123,47,255,.3);
}
.rute-btn:hover{opacity:.9;transform:translateY(-2px);box-shadow:0 6px 22px rgba(123,47,255,.45);}

/* Deskripsi */
.desk{font-size:13px;line-height:1.85;color:#475569;}

/* Ulasan form */
.uf{
  background:linear-gradient(135deg,#F5F3FF,#EDE9FE);
  border:1.5px solid #C4B5FD;border-radius:12px;
  padding:14px;margin-bottom:14px;
}
.uf-title{font-size:10px;color:var(--purple);letter-spacing:1px;text-transform:uppercase;font-weight:800;margin-bottom:10px;}
.fi{
  width:100%;background:#fff;border:1.5px solid var(--gray2);
  color:#1A2540;font-family:'Plus Jakarta Sans',sans-serif;
  font-size:11px;font-weight:500;padding:9px 11px;
  border-radius:9px;margin-bottom:7px;outline:none;transition:all .2s;
}
.fi:focus{border-color:var(--purple);box-shadow:0 0 0 3px rgba(123,47,255,.1);}
.sp-stars{display:flex;gap:5px;margin-bottom:8px;}
.sp-stars span{font-size:24px;cursor:pointer;color:#CBD5E0;transition:all .2s;}
.sp-stars span.on{color:#F59E0B;transform:scale(1.15);}
.sbtn{
  width:100%;
  background:linear-gradient(135deg,var(--purple),#6366F1);
  color:#fff;border:none;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:12px;font-weight:700;padding:10px;
  border-radius:9px;cursor:pointer;transition:all .2s;
  box-shadow:0 3px 12px rgba(123,47,255,.3);
}
.sbtn:hover{opacity:.9;transform:translateY(-1px);}

/* Ulasan list */
.ul-head{
  font-size:9px;color:var(--gray3);letter-spacing:1.5px;
  text-transform:uppercase;font-weight:700;margin-bottom:8px;
  font-family:'JetBrains Mono',monospace;
}
.ui{
  background:var(--gray);border-radius:10px;
  padding:11px 13px;margin-bottom:7px;
  border:1px solid var(--gray2);transition:border-color .2s;
}
.ui:hover{border-color:#A5B4FC;}
.ui-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;}
.ui-name{font-size:12px;font-weight:700;color:#1A2540;}
.ui-date{font-size:9px;color:var(--gray3);font-family:'JetBrains Mono',monospace;}
.ui-stars{font-size:13px;color:#F59E0B;margin-bottom:4px;letter-spacing:1px;}
.ui-text{font-size:12px;color:#475569;line-height:1.6;}
.no-ul{text-align:center;color:var(--gray3);font-size:12px;padding:20px 0;}

/* Loading */
.loading{
  position:absolute;inset:0;background:rgba(255,255,255,.94);
  z-index:999;display:flex;flex-direction:column;
  align-items:center;justify-content:center;gap:12px;
  backdrop-filter:blur(6px);transition:opacity .5s;
}
.loading.hide{opacity:0;pointer-events:none;}
.loader{
  width:40px;height:40px;
  border:3px solid var(--gray2);
  border-top-color:var(--red);
  border-radius:50%;animation:spin .8s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg);}}
.loading-text{font-size:12px;font-weight:600;color:var(--gray3);}
</style>
</head>
<body>

<header>
  <div class="hl">
    <div class="hlogo">🔥</div>
    <div>
      <div class="htitle">SIG PEMADAM KEBAKARAN MEDAN</div>
      <div class="hsub">Dinas Pemadam Kebakaran & Penyelamatan Kota Medan</div>
    </div>
  </div>
  <div class="hr">
    <div class="htime" id="htime"></div>
    <div class="hbadge"><div class="hdot"></div>SIAGA 24/7</div>
  </div>
</header>

<div class="layout">
  <div class="sidebar">
    <div class="sb-top">
      <div class="sb-stats">
        <div class="sb-stat"><div class="n" id="tc">0</div><div class="l">Lokasi</div></div>
        <div class="sb-stat"><div class="n"><?= count($kecamatan) ?></div><div class="l">Kecamatan</div></div>
        <div class="sb-stat"><div class="n">24/7</div><div class="l">Siaga</div></div>
      </div>
    </div>

    <div class="sb-filter">
      <label class="fl">🏙️ Filter Kecamatan</label>
      <select class="fselect" id="fkec" onchange="applyFilter()">
        <option value="">Semua Kecamatan</option>
        <?php foreach($kecamatan as $k): ?>
        <option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
        <?php endforeach; ?>
      </select>
      <label class="fl">🏷️ Tipe Fasilitas</label>
      <div class="ftypes">
        <button class="ftype on" onclick="setTipe('',this)">Semua</button>
        <button class="ftype" onclick="setTipe('pusat',this)">Pusat</button>
        <button class="ftype" onclick="setTipe('upt',this)">UPT</button>
        <button class="ftype" onclick="setTipe('pos',this)">Pos</button>
      </div>
    </div>

    <!-- Analisis Spasial -->
    <div class="sb-tools">
  <label class="fl">🔍 Analisis Spasial</label>
  <div class="coord-row">
    <input class="coord-input" id="inp-lat" placeholder="Latitude" type="number" step="any" value="3.5997834"/>
    <input class="coord-input" id="inp-lng" placeholder="Longitude" type="number" step="any" value="98.6665172"/>
  </div>
  <div class="tools-grid">
    <button class="tool-btn" onclick="cariDariInput()">🔍 Pos Terdekat</button>
    <button class="tool-btn" id="btn-klik" onclick="toggleKlikPeta()">📍 Klik Peta</button>
    <button class="tool-btn" onclick="getMyLocation()">📡 Lokasi Saya</button>
    <button class="tool-btn" onclick="resetSpatial()">🗑️ Reset</button>
  </div>
</div>

    <div class="wb" id="wb">
      <div class="wb-num" id="wbn">0</div>
      <div class="wb-text">pos damkar<br>di kecamatan ini</div>
    </div>

    <div class="sb-list" id="sl">
      <div style="text-align:center;padding:40px 20px;color:var(--gray3);">
        <div style="font-size:28px;margin-bottom:8px;">🗺️</div>
        <div style="font-size:11px;font-weight:600;">Memuat data...</div>
      </div>
    </div>
  </div>

  <div class="map-wrap">
    <div id="map"></div>

    <div class="loading" id="loading">
      <div class="loader"></div>
      <div class="loading-text">Memuat peta & data lokasi...</div>
    </div>

    <div class="legend">
      <div class="leg-title">Legenda</div>
      <div class="li"><div class="ld" style="background:#DC2626"></div>Kantor Pusat</div>
      <div class="li"><div class="ld" style="background:#D97706"></div>UPT Wilayah</div>
      <div class="li"><div class="ld" style="background:#059669"></div>Pos Pemadam</div>
      <div class="li"><div class="ll"></div>Rute Antar Pos</div>
      <div class="li"><div class="lp" style="background:#3B82F6;border:1.5px solid #3B82F6"></div>Wilayah Kecamatan</div>
      <div class="li"><div class="lu"></div>Titik Referensi</div>
    </div>

    <div class="result-panel" id="result-panel">
      <div class="rp-head">
        <div class="rp-title" id="rp-title">Hasil Analisis</div>
        <button class="rp-close" onclick="closeResult()">✕</button>
      </div>
      <div id="rp-content"></div>
    </div>

    <!-- POPUP SLIDE KANAN -->
    <div class="pp" id="pp">
      <button class="pp-x" onclick="closePP()">✕</button>
      <div class="pp-hero">
        <div class="pp-badge" id="pp-badge">—</div>
        <div class="pp-name" id="pp-name">—</div>
        <div class="pp-rrow">
          <div class="pp-stars" id="pp-stars">☆☆☆☆☆</div>
          <div class="pp-rnum" id="pp-rnum">0.0</div>
          <div class="pp-rct" id="pp-rct">(0 ulasan)</div>
        </div>
      </div>
      <div class="pp-tabs">
        <div class="pp-tab on" onclick="showTab('ov',this)">📋 Overview</div>
        <div class="pp-tab" onclick="showTab('ds',this)">📝 Deskripsi</div>
        <div class="pp-tab" onclick="showTab('ul',this)">⭐ Ulasan</div>
      </div>
      <div class="pp-body">
        <div class="tc on" id="tab-ov">
          <div class="ig">
            <div class="ib"><div class="ibl">Tipe</div><div class="ibv" id="ov-tipe">—</div></div>
            <div class="ib"><div class="ibl">Kecamatan</div><div class="ibv" id="ov-kec">—</div></div>
            <div class="ib"><div class="ibl">Latitude</div><div class="ibv coord" id="ov-lat">—</div></div>
            <div class="ib"><div class="ibl">Longitude</div><div class="ibv coord" id="ov-lng">—</div></div>
          </div>
          <div class="ifw"><div class="ibl">📍 Alamat</div><div class="ibv" id="ov-alamat">—</div></div>
          <div class="ifw"><div class="ibl">📞 Telepon</div><div class="ibv" id="ov-telp">—</div></div>
          <div class="ifw"><div class="ibl">⏰ Operasional</div><div class="ibv" style="color:#059669;">✅ Buka 24 Jam / 7 Hari</div></div>
          <button onclick="getLocationAndRoute(document.getElementById('ov-lat').textContent, document.getElementById('ov-lng').textContent, document.getElementById('pp-name').textContent)" style="
  width:100%;
  background:linear-gradient(135deg,#7C3AED,#6366F1);
  color:#fff;border:none;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:12px;font-weight:700;
  padding:11px;border-radius:8px;
  cursor:pointer;margin-top:4px;
  display:flex;align-items:center;justify-content:center;gap:8px;
">
  🗺️ Lihat Rute
</button>
        </div>
        <div class="tc" id="tab-ds">
          <div class="desk" id="ov-desk">—</div>
        </div>
        <div class="tc" id="tab-ul">
          <div class="uf">
            <div class="uf-title">✍️ Tulis Ulasan</div>
            <input class="fi" type="text" id="ul-nama" placeholder="Nama kamu"/>
            <div class="sp-stars" id="sp-stars">
              <span onclick="setStar(1)">★</span>
              <span onclick="setStar(2)">★</span>
              <span onclick="setStar(3)">★</span>
              <span onclick="setStar(4)">★</span>
              <span onclick="setStar(5)">★</span>
            </div>
            <textarea class="fi" id="ul-kom" rows="3" placeholder="Ceritakan pengalamanmu..."></textarea>
            <button class="sbtn" onclick="submitUlasan()">🚀 Kirim Ulasan</button>
          </div>
          <div class="ul-head">💬 Ulasan Pengguna</div>
          <div id="ulasan-list"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const BASE='<?= base_url() ?>';
let selRating=0,actId=null,actTipe='';
let markers={},ruteLines=[],polyLayers=[];
let refMarker=null,refCircle=null;
let spatialLines=[];
let klikMode=false;

// Clock
setInterval(()=>{
  const n=new Date();
  document.getElementById('htime').textContent=
    n.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'})+' WIB';
},1000);

// MAP
const map=L.map('map',{center:[3.59,98.67],zoom:12,zoomControl:false});
L.control.zoom({position:'bottomright'}).addTo(map);
L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
  attribution:'© Google Maps',maxZoom:20
}).addTo(map);

const CFG={
  pusat:{color:'#DC2626',bg:'#FEE2E2',icon:'🏛️',label:'Kantor Pusat'},
  upt:  {color:'#D97706',bg:'#FEF3C7',icon:'🚒',label:'UPT Wilayah'},
  pos:  {color:'#059669',bg:'#D1FAE5',icon:'🧯',label:'Pos Pemadam'}
};

function mkIcon(tipe){
  const c=CFG[tipe];
  return L.divIcon({
    className:'',
    html:`<div style="width:42px;height:42px;background:${c.color};border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,.22);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);font-size:17px;">${c.icon}</span></div>`,
    iconSize:[42,42],iconAnchor:[21,42],popupAnchor:[0,-44]
  });
}

// ── QUICK POPUP ───────────────────────────────────────────────
function showQuickPopup(f){
  const c=CFG[f.tipe];
  const r=parseFloat(f.rating_rata)||0;
  L.popup({maxWidth:260,closeButton:true,className:'custom-qpopup'})
    .setLatLng([parseFloat(f.latitude),parseFloat(f.longitude)])
    .setContent(`
      <div style="font-family:'Plus Jakarta Sans',sans-serif;padding:14px 14px 12px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
          <div style="width:36px;height:36px;background:${c.bg};border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">${c.icon}</div>
          <div>
            <div style="font-size:12px;font-weight:800;color:#1A2540;line-height:1.3;">${f.nama}</div>
            <div style="font-size:9.5px;color:#94A3B8;margin-top:1px;">🏙️ ${f.nama_kecamatan||'—'}</div>
          </div>
        </div>
        <div style="font-size:10px;color:#94A3B8;margin-bottom:3px;line-height:1.5;">📍 ${f.alamat||'—'}</div>
        <div style="font-size:11px;color:#F59E0B;margin-bottom:11px;">${starStr(r)} <span style="color:#94A3B8;font-size:10px;">${r.toFixed(1)} · ${f.jumlah_ulasan||0} ulasan</span></div>
        <button onclick="openPP(${f.id})" style="width:100%;background:#0F2040;color:#fff;border:none;font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:700;padding:9px;border-radius:8px;cursor:pointer;">
          Lihat Selengkapnya →
        </button>
      </div>
    `).openOn(map);
  setActive(f.id);
}

// ── POLYGON ───────────────────────────────────────────────────
function loadPoly(){
  fetch(BASE+'api/kecamatan').then(r=>r.json()).then(data=>{
    polyLayers.forEach(p=>map.removeLayer(p));
    polyLayers=[];
    const colors=['#E63946','#1D4ED8','#059669','#7C3AED','#D97706','#0D9488','#DB2777','#EA580C'];
    data.forEach((k,i)=>{
      if(!k.geojson)return;
      const col=k.warna||colors[i%colors.length];
      const gj=JSON.parse(k.geojson);
      const coords=gj.coordinates[0].map(c=>[c[1],c[0]]);
      const poly=L.polygon(coords,{color:col,weight:2,opacity:.8,fillColor:col,fillOpacity:.1,dashArray:'6,5'}).addTo(map);
      poly.bindTooltip(`<div style="font-family:'Plus Jakarta Sans',sans-serif;"><b style="color:${col};">🏙️ ${k.nama}</b><br><span style="font-size:10px;">📍 ${k.jumlah_fasilitas} pos damkar</span></div>`,{sticky:true});
      poly.on('mouseover',function(){this.setStyle({fillOpacity:.22,weight:3});});
      poly.on('mouseout', function(){this.setStyle({fillOpacity:.1,weight:2});});
      poly.on('click',()=>{
        document.getElementById('fkec').value=k.id;
        applyFilter();
        map.fitBounds(poly.getBounds(),{padding:[30,30]});
      });
      const center=poly.getBounds().getCenter();
      L.marker(center,{icon:L.divIcon({
        className:'',
        html:`<div style="background:${col};color:#fff;font-size:7.5px;font-weight:800;padding:2px 7px;border-radius:7px;white-space:nowrap;box-shadow:0 2px 5px rgba(0,0,0,.18);">${k.nama}</div>`,
        iconAnchor:[36,9]
      })}).addTo(map);
      polyLayers.push(poly);
    });
  });
}

// ── RUTE ──────────────────────────────────────────────────────
function loadRute(){
  fetch(BASE+'api/rute').then(r=>r.json()).then(data=>{
    ruteLines.forEach(l=>map.removeLayer(l));
    ruteLines=[];
    data.forEach(r=>{
      if(!r.dari_lat||!r.ke_lat)return;
      const line=L.polyline([[r.dari_lat,r.dari_lng],[r.ke_lat,r.ke_lng]],
        {color:'#1D4ED8',weight:2.5,opacity:.65,dashArray:'10,7'}
      ).addTo(map).bindTooltip(`<b>${r.nama_rute}</b><br><span style="font-size:10px;">${r.jarak_km} km</span>`,{sticky:true});
      ruteLines.push(line);
    });
  });
}

// ── FILTER ────────────────────────────────────────────────────
function applyFilter(){
  const kec=document.getElementById('fkec').value;
  let url=BASE+'api/fasilitas?';
  if(kec)url+='kecamatan_id='+kec+'&';
  if(actTipe)url+='tipe='+actTipe;
  document.getElementById('wb').classList.toggle('show',!!kec);
  loadFas(url);
}

function setTipe(tipe,btn){
  actTipe=tipe;
  document.querySelectorAll('.ftype').forEach(b=>b.className='ftype');
  btn.classList.add('on');
  applyFilter();
}

function loadFas(url){
  Object.values(markers).forEach(m=>map.removeLayer(m));
  markers={};
  fetch(url).then(r=>r.json()).then(data=>{
    document.getElementById('tc').textContent=data.length;
    document.getElementById('wbn').textContent=data.length;
    buildList(data);
    data.forEach(f=>{
      const m=L.marker([parseFloat(f.latitude),parseFloat(f.longitude)],{icon:mkIcon(f.tipe)})
        .addTo(map)
        .on('click',()=>showQuickPopup(f));
      markers[f.id]=m;
    });
    if(data.length>0){
      const b=L.latLngBounds(data.map(f=>[parseFloat(f.latitude),parseFloat(f.longitude)]));
      map.fitBounds(b,{padding:[50,50]});
    }
    document.getElementById('loading').classList.add('hide');
    setTimeout(()=>document.getElementById('loading').style.display='none',500);
  });
}

function buildList(data){
  const sl=document.getElementById('sl');
  if(!data.length){
    sl.innerHTML='<div style="text-align:center;padding:40px;color:var(--gray3);"><div style="font-size:26px;">😔</div><div style="font-size:11px;margin-top:7px;font-weight:600;">Tidak ada data</div></div>';
    return;
  }
  sl.innerHTML=data.map(f=>{
    const c=CFG[f.tipe];
    const r=parseFloat(f.rating_rata)||0;
    return `<div class="scard" id="c${f.id}" onclick="cardClick(${f.id},${f.latitude},${f.longitude})">
      <div class="sc-top">
        <div class="sc-ico" style="background:${c.bg};">${c.icon}</div>
        <div class="sc-name">${f.nama}</div>
      </div>
      <div class="sc-meta">
        <span>📍 ${f.alamat||'—'}</span>
        <span>🏙️ ${f.nama_kecamatan||'—'}</span>
      </div>
      <div class="sc-bot">
        <span class="tag t-${f.tipe}">${f.tipe.toUpperCase()}</span>
        <span class="sc-stars">${starStr(r)} ${r.toFixed(1)} (${f.jumlah_ulasan||0})</span>
      </div>
    </div>`;
  }).join('');
}

function cardClick(id,lat,lng){
  map.flyTo([parseFloat(lat),parseFloat(lng)],16,{duration:1.1});
  openPP(id);setActive(id);
}

function setActive(id){
  document.querySelectorAll('.scard').forEach(c=>c.classList.remove('active'));
  const el=document.getElementById('c'+id);
  if(el){el.classList.add('active');el.scrollIntoView({behavior:'smooth',block:'nearest'});}
}

// ── ANALISIS SPASIAL ──────────────────────────────────────────
function setRefMarker(lat,lng){
  if(refMarker)map.removeLayer(refMarker);
  if(refCircle)map.removeLayer(refCircle);
  refMarker=L.marker([lat,lng],{
    icon:L.divIcon({
      className:'',
      html:`<div style="width:18px;height:18px;background:#7C3AED;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 10px rgba(124,58,237,.6);"></div>`,
      iconSize:[18,18],iconAnchor:[9,9]
    })
  }).addTo(map).bindPopup(`<b style="font-family:'Plus Jakarta Sans',sans-serif;">📍 Titik Referensi</b><br><span style="font-size:10px;">${lat.toFixed(6)}, ${lng.toFixed(6)}</span>`).openPopup();
  refCircle=L.circle([lat,lng],{
    radius:10000,
    color:'#7C3AED',weight:1.5,opacity:.5,
    fillColor:'#7C3AED',fillOpacity:.05,
    dashArray:'8,6'
  }).addTo(map);
}

function cariPosTermekat(lat,lng){
  spatialLines.forEach(l=>map.removeLayer(l));
  spatialLines=[];
  setRefMarker(lat,lng);
  document.getElementById('inp-lat').value=lat.toFixed(7);
  document.getElementById('inp-lng').value=lng.toFixed(7);

  fetch(`${BASE}api/terdekat?lat=${lat}&lng=${lng}`)
    .then(r=>r.json())
    .then(data=>{
      if(!data.length){
        showResult('Tidak ada hasil','<div style="text-align:center;color:#94A3B8;font-size:11px;padding:10px;">Tidak ada pos ditemukan</div>');
        return;
      }
      let html=`<div style="font-size:10px;color:#94A3B8;margin-bottom:8px;">3 pos terdekat dari titik referensi (radius 10km):</div>`;
      data.forEach((f,i)=>{
        const c=CFG[f.tipe];
        const km=(parseFloat(f.jarak_meter)/1000).toFixed(2);
        const line=L.polyline([[lat,lng],[parseFloat(f.latitude),parseFloat(f.longitude)]],
          {color:'#7C3AED',weight:2,opacity:.65,dashArray:'6,5'}
        ).addTo(map);
        spatialLines.push(line);
        const midLat=(lat+parseFloat(f.latitude))/2;
        const midLng=(lng+parseFloat(f.longitude))/2;
        const lbl=L.marker([midLat,midLng],{icon:L.divIcon({
          className:'',
          html:`<div style="background:#7C3AED;color:#fff;font-size:8px;font-weight:800;padding:2px 7px;border-radius:7px;white-space:nowrap;box-shadow:0 1px 4px rgba(0,0,0,.2);">${km} km</div>`,
          iconAnchor:[24,9]
        })}).addTo(map);
        spatialLines.push(lbl);
        html+=`<div class="rp-item">
          <div class="rp-ico">${c.icon}</div>
          <div style="flex:1;min-width:0;">
            <div class="rp-name">${f.nama}</div>
            <div class="rp-sub">${f.tipe.toUpperCase()} · ${f.nama_kecamatan||'—'}</div>
          </div>
          <div class="rp-dist">${km} km</div>
        </div>`;
      });
      showResult('📍 3 Pos Terdekat',html);
    });
}

function cariDariInput(){
  const lat=parseFloat(document.getElementById('inp-lat').value);
  const lng=parseFloat(document.getElementById('inp-lng').value);
  if(isNaN(lat)||isNaN(lng)||lat===0||lng===0){
    alert('Isi koordinat latitude dan longitude dengan benar!');return;
  }
  map.flyTo([lat,lng],12,{duration:1.2});
  cariPosTermekat(lat,lng);
}

function toggleKlikPeta(){
  klikMode=!klikMode;
  const btn=document.getElementById('btn-klik');
  if(klikMode){
    btn.classList.add('active');
    btn.textContent='✕ Batal';
    map.getContainer().style.cursor='crosshair';
  } else {
    btn.classList.remove('active');
    btn.textContent='📍 Klik Peta';
    map.getContainer().style.cursor='';
  }
}

map.on('click',function(e){
  if(!klikMode)return;
  cariPosTermekat(e.latlng.lat,e.latlng.lng);
  klikMode=false;
  const btn=document.getElementById('btn-klik');
  btn.classList.remove('active');
  btn.textContent='📍 Klik Peta';
  map.getContainer().style.cursor='';
});

function getMyLocation(){
  if(!navigator.geolocation){alert('Browser tidak support GPS');return;}
  const btn=event.target;
  btn.textContent='⏳...';btn.disabled=true;
  navigator.geolocation.getCurrentPosition(pos=>{
    const lat=pos.coords.latitude;
    const lng=pos.coords.longitude;
    map.flyTo([lat,lng],13,{duration:1.2});
    cariPosTermekat(lat,lng);
    btn.textContent='📡 Lokasi Saya';btn.disabled=false;
  },()=>{
    alert('Tidak bisa mendapat lokasi. Coba isi koordinat manual.');
    btn.textContent='📡 Lokasi Saya';btn.disabled=false;
  },{enableHighAccuracy:true,timeout:8000});
}

function resetSpatial(){
  if(refMarker)map.removeLayer(refMarker);
  if(refCircle)map.removeLayer(refCircle);
  spatialLines.forEach(l=>map.removeLayer(l));
  spatialLines=[];refMarker=null;refCircle=null;
  closeResult();
  klikMode=false;
  document.getElementById('btn-klik').classList.remove('active');
  document.getElementById('btn-klik').textContent='📍 Klik Peta';
  map.getContainer().style.cursor='';
}

function showResult(title,html){
  document.getElementById('rp-title').textContent=title;
  document.getElementById('rp-content').innerHTML=html;
  document.getElementById('result-panel').classList.add('show');
}

function closeResult(){document.getElementById('result-panel').classList.remove('show');}

// ── POPUP SLIDE KANAN ─────────────────────────────────────────
function openPP(id){
  map.closePopup();
  actId=id;
  fetch(BASE+'api/fasilitas/'+id).then(r=>r.json()).then(d=>{
    const f=d.fasilitas;
    const c=CFG[f.tipe];
    const r=parseFloat(d.rating)||0;
    document.getElementById('pp-badge').textContent=c.icon+' '+c.label;
    document.getElementById('pp-name').textContent=f.nama;
    document.getElementById('pp-stars').textContent=starStr(r);
    document.getElementById('pp-rnum').textContent=r.toFixed(1);
    document.getElementById('pp-rct').textContent='('+d.ulasan.length+' ulasan)';
    document.getElementById('ov-tipe').textContent=c.label;
    document.getElementById('ov-kec').textContent=f.nama_kecamatan||'—';
    document.getElementById('ov-lat').textContent=parseFloat(f.latitude).toFixed(6);
    document.getElementById('ov-lng').textContent=parseFloat(f.longitude).toFixed(6);
    document.getElementById('ov-alamat').textContent=f.alamat||'—';
    document.getElementById('ov-telp').textContent=f.telepon||'Tidak tersedia';
    document.getElementById('ov-desk').textContent=f.deskripsi||'—';
    renderUlasan(d.ulasan);
    document.getElementById('pp').classList.add('open');
    showTab('ov',document.querySelector('.pp-tab'));
    setActive(id);
  });
}

function closePP(){document.getElementById('pp').classList.remove('open');}

function showTab(name,btn){
  document.querySelectorAll('.tc').forEach(t=>t.classList.remove('on'));
  document.querySelectorAll('.pp-tab').forEach(t=>t.classList.remove('on'));
  document.getElementById('tab-'+name).classList.add('on');
  if(btn)btn.classList.add('on');
}

// ── ULASAN ────────────────────────────────────────────────────
function renderUlasan(ul){
  const c=document.getElementById('ulasan-list');
  if(!ul||!ul.length){c.innerHTML='<div class="no-ul">😊 Belum ada ulasan. Jadilah yang pertama!</div>';return;}
  c.innerHTML=ul.map(u=>`
    <div class="ui">
      <div class="ui-top"><span class="ui-name">👤 ${u.nama_pengguna}</span><span class="ui-date">${fmtDate(u.created_at)}</span></div>
      <div class="ui-stars">${'★'.repeat(u.rating)}${'☆'.repeat(5-u.rating)}</div>
      <div class="ui-text">${u.komentar||''}</div>
    </div>`).join('');
}

function setStar(n){
  selRating=n;
  document.querySelectorAll('.sp-stars span').forEach((s,i)=>s.classList.toggle('on',i<n));
}

function submitUlasan(){
  const nama=document.getElementById('ul-nama').value.trim();
  const kom=document.getElementById('ul-kom').value.trim();
  if(!nama||!selRating){alert('Isi nama dan pilih rating dulu!');return;}
  const fd=new FormData();
  fd.append('fasilitas_id',actId);
  fd.append('nama_pengguna',nama);
  fd.append('rating',selRating);
  fd.append('komentar',kom);
  fetch(BASE+'api/ulasan',{method:'POST',body:fd}).then(r=>r.json()).then(()=>{
    document.getElementById('ul-nama').value='';
    document.getElementById('ul-kom').value='';
    selRating=0;setStar(0);
    openPP(actId);
    showTab('ul',document.querySelectorAll('.pp-tab')[2]);
  });
}

function starStr(r){const n=Math.round(r)||0;return'★'.repeat(n)+'☆'.repeat(5-n);}
function fmtDate(dt){if(!dt)return'—';return new Date(dt).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'});}
// ── ROUTING ───────────────────────────────────────────────────
let routingControl = null;
let userLatLng = null;

function getLocationAndRoute(destLat, destLng, destNama){
  if(!navigator.geolocation){
    alert('Browser tidak support GPS. Aktifkan GPS dulu!');
    return;
  }
  // Tampilkan loading
  showResult('🗺️ Menghitung Rute...','<div style="text-align:center;padding:14px;color:#94A3B8;font-size:11px;">Mendapatkan lokasi kamu...</div>');
  document.getElementById('result-panel').classList.add('show');

  navigator.geolocation.getCurrentPosition(pos=>{
    userLatLng = [pos.coords.latitude, pos.coords.longitude];
    tampilkanRute(userLatLng, [parseFloat(destLat), parseFloat(destLng)], destNama);
  }, err=>{
    // GPS gagal → pakai koordinat manual dari input
    const lat = parseFloat(document.getElementById('inp-lat').value);
    const lng = parseFloat(document.getElementById('inp-lng').value);
    if(!isNaN(lat) && !isNaN(lng)){
      userLatLng = [lat, lng];
      tampilkanRute(userLatLng, [parseFloat(destLat), parseFloat(destLng)], destNama);
    } else {
      showResult('❌ Gagal','<div style="font-size:11px;color:#94A3B8;padding:8px;">GPS tidak aktif. Isi koordinat kamu di kolom Latitude/Longitude lalu coba lagi.</div>');
    }
  },{enableHighAccuracy:true, timeout:8000});
}

function tampilkanRute(from, to, namaDestinasi){
  // Hapus routing lama
  if(routingControl){
    map.removeControl(routingControl);
    routingControl = null;
  }

  routingControl = L.Routing.control({
    waypoints:[
      L.latLng(from[0], from[1]),
      L.latLng(to[0], to[1])
    ],
    routeWhileDragging: false,
    addWaypoints: false,
    draggableWaypoints: false,
    fitSelectedRoutes: true,
    show: false, // sembunyikan panel routing bawaan
    lineOptions:{
      styles:[{color:'#7C3AED', weight:5, opacity:.8}]
    },
    createMarker: function(i, wp){
      if(i === 0){
        return L.marker(wp.latLng, {
          icon: L.divIcon({
            className:'',
            html:`<div style="width:18px;height:18px;background:#7C3AED;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 10px rgba(124,58,237,.6);"></div>`,
            iconSize:[18,18],iconAnchor:[9,9]
          })
        }).bindPopup('<b>📍 Lokasi Kamu</b>');
      }
      return null; // marker tujuan sudah ada
    }
  }).addTo(map);

  routingControl.on('routesfound', function(e){
    const route = e.routes[0];
    const jarak = (route.summary.totalDistance / 1000).toFixed(2);
    const waktu = Math.round(route.summary.totalTime / 60);
    showResult('🗺️ Rute ke Pos Damkar',`
      <div style="background:#F5F3FF;border:1px solid #C4B5FD;border-radius:8px;padding:10px 12px;margin-bottom:10px;">
        <div style="font-size:11px;font-weight:700;color:#7C3AED;margin-bottom:6px;">📍 Menuju: ${namaDestinasi}</div>
        <div style="display:flex;gap:10px;">
          <div style="flex:1;text-align:center;background:#fff;border-radius:6px;padding:8px;">
            <div style="font-size:18px;font-weight:900;color:#7C3AED;">${jarak}</div>
            <div style="font-size:9px;color:#94A3B8;">km</div>
          </div>
          <div style="flex:1;text-align:center;background:#fff;border-radius:6px;padding:8px;">
            <div style="font-size:18px;font-weight:900;color:#7C3AED;">~${waktu}</div>
            <div style="font-size:9px;color:#94A3B8;">menit</div>
          </div>
        </div>
      </div>
      <button onclick="hapusRute()" style="width:100%;background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:700;padding:8px;border-radius:7px;cursor:pointer;">✕ Hapus Rute</button>
    `);
  });

  routingControl.on('routingerror', function(){
    showResult('❌ Gagal','<div style="font-size:11px;color:#94A3B8;padding:8px;">Tidak bisa menghitung rute. Cek koneksi internet.</div>');
  });
}

function hapusRute(){
  if(routingControl){map.removeControl(routingControl);routingControl=null;}
  closeResult();
}
loadFas(BASE+'api/fasilitas');
loadRute();
loadPoly();
</script>
</body>
</html>