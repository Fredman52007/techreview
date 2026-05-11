<?php 
$pageTitle = "Новости";
$currentPage = "news";
include 'includes/header.php'; 
?>

  <div class="container">
    <div class="breadcrumbs">
      <a href="index.html">Главная</a> &raquo; <span>Новости</span>
    </div>
  </div>
  
  <section class="page-header">
    <div class="container">
      <h1>Последние IT-новости</h1>
      <p>Самые свежие и важные новости из мира технологий, гаджетов и инноваций. Будьте в курсе всех событий!</p>
    </div>
  </section>
  
  <section class="news-section">
    <div class="container">
      <div class="news-filters">
        <button class="filter-btn active">Все новости</button>
        <button class="filter-btn">Смартфоны</button>
        <button class="filter-btn">Ноутбуки</button>
        <button class="filter-btn">Игры</button>
        <button class="filter-btn">ИИ</button>
        <button class="filter-btn">Авто</button>
      </div>
      
      <div class="featured-news">
        <div class="featured-image">
          <img src="style/img/541161_O.jpeg" alt="Главная новость">
        </div>
        <div class="featured-content">
          <span class="news-category">Главная новость</span>
          <h2>Intel представила процессоры 14-го поколения</h2>
          <div class="news-meta">
            <span class="news-date">Сегодня, 10:45</span>
            <span class="news-views"><i class="far fa-eye"></i> 1.2K</span>
          </div>
          <p>Компания Intel официально анонсировала процессоры Core 14-го поколения под кодовым названием Meteor Lake. Новые чипы предлагают до 20% прирост производительности и революционный подход к энергоэффективности.</p>
          <a href="intel-14gen-news.html" class="btn">Читать полностью</a>
        </div>
      </div>
      
      <div class="news-list">
        <article class="news-article">
          <div class="news-image">
            <img src="style/img/Smartfon-Xiaomi-14T-12-256GB-5G-niebieski.jpg" alt="Новость 1">
          </div>
          <div class="news-content">
            <span class="news-category">Смартфоны</span>
            <h2>Xiaomi 14 Pro получит камеру 1-дюймового формата</h2>
            <div class="news-meta">
              <span class="news-date">Вчера, 18:30</span>
              <span class="news-views"><i class="far fa-eye"></i> 856</span>
            </div>
            <p class="news-excerpt">Согласно утечкам, новый флагман Xiaomi 14 Pro получит усовершенствованную камеру с сенсором Sony IMX989 формата 1 дюйм и новым алгоритмами обработки изображений.</p>
            <a href="xiaomi-14-news.html" class="btn">Читать далее</a>
          </div>
        </article>
        
        <article class="news-article">
          <div class="news-image">
            <img src="style/img/gs5p.jpg" alt="Новость 2">
          </div>
          <div class="news-content">
            <span class="news-category">Игры</span>
            <h2>PlayStation 5 Pro выйдет в конце 2024 года</h2>
            <div class="news-meta">
              <span class="news-date">27 октября, 14:15</span>
              <span class="news-views"><i class="far fa-eye"></i> 1.5K</span>
            </div>
            <p class="news-excerpt">Инсайдеры сообщают, что Sony готовит обновленную версию PlayStation 5 с улучшенной производительностью и поддержкой 8K-гейминга к концу следующего года.</p>
            <a href="ps5-pro-news.html" class="btn">Читать далее</a>
          </div>
        </article>

        </article>
      </div>
      

    </div>
  </section>
  
 <?php include 'includes/footer.php'; ?>ы