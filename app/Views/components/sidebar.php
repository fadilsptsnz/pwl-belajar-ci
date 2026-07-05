<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == '') ? "" : "collapsed" ?>" href="<?= base_url('/') ?>">
        <i class="bi bi-house-fill"></i>
        <span>Home</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'keranjang') ? "" : "collapsed" ?>" href="<?= base_url('keranjang') ?>">
        <i class="bi bi-cart-fill"></i>
        <span>Keranjang</span>
      </a>
    </li>
    
    <?php if (session()->get('role') == 'admin') : ?>
    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'produk') ? "" : "collapsed" ?>" href="<?= base_url('produk') ?>">
        <i class="bi bi-bag-fill"></i>
        <span>Produk</span>
      </a>
    </li>
    <?php endif; ?>
    
    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'history') ? "" : "collapsed" ?>" href="<?= base_url('history') ?>">
        <!-- Saran: Anda bisa mengubah icon ini menjadi bi-clock-history agar beda dengan Profile -->
        <i class="bi bi-clock-history"></i>
        <span>History</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'profile') ? "" : "collapsed" ?>" href="<?= base_url('profile') ?>">
        <i class="bi bi-person-fill"></i>
        <span>Profile</span>
      </a>
    </li> 
    
    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'faq') ? "" : "collapsed" ?>" href="<?= base_url('faq') ?>">
        <i class="bi bi-question-circle"></i>
        <span>F.A.Q</span>
      </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'contact') ? "" : "collapsed" ?>" href="<?= base_url('contact') ?>">
        <i class="bi bi-envelope"></i>
        <span>Contact</span>
      </a>
    </li>

  </ul>

</aside>
<!-- End Sidebar-->