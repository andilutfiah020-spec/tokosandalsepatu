<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <div class="mini-top">
    👟 <b>Toko Sandal &amp; Sepatu Lengkap</b> Selamat berbelanja di pipiw Shoes
  </div>

  <header class="header">
    <div class="shell navrow">
      <a href="#beranda" class="brand" onclick="navigate('home');return false;">
        <div class="logo">👟</div>
        <div>pipiw<b>shoes</b></div>
      </a>

      <nav class="menu">
        <button type="button" onclick="navigate('home')">Katalog Utama</button>
        <button type="button" onclick="filterCategory('Sandal Rumah')">Sandal Rumah</button>
        <button type="button" onclick="filterCategory('Sandal Anak')">Sandal Anak</button>
        <button type="button" onclick="filterCategory('Sepatu')">Sepatu</button>
        <button type="button" onclick="openTrackModal()">Lacak Pesanan</button>
      </nav>

      <div class="nav-actions">
        <button type="button" class="btn btn-outline btn-sm" onclick="openTrackModal()">🔍 Lacak</button>
        <button type="button" class="btn btn-outline btn-sm" onclick="openMerchantLogin()">🏪 Panel Toko</button>
        <button type="button" class="btn btn-dark btn-sm" onclick="openCartModal()">
          🛒 Keranjang <span class="badge-num" id="cartCount">0</span>
        </button>
      </div>
    </div>
  </header>
