<header class="header">
    <div class="container">
      <div class="header__inner">
        <a href="/">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="Pilot" class="header__logo">
        </a>

        <nav class="menu menu--primary">
          <a href="" class="menu__item">Products</a>
          <a href="" class="menu__item">Solutions</a>
          <a href="" class="menu__item">Blog & Resources</a>
          <a href="" class="menu__item">Partners’ & Clients’</a>
          <a href="" class="menu__item">Company</a>
        </nav>

        <nav class="menu menu--second">
          <div class="menu__item">
            <div class="header__search search">
              <button class="search__icon">
                <svg class="icon icon-search">
                  <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sprite.svg#search"></use>
                </svg>
              </button>
            </div>
          </div>
          <a href="" class="menu__item">Equipment</a>
          <a href="" class="menu__item">Contact us</a>
          <div class="menu__item">
            <div class="lang">
              <div class="lang__current">
                <svg class="icon icon-chevron-down lang__icon">
                  <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sprite.svg#chevron-down"></use>
                </svg>
                <span>En</span>
              </div>
              <ul class="lang__list">
                <li class="lang__list-item lang__list-item--current">
                  <span>English</span>
                  <svg class="icon icon-check">
                    <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sprite.svg#check"></use>
                  </svg>
                </li>
                <li class="lang__list-item">
                  <span>Русский</span>
                </li>
                <li class="lang__list-item">
                  <span>Español</span>
                </li>
                <li class="lang__list-item">
                  <span>Français</span>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        <a class="btn btn--header">Demo</a>
      </div>
    </div>
  </header>

  <div class="container">
    <main class="main">
      <div class="promo">
        <div class="promo__item slide">
          <div class="slide__content">
            <div class="slide__subtitle">Manage Smartly</div>
            <h2 class="slide__title">Video solutions</h2>
            <div class="slide__text">We provide comprehensive solutions for all challenges related to video surveillance by directly integrating equipment for video recording into your fleet management system. </div>
            <a href="" class="slide__btn btn btn--primary">Contact us</a>
          </div>
          <div class="slide__img">
            <button class="btn btn--youtube slide__action" data-video-url="https://vkvideo.ru/video_ext.php?oid=-163516037&id=456239079&hd=4">
              <svg class="icon icon-youtube-play slide__icon">
                <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sprite.svg#youtube-play"></use>
              </svg>
              <span>View video</span>
            </button>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/laptop.png">
          </div>
        </div>
      </div>

      <div class="plates">
        <div class="plates__item plate">
          <div class="plate__content">
            <div class="plate__label">+25%</div>
            <div class="plate__text">Click for more information about cash back opportunity from your FIRST deposit*</div>
            <a href="" class="plate__btn btn btn--second">Learn more</a>
          </div>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/cashback.png" alt="" class="plate__img">
        </div>
        <div class="plates__item plate">
          <div class="plate__content">
            <div class="plate__title">One platfom for optimal result:</div>
            <div class="plate__text">increase the efficiency and safety of your fleet with different PILOT modules</div>
            <a href="" class="plate__btn btn btn--second">Learn more</a>
          </div>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/result.svg" alt="" class="plate__img">
        </div>
      </div>
    </main>
  </div>

  <div id="overlay" class="overlay">
    <div id="modal" class="modal">
      <button class="closeModal">✕</button>
      <div class="modal__content">
        <div class="modal__video"><iframe src="https://vkvideo.ru/video_ext.php?oid=-163516037&id=456239079&hd=4" width="1920" height="1080" allow="autoplay; encrypted-media; fullscreen; picture-in-picture; screen-wake-lock;" frameborder="0" allowfullscreen></iframe></div>
      </div>
    </div>
  </div>