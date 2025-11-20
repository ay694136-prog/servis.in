<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Servisin • Landingpage Instagram</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --primary:#ff7b00;
      --secondary:#1e1e1e;
      --muted:#6b7280;
      --card:#ffffff;
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    body{
      font-family:Inter,system-ui;
      background:#fafafa;
      color:#111;
      padding-bottom:60px;
    }

    /* Header ala Instagram Bio Page */
    .header{
      max-width:900px;margin:0 auto;padding:24px 20px;
      display:flex;align-items:center;gap:20px;
    }
    .profile-pic{
      width:110px;height:110px;border-radius:50%;
      background:var(--primary);
      display:flex;align-items:center;justify-content:center;
      font-size:36px;font-weight:800;color:white;
    }
    .bio{flex:1;}
    .bio h1{font-size:26px;font-weight:800;margin-bottom:6px;}
    .bio p{color:var(--muted);font-size:15px;margin-bottom:10px;line-height:1.4;}
    .stats{display:flex;gap:26px;margin:14px 0;font-size:15px;}
    .stats span strong{font-weight:800;color:#000;}

    .btn-follow{
      display:inline-block;background:var(--primary);
      padding:10px 18px;border-radius:10px;
      color:#fff;font-weight:700;text-decoration:none;
      margin-top:10px;
    }

    /* Story Highlight Style */
    .highlights{
      max-width:900px;margin:10px auto 30px;padding:0 20px;
      display:flex;gap:22px;overflow-x:auto;
    }
    .highlight{
      text-align:center;
    }
    .circle{
      width:72px;height:72px;border-radius:50%;
      border:3px solid var(--primary);
      display:flex;align-items:center;justify-content:center;
      font-size:14px;background:#fff;
    }
    .highlight span{font-size:13px;margin-top:6px;color:#333;display:block;}

    /* Grid Foto Instagram */
    .grid{
      max-width:900px;margin:0 auto;padding:16px;
      display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;
    }
    .grid div{
      width:100%;height:0;padding-bottom:100%;
      background:#ddd;border-radius:6px;
      background-size:cover;background-position:center;
    }

    @media(max-width:650px){
      .header{flex-direction:column;text-align:center;}
      .bio{text-align:center;}
      .stats{justify-content:center;}
      .grid{grid-template-columns:1fr 1fr;}
    }
  </style>
</head>
<body>

  <!-- HEADER / BIO -->
  <div class="header">
    <div class="profile-pic" style="background:none;padding:0;"><img src="icon.png" alt="icon.png" style="width:110px;height:110px;border-radius:50%;object-fit:contain;"></div>

    <div class="bio">
      <h1>Servisin</h1>
      <p>Service dimana saja dengan mudah bersama Servisin.</p>

      <div class="stats">">
        <span><strong>80</strong> postingan</span>
        <span><strong>15jt</strong> pengikut</span>
        <span><strong>3</strong> diikuti</span>
      </div>

      <a href="#" class="btn-follow">Hubungi Servisin</a>
    </div>
  </div>

  <!-- STORY HIGHLIGHTS -->
  <div class="highlights">
    <div class="highlight">
      <div class="circle">✔</div>
      <span>Layanan</span>
    </div>
    <div class="highlight">
      <div class="circle">⚙</div>
      <span>Servis</span>
    </div>
    <div class="highlight">
      <div class="circle">⭐</div>
      <span>Review</span>
    </div>
    <div class="highlight">
      <div class="circle">📍</div>
      <span>Lokasi</span>
    </div>
    <div class="highlight">
      <div class="circle">💬</div>
      <span>FAQ</span>
    </div>
  </div>

  <!-- GRID INSTAGRAM -->
  <div class="grid">
    <div style="background-image:url('https://picsum.photos/400?1');"></div>
    <div style="background-image:url('https://picsum.photos/400?2');"></div>
    <div style="background-image:url('https://picsum.photos/400?3');"></div>
    <div style="background-image:url('https://picsum.photos/400?4');"></div>
    <div style="background-image:url('https://picsum.photos/400?5');"></div>
    <div style="background-image:url('https://picsum.photos/400?6');"></div>
    <div style="background-image:url('https://picsum.photos/400?7');"></div>
    <div style="background-image:url('https://picsum.photos/400?8');"></div>
    <div style="background-image:url('https://picsum.photos/400?9');"></div>
  </div>

</body>
</html>
