<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <title>SecondHand - Modern eCommerce Store</title>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="format-detection" content="telephone=no" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet" />
  </head>
  <body>
    <style>
      .logo-main {
        font-size: 2rem;
        font-weight: 700;
        color: #212529;
      }
      .logo-main .highlight {
        color: #ff6f00;
      }
      .logo-sub {
        display: block;
        font-size: 0.9rem;
        color: #6c757d;
        letter-spacing: 1.5px;
      }
      .search-bar {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      }
      .search-bar .form-control {
        border: none;
        background: transparent;
      }
      .search-bar .form-select {
        border: none;
        background: transparent;
        color: #495057;
      }
      .header-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f8f9fa;
        color: #ff6f00;
        transition: background-color 0.3s ease, transform 0.2s ease;
      }
      .header-icon:hover {
        background: #ff6f00;
        color: #fff;
        transform: scale(1.1);
      }
      .support-box h5 {
        color: #ff6f00;
        font-weight: 600;
      }
      .footer-section h5 {
        color: #ff6f00;
        font-weight: 600;
        margin-bottom: 20px;
      }
      .footer-section a {
        color: #adb5bd;
        transition: color 0.3s ease;
      }
      .footer-section a:hover {
        color: #ff6f00;
      }
      .social-links a {
        transition: background-color 0.3s ease, transform 0.2s ease;
      }
      .social-links a:hover {
        background-color: #ff6f00 !important;
        transform: scale(1.1);
      }
      .newsletter-form .form-control {
        border-radius: 8px 0 0 8px;
        border: 1px solid #ced4da;
      }
      .newsletter-form .btn {
        border-radius: 0 8px 8px 0;
        background-color: #ff6f00;
        border: none;
      }
      .newsletter-form .btn:hover {
        background-color: #e65100;
      }
      @media (max-width: 768px) {
        .logo-main {
          font-size: 1.5rem;
        }
        .logo-sub {
          font-size: 0.7rem;
        }
        .search-bar {
          margin: 10px 0;
        }
        .header-icon {
          width: 35px;
          height: 35px;
        }
      }
      /* Container gợi ý */
#suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background-color: #fff;
    border: none;
    border-radius: 0 0 8px 8px;
    max-height: 250px;
    overflow-y: auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-top: 0;
    display: none;
    z-index: 1000;
}
.social-links a {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%; /* tròn đều */
}
#suggestions .suggest-item {
    padding: 10px 15px;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
}

