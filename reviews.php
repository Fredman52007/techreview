<?php 
$pageTitle = "Обзоры";
$currentPage = "reviews";
include 'includes/header.php'; 
?>

  
  <div class="container">
    <div class="breadcrumbs">
      <a href="index.html">Главная</a> &raquo; <span>Обзоры</span>
    </div>
  </div>
  
  <section class="page-header">
    <div class="container">
      <h1>Последние обзоры гаджетов</h1>
      <p>Экспертные оценки новейших технологий и устройств. Реальные тесты производительности, сравнения и рекомендации.</p>
    </div>
  </section>
  
  <section class="reviews-section">
    <div class="container">
      <div class="reviews-grid">
        <article class="review-card">
          <img src="style/img/iphone15m.jpg" alt="iPhone 15 Pro Max">
          <div class="review-content">
            <span class="review-category">Смартфоны</span>
            <h3>Apple iPhone 15 Pro Max: полный разбор</h3>
            <div class="review-meta">
              <span>25 октября 2023</span>
              <span class="rating">★★★★☆ 4.5/5</span>
            </div>
            <p class="review-excerpt">Тестирование нового флагмана Apple с процессором A17 Pro, титановым корпусом и 5x перископической камерой. Насколько он лучше предыдущего поколения?</p>
            <a href="iphone-15-review.html" class="btn">Читать обзор</a>
          </div>
        </article>
        
        <article class="review-card">
          <img src="style/img/sasuns23u.webp" alt="Samsung Galaxy S23 Ultra">
          <div class="review-content">
            <span class="review-category">Смартфоны</span>
            <h3>Samsung Galaxy S23 Ultra: 200Мп камера в деле</h3>
            <div class="review-meta">
              <span>18 октября 2023</span>
              <span class="rating">★★★★★ 5/5</span>
            </div>
            <p class="review-excerpt">Экстремальные тесты новой 200-мегапиксельной камеры и процессора Snapdragon 8 Gen 2. Стоит ли обновляться с S22 Ultra?</p>
            <a href="s23-ultra-review.html" class="btn">Читать обзор</a>
          </div>
        </article>
        
        <article class="review-card">
          <img src="style/img/macbrook.webp" alt="MacBook Pro M2">
          <div class="review-content">
            <span class="review-category">Ноутбуки</span>
            <h3>MacBook Pro 16" M2 Max: тест производительности</h3>
            <div class="review-meta">
              <span>12 октября 2023</span>
              <span class="rating">★★★★☆ 4.7/5</span>
            </div>
            <p class="review-excerpt">Насколько быстрее стал новый MacBook Pro с чипом M2 Max? Тесты в профессиональных приложениях и играх.</p>
            <a href="macbook-pro-review.html" class="btn">Читать обзор</a>
          </div>
        </article>
        
        <article class="review-card">
          <img src="style/img/rtx49.jpg" alt="RTX 4090">
          <div class="review-content">
            <span class="review-category">Компьютеры</span>
            <h3>NVIDIA RTX 4090: тест в 4K играх</h3>
            <div class="review-meta">
              <span>5 октября 2023</span>
              <span class="rating">★★★★★ 4.9/5</span>
            </div>
            <p class="review-excerpt">Обзор флагманской видеокарты с архитектурой Ada Lovelace. Тесты в Cyberpunk 2077, Microsoft Flight Simulator и других требовательных играх.</p>
            <a href="rtx-4090-review.html" class="btn">Читать обзор</a>
          </div>
        </article>
        
        <article class="review-card">
          <img src="style/img/sane.webp" alt="Sony WH-1000XM5">
          <div class="review-content">
            <span class="review-category">Аудио</span>
            <h3>Sony WH-1000XM5 vs Bose QC45: битва беспроводных наушников</h3>
            <div class="review-meta">
              <span>28 сентября 2023</span>
              <span class="rating">★★★★☆ 4.6/5</span>
            </div>
            <p class="review-excerpt">Сравнение двух лучших моделей с активным шумоподавлением. Какие наушники выбрать для музыки, звонков и путешествий?</p>
            <a href="headphones-review.html" class="btn">Читать обзор</a>
          </div>
        </article>
        
        <article class="review-card">
          <img src="style/img/dro.webp" alt="DJI Mini 3 Pro">
          <div class="review-content">
            <span class="review-category">Дроны</span>
            <h3>DJI Mini 3 Pro: лучший дрон для путешествий?</h3>
            <div class="review-meta">
              <span>20 сентября 2023</span>
              <span class="rating">★★★★★ 4.8/5</span>
            </div>
            <p class="review-excerpt">Тестирование компактного дрона с камерой 4K/60fps. Насколько хорош Mini 3 Pro для профессиональной съемки?</p>
            <a href="dji-mini-review.html" class="btn">Читать обзор</a>
          </div>
        </article>
      </div>
      

    </div>
  </section>
<?php include 'includes/footer.php'; ?>