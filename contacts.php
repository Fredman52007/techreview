<?php 
$pageTitle = "Контакты";
$currentPage = "contacs";
include 'includes/header.php'; 
?>

  
  <div class="container">
    <div class="breadcrumbs">
      <a href="index.html">Главная</a> &raquo; <span>Контакты</span>
    </div>
  </div>
  
  <section class="page-header">
    <div class="container">
      <h1>Свяжитесь с нами</h1>
      <p>У вас есть вопросы или предложения? Мы всегда рады услышать ваше мнение и готовы помочь!</p>
    </div>
  </section>
  
  <section class="contact-section">
    <div class="container">
      <div class="contact-container">
        <div class="contact-info">
          <h2>Контактная информация</h2>
          <div class="contact-details">
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="contact-text">
                <h3>Адрес</h3>
                <p>г.Барнаул, просп. Красноармейский, д. 100, офис 315</p>
              </div>
            </div>
            
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-phone"></i>
              </div>
              <div class="contact-text">
                <h3>Телефон</h3>
                <p><a href="tel:+74951234567">+7 (495) 123-45-67</a></p>
              </div>
            </div>
            
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-envelope"></i>
              </div>
              <div class="contact-text">
                <h3>Email</h3>
                <p><a href="mailto:info@techreview.com">info@techreview.com</a></p>
              </div>
            </div>
            
            <div class="contact-item">
              <div class="contact-icon">
                <i class="fas fa-clock"></i>
              </div>
              <div class="contact-text">
                <h3>Режим работы</h3>
                <p>Пн-Пт: 9:00 - 18:00<br>Сб-Вс: выходной</p>
              </div>
            </div>
          </div>
          
          <h2>Социальные сети</h2>
          <div class="social-links">
            <a href="#" class="social-link"><i class="fab fa-vk"></i></a>
            <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
          </div>
        </div>
        
        <div class="contact-form">
          <h2>Форма обратной связи</h2>
          <form action="#" method="POST">
            <div class="form-group">
              <label for="name">Ваше имя</label>
              <input type="text" id="name" name="name" class="form-control" required>
            </div>
            
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
              <label for="subject">Тема сообщения</label>
              <input type="text" id="subject" name="subject" class="form-control" required>
            </div>
            
            <div class="form-group">
              <label for="message">Сообщение</label>
              <textarea id="message" name="message" class="form-control" required></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Отправить сообщение</button>
          </form>
        </div>
      </div>
      
      <div class="map-container">
        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A24ee38e3f51f3043becd5b4edbbab2ed0096119335fdaa379a0ea044c9a38045&amp;width=1185&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
      </div>
    </div>
  </section>
  
<?php include 'includes/footer.php'; ?>