#suggestions .suggest-item:hover {
    background-color: #ff6f00;
    color: #fff;
}


    </style>

    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
      <defs>
        <symbol id="link" viewBox="0 0 24 24">
          <path fill="currentColor" d="M12 19a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0-4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm-5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm7-12h-1V2a1 1 0 0 0-2 0v1H8V2a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v14a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3Zm1 17a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9h16Zm0-11H4V6a1 1 0 0 1 1-1h1v1a1 1 0 0 0 2 0V5h8v1a1 1 0 0 0 2 0V5h1a1 1 0 0 1 1 1ZM7 15a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0 4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Z"/>
        </symbol>
        <symbol id="arrow-right" viewBox="0 0 24 24">
          <path fill="currentColor" d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z"/>
        </symbol>
        <symbol id="category" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 5.5h-6.28l-.32-1a3 3 0 0 0-2.84-2H5a3 3 0 0 0-3 3v13a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-10a3 3 0 0 0-3-3Zm1 13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-13a1 1 0 0 1 1-1h4.56a1 1 0 0 1 .95.68l.54 1.64a1 1 0 0 0 .95.68h7a1 1 0 0 1 1 1Z"/>
        </symbol>
        <symbol id="calendar" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 4h-2V3a1 1 0 0 0-2 0v1H9V3a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3Zm1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7h16Zm0-9H4V7a1 1 0 0 1 1-1h2v1a1 1 0 0 0 2 0V6h6v1a1 1 0 0 0 2 0V6h2a1 1 0 0 1 1 1Z"/>
        </symbol>
        <symbol id="heart" viewBox="0 0 24 24">
          <path fill="currentColor" d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Zm-1.41 7.46L12 18.81l-6.75-6.74a4.28 4.28 0 0 1 3-7.3a4.25 4.25 0 0 1 3 1.25a1 1 0 0 0 1.42 0a4.27 4.27 0 0 1 6 6.05Z"/>
        </symbol>
        <symbol id="plus" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2Z"/>
        </symbol>
        <symbol id="minus" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 11H5a1 1 0 0 0 0 2h14a1 1 0 0 0 0-2Z"/>
        </symbol>
        <symbol id="cart" viewBox="0 0 24 24">
          <path fill="currentColor" d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z"/>
        </symbol>
        <symbol id="check" viewBox="0 0 24 24">
          <path fill="currentColor" d="M18.71 7.21a1 1 0 0 0-1.42 0l-7.45 7.46l-3.13-3.14A1 1 0 1 0 5.29 13l3.84 3.84a1 1 0 0 0 1.42 0l8.16-8.16a1 1 0 0 0 0-1.47Z"/>
        </symbol>
        <symbol id="trash" viewBox="0 0 24 24">
          <path fill="currentColor" d="M10 18a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1ZM20 6h-4V5a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2ZM10 5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1h-4Zm7 14a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8h10Zm-3-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1Z"/>
        </symbol>
        <symbol id="star-outline" viewBox="0 0 15 15">
          <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M7.5 9.804L5.337 11l.413-2.533L4 6.674l2.418-.37L7.5 4l1.082 2.304l2.418.37l-1.75 1.793L9.663 11L7.5 9.804Z"/>
        </symbol>
        <symbol id="star-solid" viewBox="0 0 15 15">
          <path fill="currentColor" d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z"/>
        </symbol>
        <symbol id="search" viewBox="0 0 24 24">
          <path fill="currentColor" d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z"/>
        </symbol>
        <symbol id="user" viewBox="0 0 24 24">
          <path fill="currentColor" d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z"/>
        </symbol>
        <symbol id="login" viewBox="0 0 24 24">
          <path fill="currentColor" d="M10 17l5-5-5-5v10zM20 19h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/>
      <symbol id="delivery-history" viewBox="0 0 24 24">
        <path fill="currentColor" d="M13 3a9 9 0 1 0 9 9h-2a7 7 0 1 1-7-7V3zm-1 5h2v6h-5v-2h3V8zm6 10H5v-2h13v2z"/>
      </symbol>
      </defs>
    </svg>

    <div class="preloader-wrapper">
      <div class="preloader"></div>
    </div>

    <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasSearch" aria-labelledby="Search">
      <div class="offcanvas-header justify-content-center">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <div class="order-md-last">
          <h4 class="d-flex justify-content-between align-items-center mb-4">
            <span class="text-primary">Search</span>
          </h4>
          <form role="search" action="index.html" method="get" class="d-flex mt-3 gap-0">
            <input class="form-control rounded-start rounded-0 bg-light" type="text" placeholder="What are you looking for?" aria-label="Search">
            <button class="btn btn-dark rounded-end rounded-0" type="submit">Search</button>
          </form>
        </div>
      </div>
    </div>

    <header class="bg-white shadow-sm">
      <div class="container-fluid">
        <div class="row py-3 align-items-center">
          <div class="col-sm-4 col-lg-3 d-flex align-items-center" style="gap: 1rem;">
            <a href="index.php?folder=user&controller=home&action=index" class="d-inline-block">
              <img src="../Uploads/images/icon/logo.png" alt="logo" style="max-width: 80px;" />
            </a>
            <div>
              <a href="index.php?folder=user&controller=home&action=index" class="d-inline-block text-dark" style="text-decoration: none;">
                <span class="logo-main">SECOND<span class="highlight">HAND</span></span>
                <span class="logo-sub">STORE</span>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-lg-5 d-none d-lg-block">
            <div class="search-bar row bg-light p-2 rounded-4">
              <div class="col-md-4 d-none d-md-block">
                <select class="form-select border-0 bg-transparent">
                  <option>All Categories</option>
                  <option>Groceries</option>
                  <option>Drinks</option>
                  <option>Chocolates</option>
                </select>
              </div>
              <!-- <div class="col-11 col-md-7">
                  <form id="search-form" class="text-center" action="/2handhub/publics/index.php" method="get">
                      <input type="hidden" name="folder" value="user" />
                      <input type="hidden" name="controller" value="Search" />
                      <input type="hidden" name="action" value="result" />
                      <input type="text" name="query" class="form-control border-0 bg-transparent" placeholder="Search for products" />
                  </form>
              </div> -->
          <div class="col-11 col-md-7 position-relative">
            <form id="search-form" action="/2handhub/publics/index.php" method="get">
                <input type="hidden" name="folder" value="user" />
                <input type="hidden" name="controller" value="Search" />
                <input type="hidden" name="action" value="result" />
                <input type="text" id="search-input" name="query" class="form-control border-0 bg-transparent" placeholder="Search for products" autocomplete="off">
            </form>
            <div id="suggestions" class="list-group position-absolute w-100" style="z-index: 1000; display:none;"></div>
        </div>
              <div class="col-1 d-flex align-items-center">
                <i class="fas fa-search text-muted"></i>
              </div>
            </div>
          </div>

          <div class="col-sm-8 col-lg-4 d-flex justify-content-end gap-3 align-items-center">
            <div class="support-box text-end d-none d-xl-block">
              <span class="fs-6 text-muted">Liên hệ?</span>
              <h5 class="mb-0">+0831234561</h5>
            </div>

            <ul class="d-flex justify-content-end list-unstyled m-0 gap-2">
              <li>
                <?php if (empty($_SESSION['user'])): ?>
                  <a href="/2handhub/publics/index.php?folder=auth&controller=login&action=index" class="header-icon">
                    <i class="fas fa-sign-in-alt"></i>
                  </a>
                <?php else: ?>
                  <div class="dropdown d-inline-block">
                    <a href="#" class="header-icon dropdown-toggle" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                      <li class="dropdown-item-text">
                        Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item" href="/2handhub/publics/index.php?folder=user&controller=profile&action=index&id=<?php echo $_SESSION['user']['user_id']; ?>" >Thông tin tài khoản</a></li>
                      <li><a class="dropdown-item" href="/2handhub/publics/index.php?folder=auth&controller=logout&action=index" >Đăng xuất</a></li>
                    </ul>
                  </div>
                <?php endif; ?>
              </li>
              <li>
                    <a href="/2handhub/publics/index.php?folder=user&controller=order&action=history" class="header-icon">
                    <i class="fas fa-clock-rotate-left"></i>
                </a>
              </li>
              <li class="d-lg-none">
                <a href="#" class="header-icon" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearch" aria-controls="offcanvasSearch">
                  <i class="fas fa-search"></i>
                </a>
              </li>
              <li>
                <a href="/2handhub/publics/index.php?folder=user&controller=cart&action=index" class="header-icon position-relative">
                  <i class="fas fa-shopping-cart"></i>
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                      <?php
                  $cartCount = 0;

                  if (isset($_SESSION['cart'], $_SESSION['user']['user_id'])) {
                      $currentUserId = $_SESSION['user']['user_id'];

                      if (!empty($_SESSION['cart'][$currentUserId])) {
                          $cartCount = count($_SESSION['cart'][$currentUserId]);
                      }
                  }

                  echo $cartCount;
                  ?>
                  </span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </header>

    <main class="container my-5">
      <?php include $view; ?>
    </main>

    <footer class="bg-dark text-light py-5">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-3 col-md-6 footer-section">
            <img src="../Uploads/images/icon/logo.png" alt="logo" class="img-fluid mb-4" style="max-width: 120px" />
            <p class="text-muted">Your trusted platform for buying and selling second-hand goods.</p>
            <div class="social-links d-flex gap-2">
              <a href="#" class="btn btn-outline-light" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
              </a>
              <a href="#" class="btn btn-outline-light" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
              </a>
              <a href="#" class="btn btn-outline-light" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 footer-section">
            <h5 class="mb-3">About</h5>
            <ul class="list-unstyled">
              <li><a href="#" class="text-decoration-none">About us</a></li>
              <li><a href="#" class="text-decoration-none">Conditions</a></li>
              <li><a href="#" class="text-decoration-none">Our Journals</a></li>
              <li><a href="#" class="text-decoration-none">Careers</a></li>
              <li><a href="#" class="text-decoration-none">Affiliate Programme</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-6 footer-section">
            <h5 class="mb-3">Customer Service</h5>
            <ul class="list-unstyled">
              <li><a href="#" class="text-decoration-none">FAQ</a></li>
              <li><a href="#" class="text-decoration-none">Contact</a></li>
              <li><a href="#" class="text-decoration-none">Privacy Policy</a></li>
              <li><a href="#" class="text-decoration-none">Returns & Refunds</a></li>
              <li><a href="#" class="text-decoration-none">Delivery Information</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-section">
            <h5 class="mb-3">Subscribe Us</h5>
            <p class="text-muted">Get the latest updates and offers from SecondHand Store.</p>
            <form class="d-flex gap-0 newsletter-form" role="newsletter">
              <input class="form-control" type="email" placeholder="Email Address" aria-label="Email Address" />
              <button class="btn" type="submit">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
      document.getElementById('btnCart')?.addEventListener('click', function() {
        fetch('/2handhub/publics/index.php?folder=user&controller=cart&action=modal')
          .then(response => response.text())
          .then(html => {
            document.getElementById('offcanvasCartContainer').innerHTML = html;
          })
          .catch(err => console.error(err));
      });
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#search-input').on('input', function() {
        let query = $(this).val().trim();
        if (query.length > 0) {
            $.get('/2handhub/publics/index.php', {
                folder: 'user',
                controller: 'Search',
                action: 'suggest',
                query: query
            }, function(data) {
                $('#suggestions').html(data).show();
            });
        } else {
            $('#suggestions').hide();
        }
    });

    $(document).on('click', '.suggest-item', function() {
        let text = $(this).text();
        $('#search-input').val(text);
        $('#suggestions').hide();
        $('#search-form').submit();
    });

    $(document).click(function(e) {
        if (!$(e.target).closest('#search-input, #suggestions').length) {
            $('#suggestions').hide();
        }
    });
});
</script>


  </body>
</html>