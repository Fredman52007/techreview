<?php 
$pageTitle = "Главная";
$currentPage = "reviews";
include 'includes/header.php'; 
?>

<section class="hero">
  <div class="container">
    <div class="hero-content">
      <h2>Новый iPhone 15 Pro Max - полный обзор</h2>
      <p>Узнайте все о новом флагмане от Apple</p>
      <a href="#" class="btn">Читать обзор</a>
    </div>
  </div>
</section>
<section class="latest-news">
  <div class="container">
    <h2 class="section-title">Последние новости</h2>
    <div class="news-grid">
      <article class="news-card">
        <img src="style/img/rtx49.jpg" alt="Новость 1">
        <div class="news-content">
          <h3>NVIDIA анонсировала новые видеокарты</h3>
          <p class="meta">Сегодня • 256 просмотров</p>
          <p>Компания NVIDIA представила новую линейку видеокарт RTX 40 series...</p>
          <a href="#" class="read-more">Читать далее</a>
        </div>
      </article>
      <!-- Еще 2-3 карточки новостей -->
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>